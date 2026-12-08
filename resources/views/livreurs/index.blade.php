<x-app-layout>
    @section('header', 'Gestion des Livreurs')
    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; }
        .btn-primary { background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-custom th { text-align: left; padding: 12px; background-color: #f9fafb; color: #374151; font-weight: 600; border-bottom: 2px solid #e5e7eb; }
        .table-custom td { padding: 12px; border-bottom: 1px solid #e5e7eb; color: #4b5563; }
        .badge-actif { background-color: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-inactif { background-color: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: bold; color: #1f2937;">Équipe de Livraison</h3>
                <a href="{{ route('livreurs.create') }}" class="btn-primary">+ Ajouter un Livreur</a>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Livreur</th>
                        <th>Contact</th>
                        <th>Véhicule</th>
                        <th>Statut</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($livreurs as $livreur)
                    <tr>
                        <td style="font-weight: bold; color: #111827;">{{ $livreur->nom }} {{ $livreur->prenom }}</td>
    <td>
        <div style="font-size: 14px;">📞 {{ $livreur->telephone }}</div>
        <div style="font-size: 12px; color: #6b7280;">{{ $livreur->email }}</div>
    </td>
    <td>
        <span style="background-color: #f3f4f6; padding: 4px 8px; border-radius: 6px; font-size: 13px; font-weight: bold;">
            {{ $livreur->type_vehicule }} - {{ $livreur->numero_vehicule }}
        </span>
    </td>
    <td>
        <span class="{{ $livreur->statut === 'ACTIF' ? 'badge-actif' : 'badge-inactif' }}">
            {{ $livreur->statut }}
        </span>
    </td>
    
    <!-- LA COLONNE ACTIONS EST ICI -->
    <td style="text-align: right;">
        <div style="display: flex; gap: 8px; justify-content: flex-end;">
            <a href="{{ route('livreurs.edit', $livreur->id) }}" style="background-color: #f59e0b; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: bold;">Modifier</a>
            
            <form action="{{ route('livreurs.destroy', $livreur->id) }}" method="POST" onsubmit="return confirm('Supprimer ?');" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" style="background-color: #ef4444; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; border: none; cursor: pointer; font-weight: bold;">Supprimer</button>
            </form>
        </div>
    </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 20px; color: #6b7280;">Aucun livreur enregistré.</td>
                     </tr>
                     <td>
    <div style="display: flex; gap: 8px;">
        <!-- Bouton Modifier -->
        <a href="{{ route('livreurs.edit', $livreur->id) }}" 
           style="background-color: #f59e0b; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: bold;">
            Modifier
        </a>
        
        <!-- Bouton Supprimer -->
        <form action="{{ route('livreurs.destroy', $livreur->id) }}" method="POST" onsubmit="return confirm('Supprimer ce livreur ?');" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    style="background-color: #ef4444; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; border: none; cursor: pointer; font-weight: bold;">
                Supprimer
            </button>
        </form>
    </div>
</td>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top: 20px;">{{ $livreurs->links() }}</div>
        </div>
    </div>
</x-app-layout>