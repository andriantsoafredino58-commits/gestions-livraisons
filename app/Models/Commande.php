<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
    'reference', 'client_id', 'zone_id', 'date', 'adresse_depart', 
    'adresse_destination', 'destinataire_nom', 'destinataire_telephone', 
    'type_livraison', 'priorite', 'montant', 'statut',
];

    public function client() { return $this->belongsTo(Client::class); }
    public function zone() { return $this->belongsTo(Zone::class); }
    public function colis() { return $this->hasMany(Colis::class); }
    public function paiements() { return $this->hasMany(Paiement::class); }
    public function historiques() { return $this->hasMany(HistoriqueCommande::class); }
}