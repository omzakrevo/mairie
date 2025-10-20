@extends('layouts.app')

@section('title', 'Offres - Mairie d\'ORODARA')

@section('content')
<div class="bg-primary text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Offres & Appels d'offres</h1>
        <p class="mt-2">Consultez nos offres d'emploi et marchés publics</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="{{ route('offers.index') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium mb-2">Type d'offre</label>
                <select name="type" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
                    <option value="">Tous les types</option>
                    <option value="emploi" {{ request('type') == 'emploi' ? 'selected' : '' }}>Offres d'emploi</option>
                    <option value="appel_offre" {{ request('type') == 'appel_offre' ? 'selected' : '' }}>Appels d'offres</option>
                    <option value="marche_public" {{ request('type') == 'marche_public' ? 'selected' : '' }}>Marchés publics</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-6 py-2 rounded-lg font-semibold transition">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Liste des offres -->
    @if($offers->count() > 0)
        <div class="space-y-6 mb-8">
            @foreach($offers as $offer)
            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden">
                <div class="md:flex">
                    <div class="md:flex-1 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-block bg-secondary text-white text-sm px-4 py-1 rounded-full">
                                {{ $offer->getTypeLabel() }}
                            </span>
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <span>Réf: {{ $offer->reference }}</span>
                                @if($offer->days_remaining <= 7)
                                    <span class="text-red-600 font-semibold">⏰ {{ $offer->days_remaining }} jours restants</span>
                                @else
                                    <span>📅 {{ $offer->days_remaining }} jours restants</span>
                                @endif
                            </div>
                        </div>
                        
                        <h2 class="text-2xl font-bold mb-3">
                            <a href="{{ route('offers.show', $offer) }}" class="hover:text-primary">
                                {{ $offer->title }}
                            </a>
                        </h2>
                        
                        <div class="text-gray-700 mb-4 line-clamp-3">
                            {!! Str::limit(strip_tags($offer->description), 200) !!}
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                <span class="font-semibold">Date limite:</span> 
                                <span class="text-red-600">{{ $offer->deadline->format('d/m/Y') }}</span>
                            </div>
                            <a href="{{ route('offers.show', $offer) }}" class="text-primary hover:text-blue-800 font-semibold">
                                Voir les détails →
                            </a>
                        </div>
                    </div>
                    @if($offer->document_path)
                    <div class="md:w-48 bg-gray-50 p-6 flex items-center justify-center border-l">
                        <a href="{{ asset('storage/' . $offer->document_path) }}" target="_blank" 
                            class="text-center hover:text-primary transition">
                            <div class="text-5xl mb-2">📄</div>
                            <p class="text-sm font-semibold">Télécharger<br>le dossier</p>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $offers->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-6xl mb-4">📋</div>
            <h3 class="text-2xl font-bold mb-2">Aucune offre disponible</h3>
            <p class="text-gray-600">
                Il n'y a actuellement aucune offre active correspondant à vos critères.
            </p>
        </div>
    @endif
</div>
@endsection

