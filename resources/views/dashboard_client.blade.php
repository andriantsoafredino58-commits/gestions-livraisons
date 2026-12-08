<x-app-layout>
    @section('header', 'Mon Espace Client')

    <style>
        .welcome-card { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white !important; border-radius: 12px; padding: 30px; box-shadow: 0 10px 15px rgba(16, 185, 129, 0.3); margin-bottom: 30px; }
        .info-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .action-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; transition: transform 0.2s; }
        .action-card:hover { transform: translateY(-5px); }
        .btn-action { display: inline-block; padding: 12px 24px; border-radius: 8px; font-weight: bold; text-decoration: none; margin-top: 15px; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Bandeau de bienvenue -->
        <div class="welcome-card">
            <h3 style="font-size: 28px; font-weight: bold; margin-bottom: 10px;">Bonjour, {{ Auth::user()->name }} ! 👋</h3>
            <p style="font-size: 16px; opacity: 0.9;">
                Bienvenue sur votre espace de suivi. Vous avez actuellement <strong style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px;">{{ $mesCommandes ?? 0 }}</strong> commande(s) en cours.
            </p>
        </div>

        <!-- Mes informations personnelles -->
        <div class="info-card">
            <h4 style="font-size: 18px; font-weight: bold; color: #111827; margin-bottom: 15px;">📋 Mes informations personnelles</h4>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <p style="color: #6b7280; font-size: 14px; margin: 0;">Téléphone</p>
                    <p style="font-weight: bold; color: #111827;">{{ Auth::user()->client->telephone ?? 'Non renseigné' }}</p>
                </div>
                <div>
                    <p style="color: #6b7280; font-size: 14px; margin: 0;">Email</p>
                    <p style="font-weight: bold; color: #111827;">{{ Auth::user()->email }}</p>
                </div>
                <div style="grid-column: span 2;">
                    <p style="color: #6b7280; font-size: 14px; margin: 0;">Adresse de livraison</p>
                    <p style="font-weight: bold; color: #111827;">{{ Auth::user()->client->adresse ?? 'Non renseignée' }}</p>
                </div>
            </div>
        </div>

        <!-- Cartes d'action -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            
            <div class="action-card">
                <div style="font-size: 40px; margin-bottom: 10px;">📦</div>
                <h4 style="font-size: 18px; font-weight: bold; color: #111827;">Mes Commandes</h4>
                <p style="color: #6b7280; font-size: 14px; margin-top: 5px;">Consultez l'historique et le suivi de vos colis.</p>
                <a href="{{ route('client.commandes') }}" class="btn-action" style="background-color: #3b82f6; color: white !important;">
                    Voir mes commandes
                </a>
            </div>

            <div class="action-card">
                <div style="font-size: 40px; margin-bottom: 10px;">🛒</div>
                <h4 style="font-size: 18px; font-weight: bold; color: #111827;">Passer une commande</h4>
                <p style="color: #6b7280; font-size: 14px; margin-top: 5px;">Envoyez un colis rapidement en quelques clics.</p>
                <a href="{{ route('client.commande.create') }}" class="btn-action" style="background-color: #10b981; color: white !important;">
                    Commander maintenant
                </a>
            </div>

        </div>

    </div>
</x-app-layout>