<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une Zone') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('zones.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Nom de la zone (ex: Zone A)</label>
                        <input type="text" name="nom" class="w-full border-gray-300 rounded mt-1" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Description (optionnel)</label>
                        <textarea name="description" class="w-full border-gray-300 rounded mt-1"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Tarif de base (Ar)</label>
                        <input type="number" name="tarif_base" class="w-full border-gray-300 rounded mt-1" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Statut</label>
                        <select name="statut" class="w-full border-gray-300 rounded mt-1" required>
                            <option value="ACTIF">ACTIF</option>
                            <option value="INACTIF">INACTIF</option>
                        </select>
                    </div>

                    <button type="submit" style="background-color: green; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;">
    Enregistrer
</button>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>