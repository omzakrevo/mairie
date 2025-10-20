@extends('layouts.admin')

@section('title', 'Nouvelle offre')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Créer une nouvelle offre</h1>
    <a href="{{ route('admin.offers.index') }}" class="text-primary hover:text-blue-800 text-sm mt-2 inline-block">
        ← Retour
    </a>
</div>

<form action="{{ route('admin.offers.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-8">
    @csrf

    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium mb-2">Titre *</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Type *</label>
            <select name="type" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
                <option value="emploi">Offre d'emploi</option>
                <option value="appel_offre">Appel d'offres</option>
                <option value="marche_public">Marché public</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Référence *</label>
            <input type="text" name="reference" value="{{ old('reference') }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Date limite *</label>
            <input type="date" name="deadline" value="{{ old('deadline') }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Document PDF</label>
            <input type="file" name="document" accept=".pdf"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">Description *</label>
        <textarea name="description" rows="10" required
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">{{ old('description') }}</textarea>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">Statut *</label>
        <select name="status" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
            <option value="draft">Brouillon</option>
            <option value="published">Publié</option>
        </select>
    </div>

    <div class="flex justify-between pt-6 border-t">
        <a href="{{ route('admin.offers.index') }}" class="text-gray-600 hover:text-gray-800">Annuler</a>
        <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition">
            Créer l'offre
        </button>
    </div>
</form>
@endsection

