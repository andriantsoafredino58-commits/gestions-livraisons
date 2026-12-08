<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Mes Commandes et Suivi des Colis') }}
        </h2>
    </x-slot>

    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-bottom: 20px; }
        .btn-primary { background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .badge-transit { background-color: #dbeafe; color: #1e40af; }
        .badge-livre { background-color: #d1fae5; color: #065f46; }
        .badge-attente { background-color: #fef3c7; color: #92400e; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <div style="margin-bottom: 20px;">
            <a href="{{ route('client.commande.create') }}" class="btn-primary">+ Passer une nouvelle commande</a>
        </div>

        @if($commandes->isEmpty())
            <div class="card" style="text-align: center; color: #6b7280;">
                Vous n'avez pas encore passé de commande.
            </div>
        @else
            @foreach($commandes as $commande)
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; padding-bottom: 15px; margin-bottom: 15px;">
                        <div>
                            <h3 style="font-size: 20px; font-weight: bold; color: #111827; margin: 0;">Commande : {{ $commande->reference }}</h3>
                            <p style="color: #6b7280; margin: 5px 0 0 0;">Passée le {{ $commande->date }} - Montant : <strong style="color: #047857;">{{ number_format($commande->montant, 0, ',', ' ') }} Ar</strong></p>
                        </div>
                        <div>
                            @php
                                $badgeCmd = 'badge-attente';
                                if(in_array($commande->statut, ['LIVREE'])) $badgeCmd = 'badge-livre';
                            @endphp
                            <span class="badge {{ $badgeCmd }}">{{ $commande->statut }}</span>
                        </div>
                    </div>

                    <h4 style="font-weight: bold; margin-bottom: 10px;">📦 Suivi de vos colis :</h4>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
                        @forelse($commande->colis as $colis)
                            <div style="border: 1px solid #e5e7eb; padding: 10px; border-radius: 8px; background: #f9fafb; width: 48%;">
                                <p style="font-weight: bold; margin: 0;">{{ $colis->reference }}</p>
                                <p style="font-size: 13px; color: #6b7280; margin: 5px 0;">Poids: {{ $colis->poids }}kg</p>
                                <span class="badge {{ in_array($colis->statut, ['LIVRE']) ? 'badge-livre' : 'badge-transit' }}">{{ $colis->statut }}</span>
                            </div>
                        @empty
                            <p style="color: #6b7280;">Aucun colis associé à cette commande.</p>
                        @endforelse
                    </div>

                    <!-- Espace Paiement -->
                    <div style="background: #eff6ff; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong>Paiement :</strong> 
                            @php
                                $totalPaye = $commande->paiements ? $commande->paiements->whereIn('statut', ['PAYE'])->sum('montant') : 0;
                            @endphp
                            {{ number_format($totalPaye, 0, ',', ' ') }} Ar payé sur {{ number_format($commande->montant, 0, ',', ' ') }} Ar
                        </div>
                        @if($totalPaye < $commande->montant)
                            <a href="{{ route('paiements.create') }}?commande_id={{ $commande->id }}" style="background: #10b981; color: white !important; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px;">
                                Payer cette commande
                            </a>
                        @else
                            <span style="color: #047857; font-weight: bold;">Totalement payé ✓</span>
                        @endif
                    </div>

                </div>
            @endforeach
        @endif
    </div>
</x-app-layout>