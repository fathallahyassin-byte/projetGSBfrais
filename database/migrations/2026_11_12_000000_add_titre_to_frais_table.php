<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute le titre d'une fiche de frais (saisi dans formFrais, affiché dans listFrais).
     */
    public function up(): void
    {
        Schema::table('frais', function (Blueprint $table) {
            $table->string('titre', 50)->nullable()->after('id_etat');
        });
    }

    public function down(): void
    {
        Schema::table('frais', function (Blueprint $table) {
            $table->dropColumn('titre');
        });
    }
};
