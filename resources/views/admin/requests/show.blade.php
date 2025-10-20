@extends('layouts.admin')

@section('title', 'Demande ' . $birthRequest->reference_number)

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between mb-2">
        <h1 class="text-3xl font-bold text-gray-900">Demande {{ $birthRequest->reference_number }}</h1>
        <span class="px-4 py-2 text-sm font-bold rounded-full {{ $birthRequest->getStatusColor() == 'blue' ? 'bg-blue-100 text-blue-800' : ($birthRequest->getStatusColor() == 'yellow' ? 'bg-yellow-100 text-yellow-800' : ($birthRequest->getStatusColor() == 'green' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')) }}">
            {{ $birthRequest->getStatusLabel() }}
        </span>
    </div>
    <a href="{{ route('admin.requests.index') }}" class="text-primary hover:text-blue-800 text-sm">
        ← Retour à la liste
    </a>
</div>

<div class="grid md:grid-cols-3 gap-6">
    <!-- Informations principales -->
    <div class="md:col-span-2 space-y-6">
        <!-- Informations du demandeur -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4 pb-2 border-b">Informations du demandeur</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-600">Nom complet</label>
                    <p class="font-semibold">{{ $birthRequest->getRequesterFullName() }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Email</label>
                    <p class="font-semibold">{{ $birthRequest->requester_email }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Téléphone</label>
                    <p class="font-semibold">{{ $birthRequest->requester_phone }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Mode de retrait</label>
                    <p class="font-semibold">
                        {{ $birthRequest->pickup_method == 'presentiel' ? 'En personne' : 'Envoi postal' }}
                    </p>
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm text-gray-600">Adresse</label>
                    <p class="font-semibold">{{ $birthRequest->requester_address }}</p>
                </div>
            </div>
        </div>

        <!-- Informations de la personne concernée -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4 pb-2 border-b">Personne concernée</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-600">Nom complet</label>
                    <p class="font-semibold">{{ $birthRequest->getPersonFullName() }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Lien familial</label>
                    <p class="font-semibold">{{ $birthRequest->family_relationship }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Date de naissance</label>
                    <p class="font-semibold">{{ $birthRequest->person_birth_date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Lieu de naissance</label>
                    <p class="font-semibold">{{ $birthRequest->person_birth_place }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Nom du père</label>
                    <p class="font-semibold">{{ $birthRequest->father_name }}</p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Nom de la mère</label>
                    <p class="font-semibold">{{ $birthRequest->mother_name }}</p>
                </div>
            </div>
        </div>

        <!-- Pièces jointes -->
        @if($birthRequest->attachments && count($birthRequest->attachments) > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4 pb-2 border-b">Pièces jointes</h2>
            <div class="space-y-2">
                @foreach($birthRequest->attachments as $index => $attachment)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">📎</span>
                        <div>
                            <p class="font-semibold text-sm">{{ $attachment['original_name'] }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($attachment['size'] / 1024, 2) }} KB</p>
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $attachment['path']) }}" target="_blank" 
                        class="bg-primary hover:bg-blue-800 text-white px-4 py-2 rounded text-sm font-semibold transition">
                        Télécharger
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Actions et traitement -->
    <div class="space-y-6">
        <!-- Changer le statut -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold mb-4">Changer le statut</h3>
            <form action="{{ route('admin.requests.update-status', $birthRequest) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                
                <div>
                    <label class="block text-sm font-medium mb-2">Nouveau statut</label>
                    <select name="status" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
                        <option value="recu" {{ $birthRequest->status == 'recu' ? 'selected' : '' }}>Reçu</option>
                        <option value="en_traitement" {{ $birthRequest->status == 'en_traitement' ? 'selected' : '' }}>En traitement</option>
                        <option value="pret" {{ $birthRequest->status == 'pret' ? 'selected' : '' }}>Prêt</option>
                        <option value="rejete" {{ $birthRequest->status == 'rejete' ? 'selected' : '' }}>Rejeté</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Note interne</label>
                    <textarea name="admin_notes" rows="3" 
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">{{ $birthRequest->admin_notes }}</textarea>
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-blue-800 text-white px-4 py-2 rounded-lg font-semibold transition">
                    Mettre à jour
                </button>
            </form>
        </div>

        <!-- Informations de traitement -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold mb-4">Informations de traitement</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <label class="text-gray-600">Date de demande</label>
                    <p class="font-semibold">{{ $birthRequest->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                @if($birthRequest->processed_at)
                <div>
                    <label class="text-gray-600">Date de traitement</label>
                    <p class="font-semibold">{{ $birthRequest->processed_at->format('d/m/Y à H:i') }}</p>
                </div>
                @endif
                @if($birthRequest->processor)
                <div>
                    <label class="text-gray-600">Traité par</label>
                    <p class="font-semibold">{{ $birthRequest->processor->name }}</p>
                </div>
                @endif
                <div>
                    <label class="text-gray-600">Temps de traitement</label>
                    <p class="font-semibold">{{ $birthRequest->getProcessingDays() }} jours</p>
                </div>
            </div>
        </div>

        <!-- Envoyer un email personnalisé -->
        <div class="bg-white rounded-lg shadow p-6" x-data="{ showEmail: false }">
            <button @click="showEmail = !showEmail" class="w-full bg-accent hover:bg-yellow-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                ✉️ Envoyer un email
            </button>
            
            <form x-show="showEmail" x-cloak action="{{ route('admin.requests.send-email', $birthRequest) }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Sujet</label>
                    <input type="text" name="subject" required class="w-full px-3 py-2 border rounded text-sm focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Message</label>
                    <textarea name="message" rows="4" required class="w-full px-3 py-2 border rounded text-sm focus:ring-2 focus:ring-primary"></textarea>
                </div>
                <button type="submit" class="w-full bg-accent hover:bg-yellow-600 text-white px-4 py-2 rounded font-semibold transition text-sm">
                    Envoyer
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

