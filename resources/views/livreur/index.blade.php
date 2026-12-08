<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Ma Tournée du Jour') }}
        </h2>
    </x-slot>

    <style>
        .tournee-header { background: linear-gradient(135deg, #1f2937 0%, #111827 100%); color: white; border-radius: 12px 12px 0 0; padding: 20px; }
        .colis-card { background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .badge-cree { background: #f3f4f6; color: #374151; }
        .badge-transit { background: #dbeafe; color: #1e40af; }
        .badge-livre { background: #d1fae5; color: #065f46; }
        .form-input { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; margin-bottom: 10px; font-size: 14px; }
    </style>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background-color: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('error') }}
            </div>
        @endif

        @forelse($tournees as $tournee)
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px; overflow: hidden;">
                
                <!-- En-tête de la tournée -->
                <div class="tournee-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 style="font-size: 20px; font-weight: bold; margin: 0;">Tournée : {{ $tournee->reference }}</h3>
                            <p style="margin: 5px 0 0 0; color: #d1d5db; font-size: 14px;">📅 {{ $tournee->date }} à {{ $tournee->heure_depart }}</p>
                        </div>
                        <span class="badge" style="background: #10b981; color: white;">{{ $tournee->statut }}</span>
                    </div>
                </div>

                <!-- Liste des colis -->
                <div style="padding: 20px;">
                    @foreach($tournee->colis as $colis)
                        <div class="colis-card">
                            <div style="width: 50%;">
                                <p style="font-weight: bold; font-size: 18px; color: #111827; margin: 0;">📦 {{ $colis->reference }}</p>
<p style="font-size: 13px; color: #6b7280; margin: 5px 0;">
    Commande : {{ $colis->commande->reference }} | Poids : {{ $colis->poids }} kg
</p>
<p style="font-size: 13px; color: #111827; font-weight: bold; margin: 5px 0 0 0;">
    📝 {{ $colis->description ?? 'Aucune description' }}
</p>                                <p style="margin: 10px 0 0 0;">Statut actuel : 
                                    <span class="badge {{ $colis->statut === 'LIVRE' ? 'badge-livre' : ($colis->statut === 'CREE' ? 'badge-cree' : 'badge-transit') }}">
                                        {{ $colis->statut }}
                                    </span>
                                </p>
                            </div>
                            
                            <div style="width: 45%;">
                                @if($colis->statut !== 'LIVRE')
                                    <!-- Changement de statut -->
                                    <form action="{{ route('livreur.statut', $colis->id) }}" method="POST" style="margin-bottom: 15px;">
                                        @csrf
                                        <select name="statut" class="form-input" onchange="this.form.submit()">
                                            <option value="">Mettre à jour le statut...</option>
                                            <option value="EN_TRANSIT">En Transit</option>
                                            <option value="EN_LIVRAISON">En Livraison</option>
                                            <option value="ECHEC_LIVRAISON">Échec de Livraison</option>
                                        </select>
                                    </form>

                                    <!-- Formulaire de livraison -->
                                    <div style="background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb;">
                                        <p style="font-weight: bold; font-size: 13px; margin: 0 0 5px 0; color: #374151;">Confirmer la livraison :</p>
                                        <form action="{{ route('livreur.livrer', $colis->id) }}" method="POST">
                                            @csrf
                                            <input type="text" name="recepteur_nom" placeholder="Nom du récepteur" class="form-input" required>
                                            <textarea name="commentaire" placeholder="Commentaire (optionnel)" class="form-input" style="height: 50px;"></textarea>
                                            <button type="submit" style="background: #3b82f6; color: white !important; padding: 8px; border-radius: 6px; width: 100%; font-weight: bold; border: none; cursor: pointer;">
                                                Valider la livraison
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div style="text-align: center; background: #ecfdf5; padding: 15px; border-radius: 8px; border: 1px solid #10b981;">
                                        <span style="color: #047857; font-weight: bold; font-size: 16px;">✓ Livré avec succès</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <!-- Affichage s'il n'y a pas de tournée -->
            <div style="background: white; padding: 60px 20px; border-radius: 12px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <div style="font-size: 50px; margin-bottom: 20px;">🛵</div>
                <h3 style="font-size: 24px; font-weight: bold; color: #111827; margin-bottom: 10px;">Aucune tournée active</h3>
                <p style="color: #6b7280; font-size: 16px;">Vous n'avez pas de colis à livrer pour le moment. Reposez-vous !</p>
            </div>
        @endforelse
    </div>
</x-app-layout>