<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    use HasFactory;

    protected $fillable = ['zone_id', 'poids_min', 'poids_max', 'prix'];

    public function zone() { return $this->belongsTo(Zone::class); }
}
