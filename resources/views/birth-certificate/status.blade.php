@extends('layouts.app')

@section('title', 'Statut de la demande - Mairie d\'ORODARA')

@section('content')
<div class="bg-primary text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Statut de votre demande</h1>
        <p class="mt-2">Référence : {{ $birthRequest->reference_number }}</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- Statut actuel -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <div class="text-center mb-8">
                @php
                    $statusColors = [
                        'recu' => 'bg-blue-100 text-blue-800',
                        'en_traitement' => 'bg-yellow-100 text-yellow-800',
                        'pret' => 'bg-green-100 text-green-800',
                        'rejete' => 'bg-red-100 text-red-800',
                    ];
                    $color = $statusColors[$birthRequest->status] ?? 'bg-gray-100 text-gray-800';
                @endphp
                <span class="inline-block {{ $color }} text-2xl px-6 py-3 rounded-full font-bold">
                    {{ $birthRequest->getStatusLabel() }}
                </span>
            </div>

            <!-- Timeline -->
            <div class="relative">
                <div class="absolute left-8 top-0 bottom-0 w-1 bg-gray-200"></div>
                
                <div class="relative space-y-8">
                    <!-- Reçu -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-16 h-16 rounded-full {{ $birthRequest->status == 'recu' || $birthRequest->status == 'en_traitement' || $birthRequest->status == 'pret' || $birthRequest->status == 'rejete' ? 'bg-primary' : 'bg-gray-300' }} flex items-center justify-center text-white text-2xl">
                            ✓
                        </div>
                        <div class="ml-6 flex-1">
                            <h3 class="font-bold text-lg">Demande reçue</h3>
                            <p class="text-gray-600 text-sm">
                                {{ $birthRequest->created_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                    </div>

                    <!-- En traitement -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-16 h-16 rounded-full {{ $birthRequest->status == 'en_traitement' || $birthRequest->status == 'pret' ? 'bg-primary' : 'bg-gray-300' }} flex items-center justify-center text-white text-2xl">
                            @if($birthRequest->status == 'en_traitement' || $birthRequest->status == 'pret')
                                ✓
                            @else
                                ⋯
                            @endif
                        </div>
                        <div class="ml-6 flex-1">
                            <h3 class="font-bold text-lg">En cours de traitement</h3>
                            <p class="text-gray-600 text-sm">
                                Votre demande est en cours de vérification
                            </p>
                        </div>
                    </div>

                    <!-- Prêt ou Rejeté -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-16 h-16 rounded-full {{ $birthRequest->status == 'pret' ? 'bg-green-600' : ($birthRequest->status == 'rejete' ? 'bg-red-600' : 'bg-gray-300') }} flex items-center justify-center text-white text-2xl">
                            @if($birthRequest->status == 'pret')
                                ✓
                            @elseif($birthRequest->status == 'rejete')
                                ✕
                            @else
                                ⋯
                            @endif
                        </div>
                        <div class="ml-6 flex-1">
                            @if($birthRequest->status == 'pret')
                                <h3 class="font-bold text-lg text-green-600">Document prêt</h3>
                                <p class="text-gray-600 text-sm">
                                    Votre document est prêt à être retiré
                                </p>
                            @elseif($birthRequest->status == 'rejete')
                                <h3 class="font-bold text-lg text-red-600">Demande rejetée</h3>
                                <p class="text-gray-600 text-sm">
                                    Votre demande a été rejetée
                                </p>
                            @else
                                <h3 class="font-bold text-lg">Finalisation</h3>
                                <p class="text-gray-600 text-sm">
                                    En attente de finalisation
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails de la demande -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-2xl font-bold mb-6">Détails de votre demande</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Demandeur</h3>
                    <p>{{ $birthRequest->getRequesterFullName() }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Email</h3>
                    <p>{{ $birthRequest->requester_email }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Personne concernée</h3>
                    <p>{{ $birthRequest->getPersonFullName() }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Date de naissance</h3>
                    <p>{{ $birthRequest->person_birth_date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Mode de retrait</h3>
                    <p>{{ $birthRequest->pickup_method == 'presentiel' ? 'Retrait en personne' : 'Envoi postal' }}</p>
                </div>
                <div>
                    <h3 class="text-sm text-gray-600 font-semibold mb-2">Date de demande</h3>
                    <p>{{ $birthRequest->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>

            @if($birthRequest->admin_notes)
            <div class="mt-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <h3 class="text-sm text-gray-600 font-semibold mb-2">Note de l'administration</h3>
                <p>{{ $birthRequest->admin_notes }}</p>
            </div>
            @endif
        </div>

        <!-- Message selon le statut -->
        @if($birthRequest->status == 'pret')
        <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded mb-8">
            <div class="flex items-center">
                <span class="text-3xl mr-3">✅</span>
                <div>
                    <h3 class="font-bold text-lg text-green-800">Votre document est prêt !</h3>
                    @if($birthRequest->pickup_method == 'presentiel')
                        <p class="text-green-700">
                            Vous pouvez venir retirer votre extrait de naissance à la mairie aux horaires d'ouverture.
                            N'oubliez pas votre pièce d'identité.
                        </p>
                    @else
                        <p class="text-green-700">
                            Votre document sera envoyé à l'adresse indiquée dans les prochains jours.
                        </p>
                    @endif
                </div>
            </div>
        </div>
        @elseif($birthRequest->status == 'rejete')
        <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded mb-8">
            <div class="flex items-center">
                <span class="text-3xl mr-3">❌</span>
                <div>
                    <h3 class="font-bold text-lg text-red-800">Demande rejetée</h3>
                    <p class="text-red-700">
                        Votre demande n'a pas pu être traitée. Veuillez contacter la mairie pour plus d'informations.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Boutons d'action -->
        <div class="flex justify-center space-x-4">
            <a href="{{ route('birth-certificate.track') }}" class="bg-primary hover:bg-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition">
                Vérifier à nouveau
            </a>
            <a href="{{ route('home') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold transition">
                Retour à l'accueil
            </a>
        </div>
    </div>
</div>
@endsection

