<?php

namespace App\Http\Controllers;

use App\Models\BirthCertificateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\BirthCertificateRequestReceived;

class BirthCertificateRequestController extends Controller
{
    public function create()
    {
        return view('birth-certificate.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester_lastname' => ['required', 'string', 'max:255'],
            'requester_firstname' => ['required', 'string', 'max:255'],
            'requester_phone' => ['required', 'string', 'max:20'],
            'requester_email' => ['required', 'email', 'max:255'],
            'requester_address' => ['required', 'string', 'max:500'],
            
            'person_lastname' => ['required', 'string', 'max:255'],
            'person_firstname' => ['required', 'string', 'max:255'],
            'person_birth_date' => ['required', 'date', 'before:today'],
            'person_birth_place' => ['required', 'string', 'max:255'],
            
            'father_name' => ['required', 'string', 'max:255'],
            'mother_name' => ['required', 'string', 'max:255'],
            
            'family_relationship' => ['required', 'string', 'max:255'],
            'pickup_method' => ['required', 'in:presentiel,postal'],
            
            'attachments.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // 5MB max
        ], [
            'requester_lastname.required' => 'Le nom du demandeur est obligatoire.',
            'requester_firstname.required' => 'Le prénom du demandeur est obligatoire.',
            'requester_phone.required' => 'Le téléphone est obligatoire.',
            'requester_email.required' => 'L\'email est obligatoire.',
            'requester_email.email' => 'L\'email doit être valide.',
            'requester_address.required' => 'L\'adresse est obligatoire.',
            
            'person_lastname.required' => 'Le nom de la personne concernée est obligatoire.',
            'person_firstname.required' => 'Le prénom de la personne concernée est obligatoire.',
            'person_birth_date.required' => 'La date de naissance est obligatoire.',
            'person_birth_date.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'person_birth_place.required' => 'Le lieu de naissance est obligatoire.',
            
            'father_name.required' => 'Le nom du père est obligatoire.',
            'mother_name.required' => 'Le nom de la mère est obligatoire.',
            
            'family_relationship.required' => 'Le lien familial est obligatoire.',
            'pickup_method.required' => 'Le mode de retrait est obligatoire.',
            
            'attachments.*.mimes' => 'Les fichiers doivent être au format PDF, JPG, JPEG ou PNG.',
            'attachments.*.max' => 'Chaque fichier ne doit pas dépasser 5 MB.',
        ]);

        // Générer un numéro de référence unique
        $validated['reference_number'] = BirthCertificateRequest::generateReferenceNumber();

        // Traiter les pièces jointes
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('birth-certificate-requests', 'public');
                $attachmentPaths[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ];
            }
        }
        $validated['attachments'] = $attachmentPaths;

        // Créer la demande
        $birthRequest = BirthCertificateRequest::create($validated);

        // Envoyer l'email de confirmation au demandeur
        try {
            Mail::to($validated['requester_email'])->send(new BirthCertificateRequestReceived($birthRequest));
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email demande extrait: ' . $e->getMessage());
        }

        // Envoyer une notification aux admins
        try {
            $adminEmail = env('MAIL_FROM_ADDRESS', 'mairie@orodara.bf');
            Mail::to($adminEmail)->send(new \App\Mail\BirthCertificateRequestAdmin($birthRequest));
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email admin: ' . $e->getMessage());
        }

        return redirect()->route('birth-certificate.track')
            ->with('success', 'Votre demande a été enregistrée avec succès.')
            ->with('reference', $birthRequest->reference_number);
    }

    public function track()
    {
        return view('birth-certificate.track');
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'reference_number' => ['required', 'string'],
            'email' => ['required', 'email'],
        ]);

        $birthRequest = BirthCertificateRequest::where('reference_number', $request->reference_number)
            ->where('requester_email', $request->email)
            ->first();

        if (!$birthRequest) {
            return back()->withErrors([
                'reference_number' => 'Aucune demande trouvée avec ces informations.',
            ]);
        }

        return view('birth-certificate.status', compact('birthRequest'));
    }
}

