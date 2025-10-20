@extends('layouts.app')

@section('title', 'Suivi de demande - Mairie d\'ORODARA')

@section('content')
<div class="bg-primary text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Suivi de votre demande</h1>
        <p class="mt-2">Consultez l'état d'avancement de votre demande d'extrait de naissance</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto">
        @if(session('reference'))
        <div class="bg-green-100 border-l-4 border-green-500 p-6 mb-8 rounded">
            <div class="flex items-center mb-4">
                <span class="text-3xl mr-3">✅</span>
                <div>
                    <h3 class="font-bold text-lg">Demande enregistrée avec succès !</h3>
                    <p class="text-sm">Votre numéro de référence :</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded text-center">
                <p class="text-2xl font-bold text-primary font-mono">{{ session('reference') }}</p>
                <p class="text-sm text-gray-600 mt-2">Conservez ce numéro pour suivre votre demande</p>
            </div>
        </div>
        @endif

        <!-- Formulaire de recherche -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold mb-6">Vérifier le statut de votre demande</h2>
            
            <form action="{{ route('birth-certificate.check-status') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium mb-2">Numéro de référence *</label>
                    <input type="text" name="reference_number" value="{{ old('reference_number', session('reference')) }}" required
                        placeholder="EN-XXXXXXXX-XXXXXX"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('reference_number') border-red-500 @enderror">
                    @error('reference_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Email utilisé lors de la demande *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition">
                    🔍 Vérifier le statut
                </button>
            </form>
        </div>

        <!-- Informations -->
        <div class="mt-8 bg-blue-50 rounded-lg p-6">
            <h3 class="font-bold mb-3">ℹ️ Informations utiles</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li>• Le numéro de référence vous a été envoyé par email après votre demande</li>
                <li>• Le traitement d'une demande prend généralement 3 à 5 jours ouvrables</li>
                <li>• Vous recevrez un email à chaque changement de statut</li>
                <li>• Pour toute question : mairie@orodara.bf ou +226 XX XX XX XX</li>
            </ul>
        </div>
    </div>
</div>
@endsection

