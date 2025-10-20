@extends('layouts.app')

@section('title', 'À propos - Mairie d\'ORODARA')

@section('content')
<!-- Section Héro -->
<section class="relative py-20 bg-gradient-to-br from-primary to-secondary text-white overflow-hidden">
    <!-- Motif décoratif -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-white rounded-full translate-y-1/2 -translate-x-1/2"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">La Mairie d'ORODARA</h1>
            <p class="text-xl md:text-2xl text-blue-100 leading-relaxed">
                Une équipe dévouée au service du développement local et de nos concitoyens
            </p>
        </div>
    </div>
</section>

<!-- Section Équipe municipale -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <p class="text-accent font-semibold text-sm uppercase tracking-wider mb-3">Notre équipe</p>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">👥 L'équipe municipale</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Découvrez les membres de notre équipe qui œuvrent quotidiennement pour le bien-être de la commune
            </p>
        </div>
        
        <!-- Photo de l'équipe -->
        <div class="max-w-5xl mx-auto mb-16">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                <img src="{{ asset('images/team/orodara.jpg') }}" 
                     alt="Équipe municipale de la Mairie d'ORODARA" 
                     class="w-full h-auto object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                    <h3 class="text-3xl font-bold mb-2">L'équipe municipale d'ORODARA</h3>
                    <p class="text-lg text-blue-100">Une équipe unie au service de la commune</p>
                </div>
            </div>
        </div>
        
        <!-- Section Maire -->
        <div class="max-w-4xl mx-auto mb-16">
            <div class="bg-gradient-to-br from-primary to-secondary rounded-2xl p-8 md:p-12 text-white">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <!-- Photo du maire -->
                    <div class="flex-shrink-0">
                        <div class="relative">
                            <img src="{{ asset('images/team/orodara.jpg') }}" 
                                 alt="Maire d'ORODARA" 
                                 class="w-48 h-48 rounded-full object-cover shadow-2xl border-4 border-white">
                            <div class="absolute -bottom-2 -right-2 bg-accent text-white px-4 py-2 rounded-full font-bold shadow-lg text-sm">
                                Le Maire
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message du maire -->
                    <div class="flex-1 text-center md:text-left">
                        <h4 class="text-2xl font-bold mb-4">Message du Maire</h4>
                        <p class="text-lg text-blue-100 leading-relaxed mb-4">
                            "Chers concitoyens, c'est avec un grand plaisir que je vous accueille sur le site web officiel de notre commune. 
                            Ce nouvel outil numérique marque une étape importante dans notre volonté de moderniser l'administration communale."
                        </p>
                        <p class="text-blue-200 font-semibold">Le Maire d'ORODARA</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Description de l'équipe -->
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-br from-blue-50 to-green-50 rounded-2xl p-8 md:p-12">
                <div class="text-center mb-8">
                    <h4 class="text-2xl font-bold text-gray-900 mb-4">Une équipe diversifiée et compétente</h4>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Notre équipe municipale rassemble des professionnels expérimentés, des élus dévoués 
                        et des agents administratifs compétents, tous unis par la même volonté de servir 
                        les intérêts de la commune d'ORODARA.
                    </p>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center text-white text-2xl mx-auto mb-4">
                            👨‍💼
                        </div>
                        <h5 class="font-bold text-lg mb-2">Élus municipaux</h5>
                        <p class="text-gray-600 text-sm">Représentants démocratiquement élus de la population</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center text-white text-2xl mx-auto mb-4">
                            👩‍💼
                        </div>
                        <h5 class="font-bold text-lg mb-2">Agents administratifs</h5>
                        <p class="text-gray-600 text-sm">Professionnels qualifiés pour vos démarches</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center text-white text-2xl mx-auto mb-4">
                            🛡️
                        </div>
                        <h5 class="font-bold text-lg mb-2">Forces de l'ordre</h5>
                        <p class="text-gray-600 text-sm">Sécurité et protection des citoyens</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Mission et valeurs -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-accent font-semibold text-sm uppercase tracking-wider mb-3">Notre mission</p>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Au service de la commune</h2>
                    <div class="space-y-6">
                        <p class="text-lg text-gray-600 leading-relaxed">
                            La Mairie d'ORODARA s'engage à offrir des services administratifs de qualité, 
                            accessibles à tous les citoyens. Notre mission est de faciliter vos démarches 
                            tout en favorisant le développement local.
                        </p>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            Nous œuvrons pour une administration moderne, transparente et proche des citoyens, 
                            en mettant l'accent sur l'efficacité et la qualité du service public.
                        </p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                        <div class="text-4xl mb-4">🏛️</div>
                        <h3 class="font-bold text-lg mb-2">Transparence</h3>
                        <p class="text-sm text-gray-600">Administration ouverte et accessible</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                        <div class="text-4xl mb-4">⚡</div>
                        <h3 class="font-bold text-lg mb-2">Efficacité</h3>
                        <p class="text-sm text-gray-600">Services rapides et de qualité</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                        <div class="text-4xl mb-4">🤝</div>
                        <h3 class="font-bold text-lg mb-2">Proximité</h3>
                        <p class="text-sm text-gray-600">Écoute et accompagnement</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                        <div class="text-4xl mb-4">🌱</div>
                        <h3 class="font-bold text-lg mb-2">Développement</h3>
                        <p class="text-sm text-gray-600">Croissance et modernisation</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Services -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <p class="text-accent font-semibold text-sm uppercase tracking-wider mb-3">Nos services</p>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">💼 Services municipaux</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Une gamme complète de services pour répondre à tous vos besoins administratifs
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl text-center hover-lift">
                <div class="w-20 h-20 bg-primary rounded-2xl flex items-center justify-center text-white text-4xl mx-auto mb-6">
                    📄
                </div>
                <h3 class="text-xl font-bold mb-4">État civil</h3>
                <p class="text-gray-600 mb-6">Extraits de naissance, mariage, décès et autres actes d'état civil</p>
                <a href="{{ route('birth-certificate.create') }}" class="inline-block bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition">
                    Faire une demande
                </a>
            </div>
            
            <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl text-center hover-lift">
                <div class="w-20 h-20 bg-secondary rounded-2xl flex items-center justify-center text-white text-4xl mx-auto mb-6">
                    🏠
                </div>
                <h3 class="text-xl font-bold mb-4">Urbanisme</h3>
                <p class="text-gray-600 mb-6">Certificats d'urbanisme, autorisations de construire et permis</p>
                <a href="{{ route('contact') }}" class="inline-block bg-secondary hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    Nous contacter
                </a>
            </div>
            
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-2xl text-center hover-lift">
                <div class="w-20 h-20 bg-accent rounded-2xl flex items-center justify-center text-white text-4xl mx-auto mb-6">
                    📋
                </div>
                <h3 class="text-xl font-bold mb-4">Administration</h3>
                <p class="text-gray-600 mb-6">Déclarations, attestations et autres documents administratifs</p>
                <a href="{{ route('contact') }}" class="inline-block bg-accent hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                    Plus d'infos
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section Contact -->
<section class="py-20 bg-gradient-to-br from-primary to-secondary text-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl font-bold mb-6">Besoin d'aide ?</h2>
            <p class="text-xl text-blue-100 mb-8">
                Notre équipe est à votre disposition pour vous accompagner dans vos démarches
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('contact') }}" class="bg-white hover:bg-gray-100 text-primary px-8 py-4 rounded-lg font-bold shadow-xl transition transform hover:scale-105">
                    📞 Nous contacter
                </a>
                <a href="{{ route('birth-certificate.create') }}" class="bg-accent hover:bg-yellow-600 text-white px-8 py-4 rounded-lg font-bold shadow-xl transition transform hover:scale-105">
                    📄 Faire une demande
                </a>
            </div>
        </div>
    </div>
</section>
@endsection