<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Un apprenant peut avoir plusieurs responsables légaux.
     *
     * L'index simple est créé avant de retirer l'index unique : MariaDB exige
     * qu'un index couvre toujours la clé étrangère `id_appr`.
     */
    public function up(): void
    {
        Schema::table('responsables_legaux', function (Blueprint $table) {
            $table->index('id_appr');
        });

        Schema::table('responsables_legaux', function (Blueprint $table) {
            $table->dropUnique(['id_appr']);
        });
    }

    /**
     * Échoue si un apprenant a déjà plusieurs responsables : aucune fiche n'est supprimée d'office.
     */
    public function down(): void
    {
        Schema::table('responsables_legaux', function (Blueprint $table) {
            $table->unique('id_appr');
        });

        Schema::table('responsables_legaux', function (Blueprint $table) {
            $table->dropIndex(['id_appr']);
        });
    }
};
