<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BirthCertificateRequest;
use Illuminate\Http\Request;

class BirthCertificateApiController extends Controller
{
    /**
     * Store a new birth certificate request via API
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester_lastname' => 'required|string|max:255',
            'requester_firstname' => 'required|string|max:255',
            'requester_phone' => 'required|string|max:20',
            'requester_email' => 'required|email|max:255',
            'requester_address' => 'required|string|max:500',
            'person_lastname' => 'required|string|max:255',
            'person_firstname' => 'required|string|max:255',
            'person_birth_date' => 'required|date|before:today',
            'person_birth_place' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'family_relationship' => 'required|string|max:255',
            'pickup_method' => 'required|in:presentiel,postal',
        ]);

        $validated['reference_number'] = BirthCertificateRequest::generateReferenceNumber();
        
        $birthRequest = BirthCertificateRequest::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Demande enregistrée avec succès',
            'data' => [
                'reference_number' => $birthRequest->reference_number,
                'status' => $birthRequest->status,
                'created_at' => $birthRequest->created_at,
            ]
        ], 201);
    }

    /**
     * Get birth certificate request by reference
     */
    public function show($reference)
    {
        $request = BirthCertificateRequest::where('reference_number', $reference)->first();

        if (!$request) {
            return response()->json([
                'success' => false,
                'message' => 'Demande introuvable'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'reference_number' => $request->reference_number,
                'status' => $request->status,
                'status_label' => $request->getStatusLabel(),
                'requester_name' => $request->getRequesterFullName(),
                'person_name' => $request->getPersonFullName(),
                'created_at' => $request->created_at,
                'processed_at' => $request->processed_at,
            ]
        ]);
    }
}

