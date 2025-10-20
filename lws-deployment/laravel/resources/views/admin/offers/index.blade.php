@extends('layouts.admin')

@section('title', 'Offres')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Offres & Appels d'offres</h1>
            <p class="text-gray-600 mt-1">Gérez les offres du site</p>
        </div>
        <a href="{{ route('admin.offers.create') }}" class="bg-primary hover:bg-blue-800 text-white px-6 py-2 rounded-lg font-semibold transition">
            ➕ Nouvelle offre
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Référence</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date limite</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($offers as $offer)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ Str::limit($offer->title, 50) }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $offer->getTypeLabel() }}
                    </td>
                    <td class="px-6 py-4 text-sm font-mono text-gray-600">
                        {{ $offer->reference }}
                    </td>
                    <td class="px-6 py-4 text-sm whitespace-nowrap">
                        <span class="{{ $offer->isExpired() ? 'text-red-600' : 'text-gray-600' }}">
                            {{ $offer->deadline->format('d/m/Y') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $offer->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($offer->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('offers.show', $offer) }}" target="_blank" class="text-blue-600 hover:text-blue-800">👁️</a>
                            <a href="{{ route('admin.offers.edit', $offer) }}" class="text-primary hover:text-blue-800">✏️</a>
                            <form action="{{ route('admin.offers.destroy', $offer) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette offre ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="text-4xl mb-2">💼</div>
                        <p class="text-gray-500">Aucune offre trouvée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($offers->hasPages())
    <div class="px-6 py-4 border-t">
        {{ $offers->links() }}
    </div>
    @endif
</div>
@endsection

