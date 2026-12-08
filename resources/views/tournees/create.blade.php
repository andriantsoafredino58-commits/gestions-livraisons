<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #1f2937 !important;">
            {{ __('Créer une Tournée') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                        <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('tournees.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Livreur (Seuls les ACTIFS apparaissent)</label>
                        <select name="livreur_id" class="w-full border-gray-300 rounded mt-1" required>
                            <option value="">Sélectionner un livreur</option>
                            @foreach($livreurs as $livreur)
                                <option value="{{ $livreur->id }}">{{ $livreur->nom }} - {{ $livreur->type_vehicule }} ({{ $livreur->numero_vehicule }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700">Date de la tournée</label>
                            <input type="date" name="date" class="w-full border-gray-300 rounded mt-1" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div>
                            <label class="block text-gray-700">Heure de départ</label>
                            <input type="time" name="heure_depart" class="w-full border-gray-300 rounded mt-1" required>
                        </div>
                    </div>

                    <!-- Sélection des colis -->
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Sélectionner les colis à affecter :</label>
                        <div class="border p-4 rounded max-h-64 overflow-y-auto bg-gray-50">
                            @forelse($colis as $c)
                                <label class="block mb-2">
                                    <input type="checkbox" name="colis[]" value="{{ $c->id }}" class="mr-2">
                                    {{ $c->reference }} - Poids: {{ $c->poids }}kg (Commande: {{ $c->commande->reference ?? '' }})
                                </label>
                            @empty
                                <p class="text-gray-500">Aucun colis disponible pour le moment.</p>
                            @endforelse
                        </div>
                    </div>

                    <button type="submit" style="background-color: green; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;">
                    Crée la tournée et affecter
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>