<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nouvelle Commande') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('commandes.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700">Client</label>
                            <select name="client_id" class="w-full border-gray-300 rounded mt-1" required>
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Zone</label>
                            <select name="zone_id" class="w-full border-gray-300 rounded mt-1" required>
                                <option value="">Sélectionner une zone</option>
                                @foreach($zones as $zone)
                                    <option value="{{ $zone->id }}">{{ $zone->nom }} (Base: {{ $zone->tarif_base }} Ar)</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Date</label>
                        <input type="date" name="date" class="w-full border-gray-300 rounded mt-1" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Adresse de départ</label>
                        <input type="text" name="adresse_depart" class="w-full border-gray-300 rounded mt-1" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Adresse de destination</label>
                        <input type="text" name="adresse_destination" class="w-full border-gray-300 rounded mt-1" required>
                    </div>
                    <!-- 👇 NOUVEAUX CHAMPS DESTINATAIRE -->
<div style="display: flex; gap: 20px; margin-bottom: 15px;">
    <div style="flex: 1;">
        <label class="font-bold block text-gray-700">Nom du destinataire</label>
        <input type="text" name="destinataire_nom" class="form-input" placeholder="Ex: Jean Dupont" required>
    </div>
    <div style="flex: 1;">
        <label class="font-bold block text-gray-700">Téléphone du destinataire</label>
        <input type="text" name="destinataire_telephone" class="form-input" placeholder="Ex: 034..." required>
    </div>
</div>


                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700">Type de livraison</label>
                            <select name="type_livraison" class="w-full border-gray-300 rounded mt-1" required>
                                <option value="STANDARD">STANDARD</option>
                                <option value="EXPRESS">EXPRESS (+50%)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Priorité</label>
                            <select name="priorite" class="w-full border-gray-300 rounded mt-1" required>
                                <option value="NORMALE">NORMALE</option>
                                <option value="URGENTE">URGENTE (+20%)</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" style="background-color: green; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;">
    Enregistrer la commande
</button>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>