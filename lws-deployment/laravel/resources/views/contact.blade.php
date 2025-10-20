@extends('layouts.app')

@section('title', 'Contact - Mairie d\'ORODARA')

@section('content')
<div class="bg-primary text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Contactez-nous</h1>
        <p class="mt-2">Nous sommes à votre écoute</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="grid md:grid-cols-2 gap-12">
        <!-- Formulaire de contact -->
        <div>
            <h2 class="text-2xl font-bold mb-6">Envoyez-nous un message</h2>
            <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium mb-2">Nom complet *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Téléphone</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Objet *</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('subject') border-red-500 @enderror">
                    @error('subject')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Message *</label>
                    <textarea name="message" rows="6" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bg-primary hover:bg-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition w-full">
                    Envoyer le message
                </button>
            </form>
        </div>

        <!-- Informations de contact -->
        <div>
            <h2 class="text-2xl font-bold mb-6">Nos coordonnées</h2>
            
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="text-2xl mr-4">📍</div>
                        <div>
                            <h3 class="font-bold mb-1">Adresse</h3>
                            <p class="text-gray-600">Mairie d'ORODARA<br>ORODARA, Burkina Faso</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-2xl mr-4">📞</div>
                        <div>
                            <h3 class="font-bold mb-1">Téléphone</h3>
                            <p class="text-gray-600">+226 XX XX XX XX</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-2xl mr-4">✉️</div>
                        <div>
                            <h3 class="font-bold mb-1">Email</h3>
                            <p class="text-gray-600">mairie@orodara.bf</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-2xl mr-4">🕒</div>
                        <div>
                            <h3 class="font-bold mb-1">Horaires d'ouverture</h3>
                            <p class="text-gray-600">
                                Lundi - Vendredi : 7h30 - 12h30 / 15h00 - 17h30<br>
                                Samedi : Fermé
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte Google Maps -->
            <div class="bg-gray-200 rounded-lg h-64 flex items-center justify-center">
                <div class="text-center text-gray-600">
                    <div class="text-4xl mb-2">🗺️</div>
                    <p>Carte Google Maps</p>
                    <p class="text-sm">(À intégrer avec votre clé API)</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

