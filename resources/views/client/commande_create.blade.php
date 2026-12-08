<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Passer une nouvelle commande') }}
        </h2>
    </x-slot>

    <style>
        .form-input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px; }
        .colis-box { background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
    </style>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px;">
            
            @if ($errors->any())
                <div style="background-color: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            <form action="{{ route('client.commande.store') }}" method="POST">
                @csrf
                
                <!-- Infos Commande -->
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Zone de livraison</label>
                    <select name="zone_id" class="form-input" required>
                        <option value="">Sélectionner une zone</option>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}">{{ $zone->nom }} (Base: {{ number_format($zone->tarif_base, 0, ',', ' ') }} Ar)</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Adresse de destination</label>
                    <input type="text" name="adresse_destination" class="form-input" required>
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


                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label class="font-bold block text-gray-700">Type de livraison</label>
                        <select name="type_livraison" class="form-input" required>
                            <option value="STANDARD">STANDARD</option>
                            <option value="EXPRESS">EXPRESS (+50%)</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label class="font-bold block text-gray-700">Priorité</label>
                        <select name="priorite" class="form-input" required>
                            <option value="NORMALE">NORMALE</option>
                            <option value="URGENTE">URGENTE (+20%)</option>
                        </select>
                    </div>
                </div>

                <!-- Section Colis -->
                <hr style="margin: 20px 0;">
                <h3 style="font-weight: bold; font-size: 18px; margin-bottom: 15px;">📦 Détails des colis à envoyer</h3>
                
                <div id="colis-container">
                    <!-- Colis 1 (par défaut) -->
                    <div class="colis-box">
                        <div style="display: flex; gap: 15px;">
                            <div style="flex: 1;">
                                <label class="text-sm font-bold text-gray-700">Description du colis</label>
                                <input type="text" name="colis[0][description]" class="form-input" placeholder="Ex: Vêtements, Électronique..." required>
                            </div>
                            <div style="width: 150px;">
                                <label class="text-sm font-bold text-gray-700">Poids (kg)</label>
                                <input type="number" step="0.1" name="colis[0][poids]" class="form-input" required>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" style="background-color: #3b82f6; color: white !important; padding: 12px 24px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; width: 100%; margin-top: 10px;">
                    Valider la commande et créer les colis
                </button>
            </form>
        </div>
    </div>
</x-app-layout>