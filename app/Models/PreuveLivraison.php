<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreuveLivraison extends Model
{
    use HasFactory;

    protected $table = 'preuve_livraisons'; // Nom de table au pluriel pour Laravel

    protected $fillable = [
        'colis_id', 'date_livraison', 'recepteur_nom', 'commentaire', 
        'signature', 'photo', 'gps_lat', 'gps_lng',
    ];

    public function colis() { return $this->belongsTo(Colis::class); }
}