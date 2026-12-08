<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Tableau de Bord') }}
        </h2>
    </x-slot>

    <style>
        .stat-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 4px solid; }
        .stat-title { font-size: 14px; color: #6b7280; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; }
        .stat-value { font-size: 32px; font-weight: 900; color: #111827; margin-top: 8px; }
        .grid-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .welcome-card { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white !important; border-radius: 12px; padding: 30px; box-shadow: 0 10px 15px rgba(59, 130, 246, 0.3); }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="grid-stats">
            <div class="stat-card" style="border-left-color: #3b82f6;">
                <div class="stat-title">Clients</div>
                <div class="stat-value">{{ $totalClients }}</div>
            </div>
            <div class="stat-card" style="border-left-color: #10b981;">
                <div class="stat-title">Livreurs</div>
                <div class="stat-value">{{ $totalLivreurs }}</div>
            </div>
            <div class="stat-card" style="border-left-color: #8b5cf6;">
                <div class="stat-title">Commandes</div>
                <div class="stat-value">{{ $totalCommandes }}</div>
            </div>
            <div class="stat-card" style="border-left-color: #f59e0b;">
                <div class="stat-title">Chiffre d'Affaires</div>
                <div class="stat-value">{{ number_format($montantTotal, 0, ',', ' ') }} <span style="font-size: 16px;">Ar</span></div>
            </div>
        </div>

        <div class="welcome-card">
            <h3 style="font-size: 24px; font-weight: bold; margin-bottom: 10px;">Bienvenue, {{ Auth::user()->name }} ! 👋</h3>
            <p style="font-size: 16px; opacity: 0.9; margin-bottom: 20px;">
                Vous êtes connecté en tant que <strong>{{ strtoupper(Auth::user()->role) }}</strong>. Utilisez le menu ci-dessus pour gérer l'ensemble du système de livraison.
            </p>
            <a href="{{ route('commandes.index') }}" style="background: white; color: #2563eb !important; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; display: inline-block;">
                Voir les commandes
            </a>
        </div>
        
    </div>
</x-app-layout>