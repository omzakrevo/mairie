@extends('layouts.admin')

@section('title', 'Modifier l\'offre')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Modifier l'offre</h1>
    <a href="{{ route('admin.offers.index') }}" class="text-primary hover:text-blue-800 text-sm mt-2 inline-block">
        ← Retour
    </a>
</div>

<form action="{{ route('admin.offers.update', $offer) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-8">
    @csrf
    @method('PUT')

    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium mb-2">Titre *</label>
            <input type="text" name="title" value="{{ old('title', $offer->title) }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Type *</label>
            <select name="type" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
                <option value="emploi" {{ $offer->type === 'emploi' ? 'selected' : '' }}>Offre d'emploi</option>
                <option value="appel_offre" {{ $offer->type === 'appel_offre' ? 'selected' : '' }}>Appel d'offres</option>
                <option value="marche_public" {{ $offer->type === 'marche_public' ? 'selected' : '' }}>Marché public</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Référence *</label>
            <input type="text" name="reference" value="{{ old('reference', $offer->reference) }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Date limite *</label>
            <input type="date" name="deadline" value="{{ old('deadline', $offer->deadline->format('Y-m-d')) }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Document PDF</label>
            <input type="file" name="document" accept=".pdf"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
            @if($offer->document_path)
                <p class="text-sm text-gray-500 mt-1">Document actuel : {{ basename($offer->document_path) }}</p>
            @endif
        </div>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">Description *</label>
        <textarea name="description" rows="10" required
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">{{ old('description', $offer->description) }}</textarea>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">Statut *</label>
        <select name="status" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
            <option value="draft" {{ $offer->status === 'draft' ? 'selected' : '' }}>Brouillon</option>
            <option value="published" {{ $offer->status === 'published' ? 'selected' : '' }}>Publié</option>
            <option value="closed" {{ $offer->status === 'closed' ? 'selected' : '' }}>Fermé</option>
        </select>
    </div>

    <div class="flex justify-between pt-6 border-t">
        <a href="{{ route('admin.offers.index') }}" class="text-gray-600 hover:text-gray-800">Annuler</a>
        <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition">
            Mettre à jour
        </button>
    </div>
</form>
@endsection

