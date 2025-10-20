@extends('layouts.app')

@section('title', $article->title . ' - Mairie d\'ORODARA')

@section('content')
<div class="bg-primary text-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            @if($article->category)
                <span class="inline-block bg-accent text-white text-sm px-3 py-1 rounded-full mb-4">
                    {{ $article->category }}
                </span>
            @endif
            <h1 class="text-4xl font-bold mb-4">{{ $article->title }}</h1>
            <div class="flex items-center space-x-6 text-sm">
                <span>✍️ {{ $article->author->name }}</span>
                <span>📅 {{ $article->published_at->format('d F Y') }}</span>
                <span>👁️ {{ $article->views }} vues</span>
                <span>⏱️ {{ $article->reading_time }} min de lecture</span>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <article class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            @if($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-96 object-cover">
            @endif
            
            <div class="p-8">
                @if($article->excerpt)
                    <div class="text-xl text-gray-700 font-semibold mb-6 pb-6 border-b">
                        {{ $article->excerpt }}
                    </div>
                @endif

                <div class="prose max-w-none">
                    {!! $article->content !!}
                </div>
            </div>
        </article>

        <!-- Articles similaires -->
        @if($relatedArticles->count() > 0)
        <div class="mb-8">
            <h2 class="text-2xl font-bold mb-6">Articles similaires</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($relatedArticles as $related)
                <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    @if($related->image)
                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-gradient-to-br from-primary to-blue-600 flex items-center justify-center">
                            <span class="text-white text-4xl">📰</span>
                        </div>
                    @endif
                    <div class="p-4">
                        <h3 class="font-bold mb-2 line-clamp-2">
                            <a href="{{ route('articles.show', $related) }}" class="hover:text-primary">
                                {{ $related->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ $related->published_at->format('d/m/Y') }}
                        </p>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Bouton retour -->
        <div class="text-center">
            <a href="{{ route('articles.index') }}" class="inline-block bg-primary hover:bg-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition">
                ← Retour aux actualités
            </a>
        </div>
    </div>
</div>
@endsection

