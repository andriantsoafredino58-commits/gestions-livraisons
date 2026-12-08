<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #1f2937 !important;">
            {{ __('Modifier le Client') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('clients.update', $client->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Nom</label>
                        <input type="text" name="nom" value="{{ $client->nom }}" class="w-full border-gray-300 rounded mt-1 p-2 border" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Prénom</label>
                        <input type="text" name="prenom" value="{{ $client->prenom }}" class="w-full border-gray-300 rounded mt-1 p-2 border" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Téléphone</label>
                        <input type="text" name="telephone" value="{{ $client->telephone }}" class="w-full border-gray-300 rounded mt-1 p-2 border" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Adresse</label>
                        <textarea name="adresse" class="w-full border-gray-300 rounded mt-1 p-2 border" required>{{ $client->adresse }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Statut</label>
                        <select name="statut" class="w-full border-gray-300 rounded mt-1 p-2 border" required>
                            <option value="ACTIF" {{ $client->statut === 'ACTIF' ? 'selected' : '' }}>ACTIF</option>
                            <option value="INACTIF" {{ $client->statut === 'INACTIF' ? 'selected' : '' }}>INACTIF</option>
                        </select>
                    </div>

                    <button type="submit" style="background-color: #10b981; color: white !important; padding: 10px 20px; border-radius: 4px; font-weight: bold; border: none; cursor: pointer;">
                        Mettre à jour
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>