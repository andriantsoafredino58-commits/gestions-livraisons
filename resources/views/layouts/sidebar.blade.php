<!-- Sidebar -->
<aside style="width: 260px; background-color: #1f2937; color: #e5e7eb; height: 100vh; position: fixed; top: 0; left: 0; overflow-y: auto; display: flex; flex-direction: column;">
    
    <!-- Logo / Nom de l'entreprise -->
    <div style="padding: 20px; text-align: center; border-bottom: 1px solid #374151;">
        <h2 style="font-size: 20px; font-weight: bold; color: white; margin: 0;">🚚 Gestion Livraison</h2>
    </div>

    <!-- Liens de navigation -->
    <nav style="flex: 1; padding: 20px 0;">
        
        <a href="{{ route('dashboard') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('dashboard') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('dashboard') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('dashboard') ? '#374151' : 'transparent' }};">
            📊 &nbsp; Tableau de bord
        </a>

        @if(in_array(Auth::user()->role, ['admin', 'agent']))
            <div style="padding: 10px 20px; font-size: 12px; text-transform: uppercase; color: #9ca3af; margin-top: 10px;">Gestion</div>

            <a href="{{ route('clients.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('clients.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('clients.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('clients.*') ? '#374151' : 'transparent' }};">
                👥 &nbsp; Clients
            </a>

            <a href="{{ route('livreurs.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('livreurs.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('livreurs.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('livreurs.*') ? '#374151' : 'transparent' }};">
                🛵 &nbsp; Livreurs
            </a>

            <a href="{{ route('zones.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('zones.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('zones.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('zones.*') ? '#374151' : 'transparent' }};">
                🗺️ &nbsp; Zones
            </a>

            <a href="{{ route('commandes.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('commandes.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('commandes.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('commandes.*') ? '#374151' : 'transparent' }};">
                🛒 &nbsp; Commandes
            </a>

            <a href="{{ route('colis.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('colis.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('colis.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('colis.*') ? '#374151' : 'transparent' }};">
                📦 &nbsp; Colis
            </a>

            <a href="{{ route('tournees.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('tournees.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('tournees.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('tournees.*') ? '#374151' : 'transparent' }};">
                🚚 &nbsp; Tournées
            </a>

            <a href="{{ route('paiements.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('paiements.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('paiements.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('paiements.*') ? '#374151' : 'transparent' }};">
                💳 &nbsp; Paiements
            </a>
        @endif

        @if(Auth::user()->role === 'livreur')
            <a href="{{ route('livreur.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('livreur.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('livreur.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('livreur.*') ? '#374151' : 'transparent' }};">
                🛵 &nbsp; Mes Tournées
            </a>
        @endif

        @if(Auth::user()->role === 'client')
            <a href="{{ route('client.commandes') }}" style="display: flex; align-items: center; padding: 12px 20px; color: {{ request()->routeIs('client.*') ? '#3b82f6' : '#e5e7eb' }}; text-decoration: none; font-weight: {{ request()->routeIs('client.*') ? 'bold' : 'normal' }}; background-color: {{ request()->routeIs('client.*') ? '#374151' : 'transparent' }};">
                🛒 &nbsp; Mes Commandes
            </a>
        @endif

    </nav>
</aside>