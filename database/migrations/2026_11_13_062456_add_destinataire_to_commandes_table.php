<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->string('destinataire_nom')->nullable()->after('adresse_destination');
            $table->string('destinataire_telephone')->nullable()->after('destinataire_nom');
        });
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropColumn(['destinataire_nom', 'destinataire_telephone']);
        });
    }
};