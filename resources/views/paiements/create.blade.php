<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #1f2937 !important;">
            {{ __('Enregistrer un Paiement') }}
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

                <form action="{{ route('paiements.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
    <label class="block text-gray-700">Commande à payer</label>
    <select name="commande_id" class="w-full border-gray-300 rounded mt-1 p-2 border" required>
        <option value="">Sélectionner une commande</option>
        @foreach($commandes as $commande)
            <option value="{{ $commande->id }}" {{ request('commande_id') == $commande->id ? 'selected' : '' }}>
                {{ $commande->reference }} (Total: {{ number_format($commande->montant, 0, ',', ' ') }} Ar)
            </option>
        @endforeach
    </select>
</div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Montant (Ar)</label>
                        <input type="number" name="montant" class="w-full border-gray-300 rounded mt-1 p-2 border" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Mode de paiement</label>
                        <select name="mode" class="w-full border-gray-300 rounded mt-1 p-2 border" required>
                            <option value="ESPECES">ESPÈCES</option>
                            <option value="MOBILE_MONEY">MOBILE MONEY</option>
                            <option value="CARTE">CARTE BANCAIRE</option>
                            <option value="PAIEMENT_LIVRAISON">PAIEMENT À LA LIVRAISON</option>
                        </select>
                    </div>

                    <button type="submit" style="background-color: #10b981; color: white !important; padding: 10px 20px; border-radius: 4px; font-weight: bold; border: none; cursor: pointer;">
                        Enregistrer le paiement
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>