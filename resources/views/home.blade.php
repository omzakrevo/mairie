@extends('layouts.app')

@section('title', 'Accueil - Mairie d\'ORODARA')

@section('content')
<!-- Section Héro avec image de fond -->
<section class="relative h-[600px] overflow-hidden">
    <!-- Image de fond avec votre photo de l'équipe municipale -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/team/orodara.jpg') }}" 
             alt="Équipe municipale d'ORODARA" 
             class="w-full h-full object-cover">
        <!-- Overlay gradient pour améliorer la lisibilité -->
        <div class="absolute inset-0 gradient-overlay"></div>
    </div>
    
    <!-- Contenu du héro -->
    <div class="relative container mx-auto px-4 h-full flex items-center">
        <div class="max-w-3xl text-white hero-slide">
            <p class="text-accent font-semibold mb-3 text-lg">Bienvenue sur le site officiel</p>
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                Mairie d'ORODARA
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-gray-100 font-light leading-relaxed">
                Proche de vous, au service du développement local
            </p>
            <p class="text-lg mb-10 text-gray-200">
                Effectuez vos démarches administratives en ligne simplement et rapidement. 
                Une mairie moderne pour des citoyens connectés.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('birth-certificate.create') }}" 
                   class="inline-flex items-center bg-secondary hover:bg-green-700 text-white px-8 py-4 rounded-lg font-semibold shadow-xl transition transform hover:scale-105 hover:-translate-y-1">
                    <span class="text-2xl mr-3">📄</span>
                    <span>Faire une demande d'acte</span>
                </a>
                <a href="{{ route('articles.index') }}" 
                   class="inline-flex items-center bg-white/10 backdrop-blur hover:bg-white/20 text-white border-2 border-white px-8 py-4 rounded-lg font-semibold transition transform hover:scale-105">
                    <span class="text-2xl mr-3">📰</span>
                    <span>Voir les actualités</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Défilement vers le bas -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</section>

<!-- Section Services en ligne -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <p class="text-accent font-semibold text-sm uppercase tracking-wider mb-3">Simplifiez vos démarches</p>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">💻 Vos Services en ligne</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Gagnez du temps avec nos services dématérialisés accessibles 24h/24
            </p>
        </div>
        
        <div class="grid md:grid-cols-4 gap-8">
            <!-- Extrait de naissance -->
            <a href="{{ route('birth-certificate.create') }}" class="group bg-white p-8 rounded-2xl shadow-lg hover-lift border-t-4 border-secondary">
                <div class="w-20 h-20 bg-gradient-to-br from-secondary to-green-600 rounded-2xl flex items-center justify-center text-white text-4xl mb-6 group-hover:scale-110 transition-transform shadow-lg">
                    🧾
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-secondary transition">Extrait de naissance</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">Demandez votre extrait en quelques clics</p>
                <span class="text-secondary font-semibold group-hover:underline">Faire une demande →</span>
            </a>
            
            <!-- Acte de mariage -->
            <a href="{{ route('birth-certificate.create') }}" class="group bg-white p-8 rounded-2xl shadow-lg hover-lift border-t-4 border-primary">
                <div class="w-20 h-20 bg-gradient-to-br from-primary to-blue-600 rounded-2xl flex items-center justify-center text-white text-4xl mb-6 group-hover:scale-110 transition-transform shadow-lg">
                    👰
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition">Acte de mariage</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">Obtenez vos actes de mariage rapidement</p>
                <span class="text-primary font-semibold group-hover:underline">Faire une demande →</span>
            </a>
            
            <!-- Acte de décès -->
            <a href="{{ route('birth-certificate.create') }}" class="group bg-white p-8 rounded-2xl shadow-lg hover-lift border-t-4 border-gray-600">
                <div class="w-20 h-20 bg-gradient-to-br from-gray-600 to-gray-800 rounded-2xl flex items-center justify-center text-white text-4xl mb-6 group-hover:scale-110 transition-transform shadow-lg">
                    ⚰️
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-gray-700 transition">Acte de décès</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">Déclarez un décès ou demandez un acte</p>
                <span class="text-gray-700 font-semibold group-hover:underline">Faire une demande →</span>
            </a>
            
            <!-- Urbanisme -->
            <a href="{{ route('contact') }}" class="group bg-white p-8 rounded-2xl shadow-lg hover-lift border-t-4 border-accent">
                <div class="w-20 h-20 bg-gradient-to-br from-accent to-orange-600 rounded-2xl flex items-center justify-center text-white text-4xl mb-6 group-hover:scale-110 transition-transform shadow-lg">
                    🏠
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-accent transition">Urbanisme</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">Certificats et autorisations</p>
                <span class="text-accent font-semibold group-hover:underline">Nous contacter →</span>
            </a>
        </div>
        
        <!-- Barre de recherche universelle -->
        <div class="mt-16 max-w-3xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl p-2 flex items-center">
                <input type="text" placeholder="🔍 Rechercher une information, un service, un acte..." 
                       class="flex-1 px-6 py-4 text-lg rounded-l-xl focus:outline-none">
                <button class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl font-semibold transition">
                    Rechercher
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Section Mot du Maire -->
<section class="py-20 bg-gradient-to-br from-accent-light to-yellow-50">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <!-- Photo du maire -->
                <div class="flex-shrink-0">
                    <div class="relative">
                        <img src="{{ asset('images/team/orodara.jpg') }}" 
                             alt="Maire d'ORODARA" 
                             class="w-64 h-64 rounded-full object-cover shadow-2xl border-4 border-white">
                        <div class="absolute -bottom-4 -right-4 bg-accent text-white px-6 py-2 rounded-full font-bold shadow-lg">
                            Le Maire
                        </div>
                    </div>
                </div>
                
                <!-- Message -->
                <div class="flex-1">
                    <p class="text-accent font-semibold text-sm uppercase tracking-wider mb-3">Message du maire</p>
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 mb-6">
                        "Une mairie proche de vous"
                    </h2>
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 text-lg leading-relaxed mb-4 font-serif italic">
                            Chers concitoyens, c'est avec un grand plaisir que je vous accueille sur le site web officiel de notre commune. 
                            Ce nouvel outil numérique marque une étape importante dans notre volonté de moderniser l'administration communale 
                            et de rapprocher les services publics des citoyens.
                        </p>
                        <p class="text-gray-700 text-lg leading-relaxed font-serif italic">
                            Notre objectif est de vous offrir un service public de qualité, accessible et transparent. 
                            N'hésitez pas à utiliser les services en ligne mis à votre disposition.
                        </p>
                    </div>
                    <div class="mt-8 flex items-center">
                        <div class="h-1 w-16 bg-accent mr-4"></div>
                        <div>
                            <p class="font-bold text-primary text-lg">Le Maire d'ORODARA</p>
                            <p class="text-sm text-gray-600">Au service de la commune</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Journal de la Commune -->
