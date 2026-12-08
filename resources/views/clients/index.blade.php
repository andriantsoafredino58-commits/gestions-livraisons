<x-app-layout>
    @section('header', 'Gestion des Clients')



    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; }
        .btn-primary { background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; transition: 0.3s; }
        .btn-primary:hover { background-color: #2563eb; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-custom th { text-align: left; padding: 12px; background-color: #f9fafb; color: #374151; font-weight: 600; border-bottom: 2px solid #e5e7eb; }
        .table-custom td { padding: 12px; border-bottom: 1px solid #e5e7eb; color: #4b5563; }
        .badge-actif { background-color: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-inactif { background-color: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .btn-edit { background-color: #f59e0b; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; text-decoration: none; }
        .btn-delete { background-color: #ef4444; color: white !important; padding: 6px 12px; border-radius: 6px; font-size: 13px; border: none; cursor: pointer; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: bold; color: #1f2937;">Liste des Clients</h3>
                <a href="{{ route('clients.create') }}" class="btn-primary">
                    + Nouveau Client
                </a>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nom complet</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Statut</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td style="font-weight: 500; color: #111827;">{{ $client->nom }} {{ $client->prenom }}</td>
                        <td>{{ $client->telephone }}</td>
                        <td>{{ $client->email }}</td>
                        <td>
                            <span class="{{ $client->statut === 'ACTIF' ? 'badge-actif' : 'badge-inactif' }}">
                                {{ $client->statut }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('clients.edit', $client->id) }}" class="btn-edit">Modifier</a>
                                <form action="{{ route('clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Supprimer ce client ?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px; color: #6b7280;">Aucun client trouvé.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div style="margin-top: 20px;">
                {{ $clients->links() }}
            </div>
        </div>
    </div>
</x-app-layout>