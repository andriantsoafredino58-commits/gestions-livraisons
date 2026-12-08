<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Modifier le Livreur') }}
        </h2>
    </x-slot>

    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; max-width: 600px; }
        .form-input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px; margin-bottom: 15px; }
        .btn-primary { background-color: #10b981; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="card">
            <form action="{{ route('livreurs.update', $livreur->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <label class="block text-gray-700 font-bold">Nom</label>
                <input type="text" name="nom" value="{{ $livreur->nom }}" class="form-input" required>

                <label class="block text-gray-700 font-bold">Prénom</label>
                <input type="text" name="prenom" value="{{ $livreur->prenom }}" class="form-input" required>

                <label class="block text-gray-700 font-bold">Téléphone</label>
                <input type="text" name="telephone" value="{{ $livreur->telephone }}" class="form-input" required>

                <label class="block text-gray-700 font-bold">Type de véhicule</label>
                <select name="type_vehicule" class="form-input" required>
                    <option value="MOTO" {{ $livreur->type_vehicule === 'MOTO' ? 'selected' : '' }}>MOTO</option>
                    <option value="VOITURE" {{ $livreur->type_vehicule === 'VOITURE' ? 'selected' : '' }}>VOITURE</option>
                    <option value="CAMION" {{ $livreur->type_vehicule === 'CAMION' ? 'selected' : '' }}>CAMION</option>
                    <option value="AUTRE" {{ $livreur->type_vehicule === 'AUTRE' ? 'selected' : '' }}>AUTRE</option>
                </select>

                <label class="block text-gray-700 font-bold">Numéro du véhicule</label>
                <input type="text" name="numero_vehicule" value="{{ $livreur->numero_vehicule }}" class="form-input" required>

                <label class="block text-gray-700 font-bold">Statut</label>
                <select name="statut" class="form-input" required>
                    <option value="ACTIF" {{ $livreur->statut === 'ACTIF' ? 'selected' : '' }}>ACTIF</option>
                    <option value="INACTIF" {{ $livreur->statut === 'INACTIF' ? 'selected' : '' }}>INACTIF</option>
                    <option value="INDISPONIBLE" {{ $livreur->statut === 'INDISPONIBLE' ? 'selected' : '' }}>INDISPONIBLE</option>
                </select>

                <button type="submit" class="btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>
</x-app-layout>