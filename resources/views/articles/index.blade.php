@extends('layouts.app')

@section('title', 'Actualités - Mairie d\'ORODARA')

@section('content')
<div class="bg-primary text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Actualités</h1>
        <p class="mt-2">Restez informé des dernières nouvelles de la commune</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <!-- Recherche et filtres -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="{{ route('articles.index') }}" method="GET" class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2">Rechercher</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Mots-clés..." 
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Catégorie</label>
                <select name="category" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-6 py-2 rounded-lg font-semibold transition w-full">
                    Rechercher
                </button>
            </div>
        </form>
    </div>

    <!-- Liste des articles -->
    @if($articles->count() > 0)
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            @foreach($articles as $article)
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-primary to-blue-600 flex items-center justify-center">
                        <span class="text-white text-6xl">📰</span>
                    </div>
                @endif
                <div class="p-6">
                    @if($article->category)
                        <span class="inline-block bg-accent text-white text-xs px-3 py-1 rounded-full mb-3">
                            {{ $article->category }}
                        </span>
                    @endif
                    <h2 class="font-bold text-xl mb-3">
                        <a href="{{ route('articles.show', $article) }}" class="hover:text-primary">
                            {{ $article->title }}
                        </a>
                    </h2>
                    @if($article->excerpt)
                        <p class="text-gray-600 mb-4 line-clamp-3">{{ $article->excerpt }}</p>
                    @endif
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <span>📅 {{ $article->published_at->format('d/m/Y') }}</span>
                        <span>👁️ {{ $article->views }} vues</span>
                    </div>
                    <a href="{{ route('articles.show', $article) }}" class="text-primary hover:text-blue-800 font-semibold">
                        Lire la suite →
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-6xl mb-4">📭</div>
            <h3 class="text-2xl font-bold mb-2">Aucun article trouvé</h3>
            <p class="text-gray-600 mb-6">
                Aucun article ne correspond à vos critères de recherche.
            </p>
            <a href="{{ route('articles.index') }}" class="text-primary hover:text-blue-800 font-semibold">
                Voir tous les articles
            </a>
        </div>
    @endif
</div>
@endsection

