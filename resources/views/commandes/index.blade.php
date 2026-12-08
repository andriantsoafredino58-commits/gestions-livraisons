<x-app-layout>
    @section('header', 'Gestion des Commandes')

    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; }
        .btn-primary { background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; transition: 0.3s; }
        .btn-primary:hover { background-color: #2563eb; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-custom th { text-align: left; padding: 12px; background-color: #f9fafb; color: #374151; font-weight: 600; border-bottom: 2px solid #e5e7eb; }
        .table-custom td { padding: 12px; border-bottom: 1px solid #e5e7eb; color: #4b5563; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .badge-attente { background-color: #fef3c7; color: #92400e; }
        .badge-livree { background-color: #d1fae5; color: #065f46; }
        .badge-annulee { background-color: #fee2e2; color: #991b1b; }
        .badge-encours { background-color: #dbeafe; color: #1e40af; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif
        <!-- Barre de recherche et filtres -->
<form action="{{ route('commandes.index') }}" method="GET" style="display: flex; gap: 10px; margin-bottom: 20px; background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb;">
    
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par référence ou nom du client..." 
           style="flex: 1; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px;">
    
    <select name="statut" style="padding: 10px; border: 1px solid #d1d5db; border-radius: 6px;">
        <option value="">Tous les statuts</option>
        <option value="EN_ATTENTE" {{ request('statut') === 'EN_ATTENTE' ? 'selected' : '' }}>EN ATTENTE</option>
        <option value="CONFIRMEE" {{ request('statut') === 'CONFIRMEE' ? 'selected' : '' }}>CONFIRMEE</option>
        <option value="EN_LIVRAISON" {{ request('statut') === 'EN_LIVRAISON' ? 'selected' : '' }}>EN LIVRAISON</option>
        <option value="LIVREE" {{ request('statut') === 'LIVREE' ? 'selected' : '' }}>LIVREE</option>
        <option value="ANNULEE" {{ request('statut') === 'ANNULEE' ? 'selected' : '' }}>ANNULEE</option>
    </select>

    <button type="submit" style="background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
        🔍 Rechercher
    </button>

    @if(request('search') || request('statut'))
        <a href="{{ route('commandes.index') }}" style="background-color: #6b7280; color: white !important; padding: 10px 20px; border-radius: 6px; font-weight: bold; text-decoration: none; display: inline-block;">
            Réinitialiser
        </a>
    @endif
</form>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: bold; color: #1f2937;">Toutes les Commandes</h3>
                <a href="{{ route('commandes.create') }}" class="btn-primary">
                    + Nouvelle Commande
                </a>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Client</th>
                        <th>Zone</th>
                        <th>Type</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($commandes as $commande)
                    <tr>
                        <td style="font-weight: bold; color: #111827;">{{ $commande->reference }}</td>
                        <td>{{ $commande->client->nom ?? 'N/A' }} {{ $commande->client->prenom ?? '' }}</td>
                        <td>{{ $commande->zone->nom ?? 'N/A' }}</td>
                        <td>
                            <span style="font-size: 12px; font-weight: bold; color: #6b7280;">{{ $commande->type_livraison }}</span>
                        </td>
                        <td style="font-weight: bold; color: #047857;">
                            {{ number_format($commande->montant, 0, ',', ' ') }} Ar
                        </td>
                        <td>
                            @php
                                $badgeClass = 'badge-attente';
                                if(in_array($commande->statut, ['LIVREE'])) $badgeClass = 'badge-livree';
                                if(in_array($commande->statut, ['ANNULEE'])) $badgeClass = 'badge-annulee';
                                if(in_array($commande->statut, ['EN_LIVRAISON', 'EN_PREPARATION'])) $badgeClass = 'badge-encours';
                            @endphp
                            <span class="badge {{ $badgeClass }}">
                                {{ $commande->statut }}
                            </span>
                        </td>
                        <td style="text-align: right;">
    <div style="display: flex; gap: 8px; justify-content: flex-end;">
        <!-- Bouton Modifier -->
        <a href="{{ route('commandes.edit', $commande->id) }}" 
           style="background-color: #f59e0b; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: bold;">
            Modifier
        </a>
        
        <!-- Bouton Supprimer -->
        <form action="{{ route('commandes.destroy', $commande->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ? (Les colis associés seront aussi supprimés)');" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    style="background-color: #ef4444; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; border: none; cursor: pointer; font-weight: bold;">
                Supprimer
            </button>
        </form>
    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px; color: #6b7280;">Aucune commande trouvée.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div style="margin-top: 20px;">
                {{ $commandes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>