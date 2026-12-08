<x-app-layout>
    @section('header', 'Gestion des Tournées')

    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; }
        .btn-primary { background-color: #3b82f6; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; transition: 0.3s; }
        .btn-primary:hover { background-color: #2563eb; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-custom th { text-align: left; padding: 12px; background-color: #f9fafb; color: #374151; font-weight: 600; border-bottom: 2px solid #e5e7eb; }
        .table-custom td { padding: 12px; border-bottom: 1px solid #e5e7eb; color: #4b5563; }
        .badge-planifiee { background-color: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-encours { background-color: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-terminee { background-color: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: bold; color: #1f2937;">Planification des Tournées</h3>
                <a href="{{ route('tournees.create') }}" class="btn-primary">+ Créer une Tournée</a>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Livreur affecté</th>
                        <th>Date & Heure</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tournees as $tournee)
                    <tr>
                        <td style="font-weight: bold; color: #111827;">{{ $tournee->reference }}</td>
                        <td>
                            <div style="font-weight: 500;">{{ $tournee->livreur->nom ?? 'N/A' }} {{ $tournee->livreur->prenom ?? '' }}</div>
                            <div style="font-size: 12px; color: #6b7280;">{{ $tournee->livreur->type_vehicule ?? '' }}</div>
                        </td>
                        <td>{{ $tournee->date }} à {{ $tournee->heure_depart }}</td>
                        <td>
                            @php
                                $badge = 'badge-planifiee';
                                if($tournee->statut === 'EN_COURS') $badge = 'badge-encours';
                                if($tournee->statut === 'TERMINEE') $badge = 'badge-terminee';
                            @endphp
                            <span class="{{ $badge }}">{{ $tournee->statut }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 20px; color: #6b7280;">Aucune tournée planifiée.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top: 20px;">{{ $tournees->links() }}</div>
        </div>
    </div>
</x-app-layout>