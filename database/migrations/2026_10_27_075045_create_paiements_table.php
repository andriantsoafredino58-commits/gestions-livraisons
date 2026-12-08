<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained()->onDelete('cascade');
            $table->decimal('montant', 12, 2);
            $table->enum('mode', ['ESPECES', 'MOBILE_MONEY', 'CARTE', 'PAIEMENT_LIVRAISON']);
            $table->dateTime('date');
            $table->enum('statut', ['EN_ATTENTE', 'PAYE', 'PARTIEL', 'ANNULE'])->default('EN_ATTENTE');
            $table->string('reference')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