@if($recentArticles->count() > 0)
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-12">
            <div>
                <p class="text-accent font-semibold text-sm uppercase tracking-wider mb-2">Restez informés</p>
                <h2 class="text-4xl font-bold text-gray-900">📰 Le Journal de la Commune</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="hidden md:inline-flex items-center bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition transform hover:scale-105">
                Toutes les actualités
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($recentArticles->take(3) as $article)
            <article class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift group">
                <!-- Image -->
                <div class="relative overflow-hidden h-56">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                            <span class="text-white text-6xl">📰</span>
                        </div>
                    @endif
                    @if($article->category)
                        <span class="absolute top-4 left-4 bg-accent text-white text-xs px-4 py-2 rounded-full font-bold shadow-lg">
                            {{ $article->category }}
                        </span>
                    @endif
                </div>
                
                <!-- Contenu -->
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $article->published_at->format('d M Y') }}
                        </span>
                        <span class="mx-2">•</span>
                        <span>{{ $article->views }} vues</span>
                    </div>
                    
                    <h3 class="font-bold text-xl mb-3 line-clamp-2 group-hover:text-primary transition">
                        <a href="{{ route('articles.show', $article) }}">
                            {{ $article->title }}
                        </a>
                    </h3>
                    
                    @if($article->excerpt)
                        <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed">{{ $article->excerpt }}</p>
                    @endif
                    
                    <a href="{{ route('articles.show', $article) }}" class="inline-flex items-center text-primary hover:text-primary-dark font-semibold group-hover:underline">
                        Lire la suite
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
        
        <!-- Bouton mobile -->
        <div class="text-center mt-12 md:hidden">
            <a href="{{ route('articles.index') }}" class="inline-flex items-center bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-lg font-semibold transition">
                Toutes les actualités
            </a>
        </div>
    </div>
</section>
@endif

