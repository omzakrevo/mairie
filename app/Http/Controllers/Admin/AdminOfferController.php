<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminOfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with('creator')
            ->latest()
            ->paginate(15);

        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        return view('admin.offers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:emploi,appel_offre,marche_public'],
            'description' => ['required', 'string'],
            'reference' => ['required', 'string', 'max:100', 'unique:offers'],
            'deadline' => ['required', 'date', 'after:today'],
            'document' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'status' => ['required', 'in:draft,published'],
        ]);

        if ($request->hasFile('document')) {
            $validated['document_path'] = $request->file('document')->store('offers', 'public');
        }

        $validated['created_by'] = auth()->id();
        
        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        Offer::create($validated);

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offre créée avec succès.');
    }

    public function show(Offer $offer)
    {
        $offer->load('creator');
        return view('admin.offers.show', compact('offer'));
    }

    public function edit(Offer $offer)
    {
        return view('admin.offers.edit', compact('offer'));
    }

    public function update(Request $request, Offer $offer)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:emploi,appel_offre,marche_public'],
            'description' => ['required', 'string'],
            'reference' => ['required', 'string', 'max:100', 'unique:offers,reference,' . $offer->id],
            'deadline' => ['required', 'date'],
            'document' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'status' => ['required', 'in:draft,published,closed'],
        ]);

        if ($request->hasFile('document')) {
            if ($offer->document_path) {
                Storage::disk('public')->delete($offer->document_path);
            }
            $validated['document_path'] = $request->file('document')->store('offers', 'public');
        }

        if ($validated['status'] === 'published' && $offer->status !== 'published') {
            $validated['published_at'] = now();
        }

        $offer->update($validated);

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offre mise à jour avec succès.');
    }

    public function destroy(Offer $offer)
    {
        if ($offer->document_path) {
            Storage::disk('public')->delete($offer->document_path);
        }

        $offer->delete();

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offre supprimée avec succès.');
    }

    public function publish(Offer $offer)
    {
        $offer->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Offre publiée avec succès.');
    }
}

