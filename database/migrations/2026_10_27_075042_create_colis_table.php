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
        Schema::create('colis', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('commande_id')->constrained()->onDelete('cascade');
            $table->text('description')->nullable();
            $table->decimal('poids', 6, 2);
            $table->enum('statut', ['CREE', 'PRIS_EN_CHARGE', 'EN_TRANSIT', 'ARRIVE_AGENCE', 'EN_LIVRAISON', 'LIVRE', 'ECHEC_LIVRAISON', 'ANNULE'])->default('CREE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colis');
    }
};
