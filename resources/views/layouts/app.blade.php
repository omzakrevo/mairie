<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Site officiel de la Mairie d'ORODARA - Services en ligne, actualités, offres d'emploi">
    <meta name="keywords" content="mairie, orodara, burkina faso, administration, état civil, actes">
    <title>@yield('title', 'Mairie d\'ORODARA - Proche de vous, au service du développement local')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E40AF',
                        'primary-dark': '#1E3A8A',
                        secondary: '#059669',
                        'secondary-light': '#D1FAE5',
                        accent: '#F59E0B',
                        'accent-light': '#FEF3C7',
                        institutional: '#1F2937',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Merriweather', 'serif'],
                    },
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .gradient-overlay {
            background: linear-gradient(135deg, rgba(30, 64, 175, 0.85) 0%, rgba(5, 150, 105, 0.75) 50%, rgba(0, 0, 0, 0.4) 100%);
        }
        
        .hero-slide {
            animation: slideIn 1.2s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="bg-white font-sans">
    <!-- Navigation fixe -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-20">
                <!-- Logo et nom -->
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-primary to-secondary rounded-full flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                        🏛️
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-primary">Mairie d'ORODARA</h1>
                        <p class="text-xs text-gray-600">Burkina Faso</p>
                    </div>
                </div>
                
                <!-- Menu desktop -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('home') }}" class="px-4 py-2 text-gray-700 hover:text-primary hover:bg-blue-50 rounded-lg transition font-medium {{ request()->routeIs('home') ? 'text-primary bg-blue-50' : '' }}">
                        Accueil
                    </a>
                    <a href="{{ route('about') }}" class="px-4 py-2 text-gray-700 hover:text-primary hover:bg-blue-50 rounded-lg transition font-medium {{ request()->routeIs('about') ? 'text-primary bg-blue-50' : '' }}">
                        La mairie
                    </a>
                    <a href="{{ route('articles.index') }}" class="px-4 py-2 text-gray-700 hover:text-primary hover:bg-blue-50 rounded-lg transition font-medium {{ request()->routeIs('articles.*') ? 'text-primary bg-blue-50' : '' }}">
                        Journal
                    </a>
                    <a href="{{ route('offers.index') }}" class="px-4 py-2 text-gray-700 hover:text-primary hover:bg-blue-50 rounded-lg transition font-medium {{ request()->routeIs('offers.*') ? 'text-primary bg-blue-50' : '' }}">
                        Offres
                    </a>
                    <a href="{{ route('birth-certificate.create') }}" class="px-4 py-2 text-gray-700 hover:text-primary hover:bg-blue-50 rounded-lg transition font-medium {{ request()->routeIs('birth-certificate.*') ? 'text-primary bg-blue-50' : '' }}">
                        Services en ligne
                    </a>
                    <a href="{{ route('contact') }}" class="px-4 py-2 text-gray-700 hover:text-primary hover:bg-blue-50 rounded-lg transition font-medium {{ request()->routeIs('contact') ? 'text-primary bg-blue-50' : '' }}">
                        Contact
                    </a>
                </div>
                
                <!-- CTA et boutons -->
                <div class="hidden lg:flex items-center space-x-3">
                    <a href="{{ route('birth-certificate.create') }}" class="bg-accent hover:bg-yellow-600 text-white px-6 py-2.5 rounded-lg font-semibold shadow-md transition transform hover:scale-105">
                        Faire une demande
                    </a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-primary hover:text-primary-dark font-medium">
                            Admin
                        </a>
                    @endauth
                </div>
                
                <!-- Bouton mobile -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-gray-700">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Menu mobile -->
            <div x-show="mobileMenuOpen" x-cloak x-transition class="lg:hidden pb-4">
                <div class="flex flex-col space-y-1">
                    <a href="{{ route('home') }}" class="px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">Accueil</a>
                    <a href="{{ route('about') }}" class="px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">La mairie</a>
                    <a href="{{ route('articles.index') }}" class="px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">Journal</a>
                    <a href="{{ route('offers.index') }}" class="px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">Offres</a>
                    <a href="{{ route('birth-certificate.create') }}" class="px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">Services</a>
                    <a href="{{ route('contact') }}" class="px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-lg">Contact</a>
                    <a href="{{ route('birth-certificate.create') }}" class="px-4 py-3 bg-accent text-white rounded-lg font-semibold text-center">
                        Faire une demande
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Espaceur pour le header fixe -->
    <div class="h-20"></div>

    <!-- Contenu principal -->
    <main class="min-h-screen">
        @if(session('success'))
            <div class="container mx-auto px-4 pt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mx-auto px-4 pt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer moderne -->
    <footer class="bg-institutional text-white">
        <!-- Section principale du footer -->
        <div class="container mx-auto px-4 py-16">
            <div class="grid md:grid-cols-4 gap-12">
                <!-- À propos -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-lg flex items-center justify-center text-xl">
                            🏛️
                        </div>
                        <div>
                            <h3 class="text-lg font-bold">Mairie d'ORODARA</h3>
                            <p class="text-xs text-gray-400">Burkina Faso</p>
                        </div>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed mb-4">
                        Service public au service des citoyens. Une mairie moderne et accessible à tous.
                    </p>
                    <!-- Réseaux sociaux -->
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary rounded-full flex items-center justify-center transition">
                            <span class="text-lg">📘</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary rounded-full flex items-center justify-center transition">
                            <span class="text-lg">🐦</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-primary rounded-full flex items-center justify-center transition">
                            <span class="text-lg">📺</span>
                        </a>
                    </div>
                </div>
                
                <!-- Liens rapides -->
                <div>
                    <h4 class="font-bold mb-6 text-lg">Liens rapides</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-accent transition flex items-center group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            Accueil
                        </a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-accent transition flex items-center group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            La mairie
                        </a></li>
                        <li><a href="{{ route('articles.index') }}" class="text-gray-300 hover:text-accent transition flex items-center group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            Actualités
                        </a></li>
                        <li><a href="{{ route('offers.index') }}" class="text-gray-300 hover:text-accent transition flex items-center group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            Offres
                        </a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div>
                    <h4 class="font-bold mb-6 text-lg">Nos services</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('birth-certificate.create') }}" class="text-gray-300 hover:text-accent transition flex items-center group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            Extrait de naissance
                        </a></li>
                        <li><a href="{{ route('birth-certificate.track') }}" class="text-gray-300 hover:text-accent transition flex items-center group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            Suivi de demande
                        </a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-accent transition flex items-center group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            Contact
                        </a></li>
                    </ul>
                </div>
                
                <!-- Contact & Newsletter -->
                <div>
                    <h4 class="font-bold mb-6 text-lg">Contactez-nous</h4>
                    <ul class="space-y-3 text-sm text-gray-300 mb-6">
                        <li class="flex items-start">
                            <span class="text-accent mr-2">📍</span>
                            <span>Centre-ville, ORODARA<br>Burkina Faso</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-accent mr-2">📞</span>
                            <span>+226 XX XX XX XX</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-accent mr-2">✉️</span>
                            <span>mairie@orodara.bf</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Bas du footer -->
        <div class="border-t border-gray-700">
            <div class="container mx-auto px-4 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                    <p>&copy; {{ date('Y') }} Mairie d'ORODARA. Tous droits réservés.</p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="hover:text-accent transition">Mentions légales</a>
                        <a href="#" class="hover:text-accent transition">Politique de confidentialité</a>
                        <a href="#" class="hover:text-accent transition">Plan du site</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

