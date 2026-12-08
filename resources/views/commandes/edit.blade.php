<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Modifier la Commande : ') }} {{ $commande->reference }}
        </h2>
    </x-slot>

    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; }
        .form-input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px; margin-bottom: 15px; }
        .btn-primary { background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; }
    </style>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="card">
            
            @if ($errors->any())
                <div style="background-color: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            <form action="{{ route('commandes.update', $commande->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label class="font-bold block text-gray-700">Client</label>
                        <select name="client_id" class="form-input" required>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ $commande->client_id === $client->id ? 'selected' : '' }}>
                                    {{ $client->nom }} {{ $client->prenom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label class="font-bold block text-gray-700">Zone</label>
                        <select name="zone_id" class="form-input" required>
                            @foreach($zones as $zone)
                                <option value="{{ $zone->id }}" {{ $commande->zone_id === $zone->id ? 'selected' : '' }}>
                                    {{ $zone->nom }} ({{ $zone->tarif_base }} Ar)
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <label class="font-bold block text-gray-700">Date</label>
                <input type="date" name="date" value="{{ $commande->date }}" class="form-input" required>

                <label class="font-bold block text-gray-700">Adresse de départ</label>
                <input type="text" name="adresse_depart" value="{{ $commande->adresse_depart }}" class="form-input" required>

                <label class="font-bold block text-gray-700">Adresse de destination</label>
                <input type="text" name="adresse_destination" value="{{ $commande->adresse_destination }}" class="form-input" required>

                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label class="font-bold block text-gray-700">Type de livraison</label>
                        <select name="type_livraison" class="form-input" required>
                            <option value="STANDARD" {{ $commande->type_livraison === 'STANDARD' ? 'selected' : '' }}>STANDARD</option>
                            <option value="EXPRESS" {{ $commande->type_livraison === 'EXPRESS' ? 'selected' : '' }}>EXPRESS</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label class="font-bold block text-gray-700">Priorité</label>
                        <select name="priorite" class="form-input" required>
                            <option value="NORMALE" {{ $commande->priorite === 'NORMALE' ? 'selected' : '' }}>NORMALE</option>
                            <option value="URGENTE" {{ $commande->priorite === 'URGENTE' ? 'selected' : '' }}>URGENTE</option>
                        </select>
                    </div>
                </div>

                <label class="font-bold block text-gray-700">Statut de la commande</label>
                <select name="statut" class="form-input" required>
                    <option value="EN_ATTENTE" {{ $commande->statut === 'EN_ATTENTE' ? 'selected' : '' }}>EN_ATTENTE</option>
                    <option value="CONFIRMEE" {{ $commande->statut === 'CONFIRMEE' ? 'selected' : '' }}>CONFIRMEE</option>
                    <option value="EN_PREPARATION" {{ $commande->statut === 'EN_PREPARATION' ? 'selected' : '' }}>EN_PREPARATION</option>
                    <option value="EN_LIVRAISON" {{ $commande->statut === 'EN_LIVRAISON' ? 'selected' : '' }}>EN_LIVRAISON</option>
                    <option value="LIVREE" {{ $commande->statut === 'LIVREE' ? 'selected' : '' }}>LIVREE</option>
                    <option value="ANNULEE" {{ $commande->statut === 'ANNULEE' ? 'selected' : '' }}>ANNULEE</option>
                </select>

                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 10px;">Mettre à jour la commande</button>
            </form>
        </div>
    </div>
</x-app-layout>