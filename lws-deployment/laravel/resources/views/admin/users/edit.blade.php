@extends('layouts.admin')

@section('title', 'Modifier l\'utilisateur')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Modifier l'utilisateur</h1>
    <a href="{{ route('admin.users.index') }}" class="text-primary text-sm mt-2 inline-block">← Retour</a>
</div>

<form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white rounded-lg shadow p-8 max-w-2xl">
    @csrf
    @method('PUT')

    <div class="space-y-6">
        <div>
            <label class="block text-sm font-medium mb-2">Nom *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Nouveau mot de passe</label>
            <input type="password" name="password"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
            <p class="text-sm text-gray-500 mt-1">Laissez vide pour ne pas changer</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Rôle *</label>
            <select name="role" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
                <option value="lecteur" {{ $user->role === 'lecteur' ? 'selected' : '' }}>Lecteur</option>
                <option value="secretaire" {{ $user->role === 'secretaire' ? 'selected' : '' }}>Secrétaire</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrateur</option>
            </select>
        </div>

        <div>
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }} class="mr-2">
                <span class="text-sm">Compte actif</span>
            </label>
        </div>
    </div>

    <div class="flex justify-between pt-6 mt-6 border-t">
        <a href="{{ route('admin.users.index') }}" class="text-gray-600">Annuler</a>
        <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition">
            Mettre à jour
        </button>
    </div>
</form>
@endsection

