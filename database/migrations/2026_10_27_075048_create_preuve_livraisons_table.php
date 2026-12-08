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
        Schema::create('preuve_livraisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colis_id')->unique()->constrained()->onDelete('cascade');
            $table->dateTime('date_livraison');
            $table->string('recepteur_nom');
            $table->text('commentaire')->nullable();
            $table->string('signature')->nullable();
            $table->string('photo')->nullable();
            $table->decimal('gps_lat', 10, 7)->nullable();
            $table->decimal('gps_lng', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preuve_livraisons');
    }
};
