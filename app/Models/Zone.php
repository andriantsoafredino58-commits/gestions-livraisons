<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'tarif_base', 'statut'];

    public function tarifs() { return $this->hasMany(Tarif::class); }
    public function commandes() { return $this->hasMany(Commande::class); }
}
