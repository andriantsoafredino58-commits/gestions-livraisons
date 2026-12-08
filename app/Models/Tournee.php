<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tournee extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'livreur_id', 'date', 'heure_depart', 'heure_fin', 'statut',
    ];

    public function livreur() { return $this->belongsTo(Livreur::class); }
    public function colis() { return $this->belongsToMany(Colis::class, 'tournee_colis')->withTimestamps(); }
}