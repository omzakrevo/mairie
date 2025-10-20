@extends('layouts.app')

@section('title', 'Demande d\'extrait de naissance - Mairie d\'ORODARA')

@section('content')
<div class="bg-primary text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Demande d'extrait de naissance</h1>
        <p class="mt-2">Faites votre demande en ligne en quelques minutes</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- Instructions -->
        <div class="bg-blue-50 border-l-4 border-primary p-6 mb-8 rounded">
            <h3 class="font-bold text-lg mb-2">📋 Instructions</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li>• Remplissez tous les champs obligatoires (*)</li>
                <li>• Joignez une copie de votre pièce d'identité (Format accepté : PDF, JPG, PNG - Max: 5 MB)</li>
                <li>• Vous recevrez un numéro de référence pour suivre votre demande</li>
                <li>• Vous serez notifié par email de l'évolution de votre demande</li>
            </ul>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('birth-certificate.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-8">
            @csrf

            <!-- Informations du demandeur -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-6 pb-2 border-b">Vos informations</h2>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Nom *</label>
                        <input type="text" name="requester_lastname" value="{{ old('requester_lastname') }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('requester_lastname') border-red-500 @enderror">
                        @error('requester_lastname')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Prénom *</label>
                        <input type="text" name="requester_firstname" value="{{ old('requester_firstname') }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('requester_firstname') border-red-500 @enderror">
                        @error('requester_firstname')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Téléphone *</label>
                        <input type="tel" name="requester_phone" value="{{ old('requester_phone') }}" required
                            placeholder="+226 XX XX XX XX"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('requester_phone') border-red-500 @enderror">
                        @error('requester_phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Email *</label>
                        <input type="email" name="requester_email" value="{{ old('requester_email') }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('requester_email') border-red-500 @enderror">
                        @error('requester_email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2">Adresse complète *</label>
                        <textarea name="requester_address" rows="3" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('requester_address') border-red-500 @enderror">{{ old('requester_address') }}</textarea>
                        @error('requester_address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informations de la personne concernée -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-6 pb-2 border-b">Personne concernée par l'extrait</h2>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Nom *</label>
                        <input type="text" name="person_lastname" value="{{ old('person_lastname') }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('person_lastname') border-red-500 @enderror">
                        @error('person_lastname')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Prénom *</label>
                        <input type="text" name="person_firstname" value="{{ old('person_firstname') }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('person_firstname') border-red-500 @enderror">
                        @error('person_firstname')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Date de naissance *</label>
                        <input type="date" name="person_birth_date" value="{{ old('person_birth_date') }}" required max="{{ date('Y-m-d') }}"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('person_birth_date') border-red-500 @enderror">
                        @error('person_birth_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Lieu de naissance *</label>
                        <input type="text" name="person_birth_place" value="{{ old('person_birth_place') }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('person_birth_place') border-red-500 @enderror">
                        @error('person_birth_place')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informations des parents -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-6 pb-2 border-b">Informations des parents</h2>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Nom complet du père *</label>
                        <input type="text" name="father_name" value="{{ old('father_name') }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('father_name') border-red-500 @enderror">
                        @error('father_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Nom complet de la mère *</label>
                        <input type="text" name="mother_name" value="{{ old('mother_name') }}" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('mother_name') border-red-500 @enderror">
                        @error('mother_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Lien familial et mode de retrait -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-6 pb-2 border-b">Autres informations</h2>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Lien familial avec la personne concernée *</label>
                        <select name="family_relationship" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('family_relationship') border-red-500 @enderror">
                            <option value="">Choisir...</option>
                            <option value="Moi-même" {{ old('family_relationship') == 'Moi-même' ? 'selected' : '' }}>Moi-même</option>
                            <option value="Père" {{ old('family_relationship') == 'Père' ? 'selected' : '' }}>Père</option>
                            <option value="Mère" {{ old('family_relationship') == 'Mère' ? 'selected' : '' }}>Mère</option>
                            <option value="Enfant" {{ old('family_relationship') == 'Enfant' ? 'selected' : '' }}>Enfant</option>
                            <option value="Conjoint(e)" {{ old('family_relationship') == 'Conjoint(e)' ? 'selected' : '' }}>Conjoint(e)</option>
                            <option value="Frère/Sœur" {{ old('family_relationship') == 'Frère/Sœur' ? 'selected' : '' }}>Frère/Sœur</option>
                            <option value="Autre" {{ old('family_relationship') == 'Autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('family_relationship')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Mode de retrait *</label>
                        <select name="pickup_method" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('pickup_method') border-red-500 @enderror">
                            <option value="presentiel" {{ old('pickup_method') == 'presentiel' ? 'selected' : '' }}>Retrait en personne à la mairie</option>
                            <option value="postal" {{ old('pickup_method') == 'postal' ? 'selected' : '' }}>Envoi postal</option>
                        </select>
                        @error('pickup_method')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Pièces jointes -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-6 pb-2 border-b">Pièces jointes</h2>
                
                <div>
                    <label class="block text-sm font-medium mb-2">Documents (CNI, justificatifs...)</label>
                    <input type="file" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('attachments.*') border-red-500 @enderror">
                    <p class="text-sm text-gray-600 mt-2">
                        Formats acceptés : PDF, JPG, PNG (Max: 5 MB par fichier)
                    </p>
                    @error('attachments.*')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Boutons -->
            <div class="flex justify-between items-center pt-6 border-t">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-800">
                    ← Annuler
                </a>
                <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition">
                    Soumettre la demande
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

