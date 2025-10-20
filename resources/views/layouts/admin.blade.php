<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration') - Mairie d\'ORODARA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E40AF',
                        secondary: '#059669',
                        accent: '#F59E0B',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen" x-data="{ sidebarOpen: true }">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
            class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-800 text-white transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static">
            <div class="flex items-center justify-between h-16 px-6 bg-gray-900">
                <span class="text-xl font-bold">Admin ORODARA</span>
                <button @click="sidebarOpen = false" class="lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <nav class="mt-6">
                <!-- Tableau de bord -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary' : 'hover:bg-gray-700' }} transition">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">📊</span>
                        <span class="font-medium">Tableau de bord</span>
                    </div>
                </a>
                
                <!-- Séparateur -->
                <div class="px-6 py-3 mt-2">
                    <p class="text-xs uppercase text-gray-400 font-semibold tracking-wider">Gestion de contenu</p>
                </div>
                
                <!-- Articles -->
                <a href="{{ route('admin.articles.index') }}" class="flex items-center justify-between px-6 py-3 {{ request()->routeIs('admin.articles.*') ? 'bg-primary' : 'hover:bg-gray-700' }} transition">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">📰</span>
                        <span class="font-medium">Articles</span>
                    </div>
                </a>
                
                <!-- Offres -->
                <a href="{{ route('admin.offers.index') }}" class="flex items-center justify-between px-6 py-3 {{ request()->routeIs('admin.offers.*') ? 'bg-primary' : 'hover:bg-gray-700' }} transition">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">💼</span>
                        <span class="font-medium">Offres</span>
                    </div>
                </a>
                
                <!-- Séparateur -->
                <div class="px-6 py-3 mt-2">
                    <p class="text-xs uppercase text-gray-400 font-semibold tracking-wider">Services citoyens</p>
                </div>
                
                <!-- Demandes d'actes -->
                <a href="{{ route('admin.requests.index') }}" class="flex items-center justify-between px-6 py-3 {{ request()->routeIs('admin.requests.*') ? 'bg-primary' : 'hover:bg-gray-700' }} transition">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">📄</span>
                        <span class="font-medium">Demandes</span>
                    </div>
                    @php
                        $pendingCount = \App\Models\BirthCertificateRequest::pending()->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full font-bold">{{ $pendingCount }}</span>
                    @endif
                </a>
                
                @if(auth()->user()->isAdmin())
                <!-- Séparateur -->
                <div class="px-6 py-3 mt-2">
                    <p class="text-xs uppercase text-gray-400 font-semibold tracking-wider">Administration</p>
                </div>
                
                <!-- Utilisateurs -->
                <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-6 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-primary' : 'hover:bg-gray-700' }} transition">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">👥</span>
                        <span class="font-medium">Utilisateurs</span>
                    </div>
                </a>
                @endif
                
                <!-- Ligne de séparation -->
                <div class="border-t border-gray-700 my-6 mx-4"></div>
                
                <!-- Lien vers le site public -->
                <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between px-6 py-3 hover:bg-gray-700 transition">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">🌐</span>
                        <span class="font-medium">Site public</span>
                    </div>
                    <span class="text-xs">↗</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="flex items-center justify-between h-16 px-6">
                    <!-- Bouton menu mobile -->
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    
                    <!-- Titre de la page (desktop uniquement) -->
                    <div class="hidden lg:block">
                        <h2 class="text-lg font-semibold text-gray-800">Administration</h2>
                    </div>
                    
                    <!-- Informations utilisateur -->
                    <div class="flex items-center space-x-4 ml-auto">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs bg-primary text-white px-3 py-1 rounded-full font-semibold lg:hidden">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm bg-red-100 hover:bg-red-200 text-red-600 px-4 py-2 rounded-lg font-medium transition">
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-6 bg-gray-100">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6" role="alert">
                        <div class="flex items-center">
                            <span class="text-xl mr-3">✅</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                        <div class="flex items-center">
                            <span class="text-xl mr-3">❌</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

