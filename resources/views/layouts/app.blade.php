<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Gestion Livraison') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="background-color: #f3f4f6; margin: 0; padding: 0; font-family: sans-serif;">
        
        <!-- Inclusion de la Sidebar -->
        @include('layouts.sidebar')

        <!-- Contenu Principal (décalé de 260px à cause de la sidebar) -->
        <div style="margin-left: 260px; min-height: 100vh; display: flex; flex-direction: column;">
            
            <!-- Barre du haut (Topbar) -->
            <header style="background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h1 style="font-size: 20px; font-weight: bold; color: #1f2937; margin: 0;">
                    @yield('header', 'Tableau de bord')
                </h1>

                <!-- Menu Profil / Déconnexion -->
                <div style="display: flex; align-items: center; gap: 15px;">
                    <span style="font-weight: bold; color: #374151;">👤 {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-weight: bold;">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </header>

            <!-- Contenu de la page -->
            <main style="flex: 1;">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>