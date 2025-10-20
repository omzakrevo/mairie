@extends('layouts.admin')

@section('title', 'Articles')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Articles & Actualités</h1>
            <p class="text-gray-600 mt-1">Gérez les articles du site</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="bg-primary hover:bg-blue-800 text-white px-6 py-2 rounded-lg font-semibold transition">
            ➕ Nouvel article
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vues</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($articles as $article)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ Str::limit($article->title, 50) }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $article->category ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $article->author->name }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                        {{ $article->published_at ? $article->published_at->format('d/m/Y') : '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $article->status === 'published' ? 'Publié' : 'Brouillon' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        👁️ {{ $article->views }}
                    </td>
                    <td class="px-6 py-4 text-sm whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('articles.show', $article) }}" target="_blank" class="text-blue-600 hover:text-blue-800" title="Voir">👁️</a>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-primary hover:text-blue-800" title="Modifier">✏️</a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <div class="text-4xl mb-2">📰</div>
                        <p class="text-gray-500">Aucun article trouvé</p>
                        <a href="{{ route('admin.articles.create') }}" class="text-primary hover:text-blue-800 font-semibold mt-2 inline-block">
                            Créer le premier article
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($articles->hasPages())
    <div class="px-6 py-4 border-t">
        {{ $articles->links() }}
    </div>
    @endif
</div>
@endsection

