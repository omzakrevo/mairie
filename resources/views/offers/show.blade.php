@extends('layouts.app')

@section('title', $offer->title . ' - Mairie d\'ORODARA')

@section('content')
<div class="bg-primary text-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <span class="inline-block bg-secondary text-white text-sm px-4 py-1 rounded-full mb-4">
                {{ $offer->getTypeLabel() }}
            </span>
            <h1 class="text-4xl font-bold mb-4">{{ $offer->title }}</h1>
            <div class="flex items-center space-x-6 text-sm">
                <span>📝 Réf: {{ $offer->reference }}</span>
                <span>📅 Publié le {{ $offer->published_at->format('d F Y') }}</span>
                <span>👁️ {{ $offer->views }} vues</span>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- Alerte date limite -->
        @if($offer->days_remaining <= 7)
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded">
            <div class="flex items-center">
                <span class="text-2xl mr-3">⏰</span>
                <div>
                    <p class="font-bold">Attention - Date limite proche !</p>
                    <p>Il ne reste que {{ $offer->days_remaining }} jour(s) pour répondre à cette offre.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Informations principales -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <div class="grid md:grid-cols-2 gap-6 mb-8 pb-8 border-b">
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Type d'offre</h3>
                    <p class="text-lg">{{ $offer->getTypeLabel() }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Référence</h3>
                    <p class="text-lg font-mono">{{ $offer->reference }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Date de publication</h3>
                    <p class="text-lg">{{ $offer->published_at->format('d F Y') }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Date limite</h3>
                    <p class="text-lg text-red-600 font-bold">{{ $offer->deadline->format('d F Y') }}</p>
                </div>
            </div>

            <div class="prose max-w-none">
                {!! $offer->description !!}
            </div>
        </div>

        <!-- Téléchargement du dossier -->
        @if($offer->document_path)
        <div class="bg-accent/10 border-2 border-accent rounded-lg p-8 text-center mb-8">
            <div class="text-6xl mb-4">📄</div>
            <h3 class="text-2xl font-bold mb-2">Dossier d'appel d'offres</h3>
            <p class="text-gray-600 mb-6">
                Téléchargez le dossier complet pour consulter toutes les informations nécessaires.
            </p>
            <a href="{{ asset('storage/' . $offer->document_path) }}" target="_blank" 
                class="inline-block bg-accent hover:bg-yellow-600 text-white px-8 py-3 rounded-lg font-semibold transition">
                📥 Télécharger le dossier
            </a>
        </div>
        @endif

        <!-- Informations de contact -->
        <div class="bg-gray-50 rounded-lg p-6 mb-8">
            <h3 class="font-bold text-lg mb-4">Informations complémentaires</h3>
            <p class="text-gray-700 mb-4">
                Pour toute question concernant cette offre, veuillez contacter le secrétariat de la mairie :
            </p>
            <div class="space-y-2 text-gray-700">
                <p>📞 Téléphone : +226 XX XX XX XX</p>
                <p>✉️ Email : mairie@orodara.bf</p>
                <p>🕒 Horaires : Lundi - Vendredi, 7h30 - 12h30 / 15h00 - 17h30</p>
            </div>
        </div>

        <!-- Bouton retour -->
        <div class="text-center">
            <a href="{{ route('offers.index') }}" class="inline-block bg-primary hover:bg-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition">
                ← Retour aux offres
            </a>
        </div>
    </div>
</div>
@endsection

