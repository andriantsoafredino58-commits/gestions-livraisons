<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Modifier le Colis') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px;">
            
            @if(session('error'))
                <div style="background-color: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/colis/{{ $colis->id }}" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Commande liée</label>
                    <select name="commande_id" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px;" required>
                        @foreach($commandes as $commande)
                            <option value="{{ $commande->id }}" {{ $colis->commande_id === $commande->id ? 'selected' : '' }}>
                                {{ $commande->reference }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Description</label>
                    <input type="text" name="description" value="{{ $colis->description }}" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Poids (kg)</label>
                    <input type="number" step="0.1" name="poids" value="{{ $colis->poids }}" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px;" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Statut</label>
                    <select name="statut" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px;" required>
                        <option value="CREE" {{ $colis->statut === 'CREE' ? 'selected' : '' }}>CREE</option>
                        <option value="EN_TRANSIT" {{ $colis->statut === 'EN_TRANSIT' ? 'selected' : '' }}>EN_TRANSIT</option>
                        <option value="EN_LIVRAISON" {{ $colis->statut === 'EN_LIVRAISON' ? 'selected' : '' }}>EN_LIVRAISON</option>
                        <option value="LIVRE" {{ $colis->statut === 'LIVRE' ? 'selected' : '' }}>LIVRE</option>
                        <option value="ECHEC_LIVRAISON" {{ $colis->statut === 'ECHEC_LIVRAISON' ? 'selected' : '' }}>ECHEC_LIVRAISON</option>
                    </select>
                </div>
                <button type="submit" style="background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; width: 100%;">
                    Mettre à jour
                </button>
            </form>
        </div>
    </div>
</x-app-layout>