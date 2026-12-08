<?php

namespace App\Policies;

use App\Models\Commande;
use App\Models\User;

class CommandePolicy
{
    // Un admin peut tout voir
    public function view(User $user, Commande $commande)
    {
        if ($user->role === 'admin' || $user->role === 'agent') {
            return true;
        }
        
        // Un client ne peut voir que SES commandes
        if ($user->role === 'client') {
            return $user->client && $user->client->id === $commande->client_id;
        }

        return false;
    }
}