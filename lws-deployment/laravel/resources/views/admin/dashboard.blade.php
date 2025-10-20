@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Tableau de bord</h1>
    <p class="text-gray-600 mt-1">Vue d'ensemble de l'activité de la mairie</p>
</div>

<!-- Statistiques globales -->
<div class="grid md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Demandes totales</p>
                <p class="text-3xl font-bold text-primary">{{ $stats['total_requests'] }}</p>
            </div>
            <div class="text-4xl">📄</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">En attente</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_requests'] }}</p>
            </div>
            <div class="text-4xl">⏳</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Articles publiés</p>
                <p class="text-3xl font-bold text-secondary">{{ $stats['published_articles'] }}</p>
            </div>
            <div class="text-4xl">📰</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Offres actives</p>
                <p class="text-3xl font-bold text-accent">{{ $stats['active_offers'] }}</p>
            </div>
            <div class="text-4xl">💼</div>
        </div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6 mb-8">
    <!-- Demandes par statut -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Demandes par statut</h2>
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Reçues</span>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $requestsByStatus['recu'] ?? 0 }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">En traitement</span>
                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $requestsByStatus['en_traitement'] ?? 0 }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Prêtes</span>
                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $requestsByStatus['pret'] ?? 0 }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Rejetées</span>
                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $requestsByStatus['rejete'] ?? 0 }}
                </span>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Statistiques</h2>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Temps moyen de traitement</span>
                    <span class="font-bold">{{ number_format($avgProcessingTime ?? 0, 1) }} jours</span>
                </div>
            </div>
            <div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Total utilisateurs</span>
                    <span class="font-bold">{{ $stats['total_users'] }}</span>
                </div>
            </div>
            <div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Articles (total)</span>
                    <span class="font-bold">{{ $stats['total_articles'] }}</span>
                </div>
            </div>
            <div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Offres (total)</span>
                    <span class="font-bold">{{ $stats['total_offers'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Demandes récentes -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold">Demandes récentes</h2>
            <a href="{{ route('admin.requests.index') }}" class="text-primary hover:text-blue-800 text-sm font-semibold">
                Voir tout →
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Référence</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Demandeur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentRequests as $request)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-mono">{{ $request->reference_number }}</td>
                    <td class="px-6 py-4 text-sm">{{ $request->getRequesterFullName() }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $request->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $colors = [
                                'recu' => 'bg-blue-100 text-blue-800',
                                'en_traitement' => 'bg-yellow-100 text-yellow-800',
                                'pret' => 'bg-green-100 text-green-800',
                                'rejete' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs font-semibold rounded {{ $colors[$request->status] }}">
                            {{ $request->getStatusLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('admin.requests.show', $request) }}" class="text-primary hover:text-blue-800">
                            Voir →
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Aucune demande récente
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

