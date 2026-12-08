<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #1f2937 !important;">
            {{ __('Ajouter un Livreur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('livreurs.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700">Nom</label>
                            <input type="text" name="nom" class="w-full border-gray-300 rounded mt-1" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700">Prénom</label>
                            <input type="text" name="prenom" class="w-full border-gray-300 rounded mt-1" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700">Téléphone</label>
                            <input type="text" name="telephone" class="w-full border-gray-300 rounded mt-1" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700">Email (Pour la connexion)</label>
                            <input type="email" name="email" class="w-full border-gray-300 rounded mt-1" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700">Type de véhicule</label>
                            <select name="type_vehicule" class="w-full border-gray-300 rounded mt-1" required>
                                <option value="MOTO">MOTO</option>
                                <option value="VOITURE">VOITURE</option>
                                <option value="CAMION">CAMION</option>
                                <option value="AUTRE">AUTRE</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700">Numéro du véhicule</label>
                            <input type="text" name="numero_vehicule" class="w-full border-gray-300 rounded mt-1" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Mot de passe</label>
                        <input type="password" name="password" class="w-full border-gray-300 rounded mt-1" required>
                    </div>
  <button type="submit" style="background-color: green; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;">
    Enregistrer le livreur
</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>