<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueCommande extends Model
{
    use HasFactory;

    protected $fillable = ['commande_id', 'user_id', 'ancien_statut', 'nouveau_statut'];

    public function commande() { return $this->belongsTo(Commande::class); }
    public function user() { return $this->belongsTo(User::class); }
}