<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BirthCertificateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\BirthCertificateStatusUpdate;

class AdminRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = BirthCertificateRequest::with('processor')
            ->latest();

        // Filtrer par statut
        if ($status = $request->input('status')) {
            $query->byStatus($status);
        }

        // Recherche
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('requester_lastname', 'like', "%{$search}%")
                  ->orWhere('requester_firstname', 'like', "%{$search}%")
                  ->orWhere('requester_email', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(15);

        return view('admin.requests.index', compact('requests'));
    }

    public function show(BirthCertificateRequest $birthCertificateRequest)
    {
        $birthCertificateRequest->load('processor');
        return view('admin.requests.show', ['birthRequest' => $birthCertificateRequest]);
    }

    public function updateStatus(Request $request, BirthCertificateRequest $birthCertificateRequest)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:recu,en_traitement,pret,rejete'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['processed_by'] = auth()->id();
        $validated['processed_at'] = now();

        $birthCertificateRequest->update($validated);

        // Envoyer un email de notification au demandeur
        try {
            Mail::to($birthCertificateRequest->requester_email)->send(new BirthCertificateStatusUpdate($birthCertificateRequest));
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email statut: ' . $e->getMessage());
        }

        return back()->with('success', 'Statut mis à jour avec succès.');
    }

    public function download(BirthCertificateRequest $birthCertificateRequest, $index)
    {
        $attachments = $birthCertificateRequest->attachments ?? [];

        if (!isset($attachments[$index])) {
            abort(404);
        }

        $attachment = $attachments[$index];
        $path = $attachment['path'];

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download($path, $attachment['original_name']);
    }

    public function exportCsv(Request $request)
    {
        $query = BirthCertificateRequest::with('processor');

        if ($status = $request->input('status')) {
            $query->byStatus($status);
        }

        $requests = $query->get();

        $filename = 'demandes_extraits_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($requests) {
            $file = fopen('php://output', 'w');
            
            // BOM UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // En-têtes
            fputcsv($file, [
                'Référence',
                'Date de demande',
                'Demandeur',
                'Email',
                'Téléphone',
                'Personne concernée',
                'Date de naissance',
                'Lieu de naissance',
                'Statut',
                'Traité par',
                'Date de traitement',
            ], ';');

            // Données
            foreach ($requests as $req) {
                fputcsv($file, [
                    $req->reference_number,
                    $req->created_at->format('d/m/Y H:i'),
                    $req->getRequesterFullName(),
                    $req->requester_email,
                    $req->requester_phone,
                    $req->getPersonFullName(),
                    $req->person_birth_date->format('d/m/Y'),
                    $req->person_birth_place,
                    $req->getStatusLabel(),
                    $req->processor?->name ?? '-',
                    $req->processed_at?->format('d/m/Y H:i') ?? '-',
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function sendEmail(Request $request, BirthCertificateRequest $birthCertificateRequest)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        try {
            Mail::to($birthCertificateRequest->requester_email)->send(
                new \App\Mail\CustomMessage($birthCertificateRequest, $validated['subject'], $validated['message'])
            );

            return back()->with('success', 'Email envoyé avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'envoi de l\'email: ' . $e->getMessage());
        }
    }
}

