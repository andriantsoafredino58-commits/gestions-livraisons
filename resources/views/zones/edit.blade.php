<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Modifier la Zone') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px;">
            <form action="{{ route('zones.update', $zone->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Nom de la zone</label>
                    <input type="text" name="nom" value="{{ $zone->nom }}" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px;" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Description</label>
                    <textarea name="description" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px;">{{ $zone->description }}</textarea>
                </div>
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Tarif de base (Ar)</label>
                    <input type="number" name="tarif_base" value="{{ $zone->tarif_base }}" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px;" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label class="font-bold block text-gray-700">Statut</label>
                    <select name="statut" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 5px;" required>
                        <option value="ACTIF" {{ $zone->statut === 'ACTIF' ? 'selected' : '' }}>ACTIF</option>
                        <option value="INACTIF" {{ $zone->statut === 'INACTIF' ? 'selected' : '' }}>INACTIF</option>
                    </select>
                </div>
                <button type="submit" style="background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; width: 100%;">
                    Mettre à jour
                </button>
            </form>
        </div>
    </div>
</x-app-layout>