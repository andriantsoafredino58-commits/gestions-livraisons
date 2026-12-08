<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colis extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'commande_id', 'description', 'poids', 'statut',
    ];

    public function commande() { return $this->belongsTo(Commande::class); }
    public function historiques() { return $this->hasMany(HistoriqueColis::class); }
    public function preuve() { return $this->hasOne(PreuveLivraison::class); }
    public function tournees() { return $this->belongsToMany(Tournee::class, 'tournee_colis')->withTimestamps(); }
}