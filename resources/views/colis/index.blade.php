<x-app-layout>
    @section('header', 'Gestion des Colis')

    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; }
        .btn-primary { background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; transition: 0.3s; }
        .btn-primary:hover { background-color: #2563eb; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-custom th { text-align: left; padding: 12px; background-color: #f9fafb; color: #374151; font-weight: 600; border-bottom: 2px solid #e5e7eb; }
        .table-custom td { padding: 12px; border-bottom: 1px solid #e5e7eb; color: #4b5563; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .badge-cree { background-color: #f3f4f6; color: #374151; }
        .badge-transit { background-color: #dbeafe; color: #1e40af; }
        .badge-livre { background-color: #d1fae5; color: #065f46; }
        .badge-echec { background-color: #fee2e2; color: #991b1b; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: bold; color: #1f2937;">Tous les Colis</h3>
                <a href="{{ route('colis.create') }}" class="btn-primary">+ Ajouter un Colis</a>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Commande liée</th>
                        <th>Description</th>
                        <th>Poids</th>
                        <th>Statut</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($colis as $c)
                    <tr>
                        <td style="font-weight: bold; color: #111827;">{{ $c->reference }}</td>
                        <td>
                            <span style="background-color: #f3f4f6; padding: 4px 8px; border-radius: 6px; font-size: 13px; font-weight: bold; color: #374151;">
                                {{ $c->commande->reference ?? 'N/A' }}
                            </span>
                        </td>
                          <td>
        <span style="color: #4b5563;">{{ $c->description ?? 'Aucune description' }}</span>
    </td>
                        <td>{{ $c->poids }} kg</td>
                        <td>
                            @php
                                $badge = 'badge-cree';
                                if(in_array($c->statut, ['EN_TRANSIT', 'EN_LIVRAISON'])) $badge = 'badge-transit';
                                if($c->statut === 'LIVRE') $badge = 'badge-livre';
                                if($c->statut === 'ECHEC_LIVRAISON') $badge = 'badge-echec';
                            @endphp
                            <span class="badge {{ $badge }}">{{ $c->statut }}</span>
                        </td>
                        <td style="text-align: right;">
    <div style="display: flex; gap: 8px; justify-content: flex-end;">
        <a href="{{ route('colis.edit', $c->id) }}" style="background-color: #f59e0b; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: bold;">Modifier</a>
        <form action="{{ route('colis.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Supprimer ce colis ?');" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" style="background-color: #ef4444; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; border: none; cursor: pointer; font-weight: bold;">Supprimer</button>
        </form>
    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 20px; color: #6b7280;">Aucun colis enregistré.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top: 20px;">{{ $colis->links() }}</div>
        </div>
    </div>
</x-app-layout>