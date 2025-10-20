@extends('layouts.admin')

@section('title', 'Nouvel article')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Créer un nouvel article</h1>
    <a href="{{ route('admin.articles.index') }}" class="text-primary hover:text-blue-800 text-sm mt-2 inline-block">
        ← Retour à la liste
    </a>
</div>

<form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-8">
    @csrf

    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium mb-2">Titre *</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('title') border-red-500 @enderror">
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Catégorie</label>
            <input type="text" name="category" value="{{ old('category') }}" list="categories"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
            <datalist id="categories">
                @foreach($categories as $cat)
                <option value="{{ $cat }}">
                @endforeach
            </datalist>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Image</label>
            <input type="file" name="image" accept="image/*"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">Extrait (résumé)</label>
        <textarea name="excerpt" rows="3"
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">{{ old('excerpt') }}</textarea>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">Contenu *</label>
        <textarea name="content" rows="15" required
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
        @error('content')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium mb-2">Statut *</label>
        <select name="status" required
            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Brouillon</option>
            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Publié</option>
        </select>
    </div>

    <div class="flex justify-between items-center pt-6 border-t">
        <a href="{{ route('admin.articles.index') }}" class="text-gray-600 hover:text-gray-800">
            Annuler
        </a>
        <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition">
            Créer l'article
        </button>
    </div>
</form>
@endsection

