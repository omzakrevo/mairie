@extends('layouts.admin')

@section('title', 'Demandes d\'actes')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Demandes d'extraits de naissance</h1>
            <p class="text-gray-600 mt-1">Gérez les demandes en ligne</p>
        </div>
        <a href="{{ route('admin.requests.export-csv') }}" class="bg-secondary hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold transition">
            📥 Exporter CSV
        </a>
    </div>
</div>

<!-- Filtres -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form action="{{ route('admin.requests.index') }}" method="GET" class="grid md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium mb-2">Rechercher</label>
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Réf, nom, email..."
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
        </div>
        <div>
            <label class="block text-sm font-medium mb-2">Statut</label>
            <select name="status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
                <option value="">Tous</option>
                <option value="recu" {{ request('status') == 'recu' ? 'selected' : '' }}>Reçu</option>
                <option value="en_traitement" {{ request('status') == 'en_traitement' ? 'selected' : '' }}>En traitement</option>
                <option value="pret" {{ request('status') == 'pret' ? 'selected' : '' }}>Prêt</option>
                <option value="rejete" {{ request('status') == 'rejete' ? 'selected' : '' }}>Rejeté</option>
            </select>
        </div>
        <div class="md:col-span-2 flex items-end">
            <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-6 py-2 rounded-lg font-semibold transition mr-2">
                Rechercher
            </button>
            <a href="{{ route('admin.requests.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-semibold transition">
                Réinitialiser
            </a>
        </div>
    </form>
</div>

<!-- Liste des demandes -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Référence</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Demandeur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Personne concernée</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($requests as $request)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-mono whitespace-nowrap">
                        <a href="{{ route('admin.requests.show', $request) }}" class="text-primary hover:text-blue-800 font-semibold">
                            {{ $request->reference_number }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div>{{ $request->getRequesterFullName() }}</div>
                        <div class="text-gray-500 text-xs">{{ $request->requester_email }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div>{{ $request->getPersonFullName() }}</div>
                        <div class="text-gray-500 text-xs">{{ $request->person_birth_date->format('d/m/Y') }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                        {{ $request->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $colors = [
                                'recu' => 'bg-blue-100 text-blue-800',
                                'en_traitement' => 'bg-yellow-100 text-yellow-800',
                                'pret' => 'bg-green-100 text-green-800',
                                'rejete' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $colors[$request->status] }}">
                            {{ $request->getStatusLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm whitespace-nowrap">
                        <a href="{{ route('admin.requests.show', $request) }}" class="text-primary hover:text-blue-800 font-semibold">
                            Voir détails →
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="text-4xl mb-2">📭</div>
                        <p class="text-gray-500">Aucune demande trouvée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($requests->hasPages())
    <div class="px-6 py-4 border-t">
        {{ $requests->links() }}
    </div>
    @endif
</div>
@endsection

