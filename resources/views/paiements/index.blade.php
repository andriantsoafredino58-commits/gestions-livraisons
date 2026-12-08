<x-app-layout>
    @section('header', 'Gestion des Paiements')

    <style>
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 24px; margin-top: 20px; }
        .btn-primary { background-color: #10b981; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; transition: 0.3s; }
        .btn-primary:hover { background-color: #059669; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-custom th { text-align: left; padding: 12px; background-color: #f9fafb; color: #374151; font-weight: 600; border-bottom: 2px solid #e5e7eb; }
        .table-custom td { padding: 12px; border-bottom: 1px solid #e5e7eb; color: #4b5563; }
        .badge-paye { background-color: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-attente { background-color: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background-color: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 18px; font-weight: bold; color: #1f2937;">Historique des Transactions</h3>
                <a href="{{ route('paiements.create') }}" class="btn-primary">
                    + Nouveau Paiement
                </a>
            </div>

            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Commande liée</th>
                        <th>Mode</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paiements as $paiement)
                    <tr>
                        <td style="font-weight: bold; color: #111827;">{{ $paiement->reference }}</td>
                        <td>
                            <span style="background-color: #f3f4f6; padding: 4px 8px; border-radius: 6px; font-size: 13px; font-weight: bold; color: #374151;">
                                {{ $paiement->commande->reference ?? 'N/A' }}
                            </span>
                        </td>
                        <td>{{ $paiement->mode }}</td>
                        <td style="font-weight: bold; color: #047857; font-size: 15px;">
                            {{ number_format($paiement->montant, 0, ',', ' ') }} Ar
                        </td>
                        <td>
                            <span class="{{ $paiement->statut === 'PAYE' ? 'badge-paye' : 'badge-attente' }}">
                                {{ $paiement->statut }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px; color: #6b7280;">Aucun paiement enregistré.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div style="margin-top: 20px;">
                {{ $paiements->links() }}
            </div>
        </div>
    </div>
</x-app-layout>