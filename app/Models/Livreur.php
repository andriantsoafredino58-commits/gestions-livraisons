<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livreur extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nom', 'prenom', 'telephone', 'email', 
        'type_vehicule', 'numero_vehicule', 'statut', 'date_inscription',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function tournees() { return $this->hasMany(Tournee::class); }
}