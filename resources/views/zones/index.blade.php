<x-app-layout>
    @section('header', 'Gestion des Zones')

    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; }
        .btn-primary { background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; transition: 0.3s; }
        .btn-primary:hover { background-color: #2563eb; }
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
                <h3 style="font-size: 18px; font-weight: bold; color: #1f2937;">Zones de Livraison</h3>
                <a href="{{ route('zones.create') }}" class="btn-primary">+ Ajouter une Zone</a>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nom de la zone</th>
                        <th>Description</th>
                        <th>Tarif de base</th>
                        <th>Statut</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($zones as $zone)
                    <tr>
                        <td style="font-weight: bold; color: #111827;">{{ $zone->nom }}</td>
                        <td>{{ $zone->description ?? 'Aucune description' }}</td>
                        <td style="font-weight: bold; color: #047857;">{{ number_format($zone->tarif_base, 0, ',', ' ') }} Ar</td>
                        <td>
                            <span class="{{ $zone->statut === 'ACTIF' ? 'badge-actif' : 'badge-inactif' }}">
                                {{ $zone->statut }}
                            </span>
                        </td>
                        <td style="text-align: right;">
    <div style="display: flex; gap: 8px; justify-content: flex-end;">
        <a href="{{ route('zones.edit', $zone->id) }}" style="background-color: #f59e0b; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; font-weight: bold;">Modifier</a>
        <form action="{{ route('zones.destroy', $zone->id) }}" method="POST" onsubmit="return confirm('Supprimer cette zone ?');" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" style="background-color: #ef4444; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; border: none; cursor: pointer; font-weight: bold;">Supprimer</button>
        </form>
    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 20px; color: #6b7280;">Aucune zone enregistrée.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top: 20px;">{{ $zones->links() }}</div>
        </div>
    </div>
</x-app-layout>