<!-- Section Offres & Recrutements -->
@if($activeOffers->count() > 0)
<section class="py-20 bg-gradient-to-br from-blue-50 to-green-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-accent font-semibold text-sm uppercase tracking-wider mb-2">Opportunités</p>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">📢 Appels d'offres et Recrutements</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Découvrez les dernières opportunités de la commune</p>
        </div>
        
        <div class="max-w-4xl mx-auto space-y-4">
            @foreach($activeOffers as $offer)
            <div class="bg-white rounded-xl shadow-md hover:shadow-2xl transition-all p-6 hover-lift border-l-4 {{ $offer->type === 'emploi' ? 'border-secondary' : ($offer->type === 'appel_offre' ? 'border-primary' : 'border-accent') }}">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="px-4 py-1 rounded-full text-xs font-bold {{ $offer->type === 'emploi' ? 'bg-secondary-light text-secondary' : ($offer->type === 'appel_offre' ? 'bg-blue-100 text-primary' : 'bg-accent-light text-accent') }}">
                                {{ $offer->getTypeLabel() }}
                            </span>
                            <span class="text-sm text-gray-500">Réf: <span class="font-mono">{{ $offer->reference }}</span></span>
                        </div>
                        <h3 class="font-bold text-xl mb-2 text-gray-900">
                            <a href="{{ route('offers.show', $offer) }}" class="hover:text-primary transition">
                                {{ $offer->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm line-clamp-2">{!! Str::limit(strip_tags($offer->description), 100) !!}</p>
                    </div>
                    <div class="flex-shrink-0 text-center md:text-right">
                        <div class="mb-3">
                            <p class="text-sm text-gray-500 mb-1">Date limite</p>
                            <p class="text-lg font-bold {{ $offer->days_remaining <= 7 ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $offer->deadline->format('d/m/Y') }}
                            </p>
                            <p class="text-xs {{ $offer->days_remaining <= 7 ? 'text-red-600' : 'text-gray-500' }} font-semibold">
                                {{ $offer->days_remaining }} jours restants
                            </p>
                        </div>
                        <a href="{{ route('offers.show', $offer) }}" class="inline-block bg-primary hover:bg-primary-dark text-white px-6 py-2 rounded-lg text-sm font-semibold transition">
                            Voir les détails →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('offers.index') }}" class="inline-flex items-center text-primary hover:text-primary-dark font-semibold text-lg">
                Voir toutes les offres
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Section Compteurs / Statistiques -->
<section class="py-16 bg-primary text-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 text-center">
            <div class="fade-in-up">
                <div class="text-5xl font-bold mb-2">1200+</div>
                <p class="text-blue-200 text-lg">Actes délivrés cette année</p>
            </div>
            <div class="fade-in-up">
                <div class="text-5xl font-bold mb-2">{{ \App\Models\Article::published()->count() }}</div>
                <p class="text-blue-200 text-lg">Articles publiés</p>
            </div>
            <div class="fade-in-up">
                <div class="text-5xl font-bold mb-2">{{ \App\Models\Offer::active()->count() }}</div>
                <p class="text-blue-200 text-lg">Offres actives</p>
            </div>
            <div class="fade-in-up">
                <div class="text-5xl font-bold mb-2">24/7</div>
                <p class="text-blue-200 text-lg">Service en ligne disponible</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Infos pratiques -->
<section class="py-20 bg-blue-900 text-white relative overflow-hidden">
    <!-- Motif décoratif -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/2 translate-y-1/2"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4">📍 Informations pratiques</h2>
            <p class="text-xl text-blue-200">Nous sommes là pour vous servir</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8 mb-12">
            <!-- Horaires -->
            <div class="bg-white/10 backdrop-blur rounded-2xl p-8 text-center hover:bg-white/20 transition">
                <div class="text-5xl mb-4">🕒</div>
                <h3 class="text-2xl font-bold mb-4">Horaires d'ouverture</h3>
                <div class="space-y-2 text-blue-100">
                    <p><span class="font-semibold">Lundi - Vendredi</span></p>
                    <p>7h30 - 12h30</p>
                    <p>15h00 - 17h30</p>
                    <p class="mt-4"><span class="font-semibold">Samedi</span> : Fermé</p>
                </div>
            </div>
            
            <!-- Contact -->
            <div class="bg-white/10 backdrop-blur rounded-2xl p-8 text-center hover:bg-white/20 transition">
                <div class="text-5xl mb-4">📞</div>
                <h3 class="text-2xl font-bold mb-4">Nous contacter</h3>
                <div class="space-y-3 text-blue-100">
                    <p class="flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        +226 XX XX XX XX
                    </p>
                    <p class="flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        mairie@orodara.bf
                    </p>
                    <a href="{{ route('contact') }}" class="inline-block mt-4 bg-accent hover:bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold transition">
                        Envoyez-nous un message
                    </a>
                </div>
            </div>
            
            <!-- Adresse -->
            <div class="bg-white/10 backdrop-blur rounded-2xl p-8 text-center hover:bg-white/20 transition">
                <div class="text-5xl mb-4">📍</div>
                <h3 class="text-2xl font-bold mb-4">Localisation</h3>
                <div class="space-y-2 text-blue-100">
                    <p class="font-semibold">Mairie d'ORODARA</p>
                    <p>Centre-ville</p>
                    <p>ORODARA</p>
                    <p>Burkina Faso</p>
                    <a href="{{ route('contact') }}" class="inline-block mt-4 border-2 border-white hover:bg-white hover:text-primary text-white px-6 py-2 rounded-lg font-semibold transition">
                        Voir la carte
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bande CTA finale -->
<section class="py-16 bg-gradient-to-r from-secondary to-green-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Besoin d'aide pour vos démarches ?</h2>
        <p class="text-xl mb-8 text-green-100">Notre équipe est à votre disposition pour vous accompagner</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('birth-certificate.track') }}" class="bg-white hover:bg-gray-100 text-secondary px-8 py-4 rounded-lg font-bold shadow-xl transition transform hover:scale-105">
                🔍 Suivre une demande
            </a>
            <a href="{{ route('contact') }}" class="bg-accent hover:bg-yellow-600 text-white px-8 py-4 rounded-lg font-bold shadow-xl transition transform hover:scale-105">
                💬 Contactez-nous
            </a>
        </div>
    </div>
</section>
@endsection

