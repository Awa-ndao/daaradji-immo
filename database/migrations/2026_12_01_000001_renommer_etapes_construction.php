<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Noms des étapes de construction : « fondement » devient « fondation »
 * et « elevation » prend son accent (« élévation »).
 * Les chantiers déjà enregistrés sont mis à jour.
 * Pendant le changement, la colonne passe en utf8mb4_bin : sinon MySQL considère
 * « elevation » et « élévation » comme la même valeur (comparaison sans accents).
 */
return new class extends Migration {
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        // 1. On autorise temporairement les anciens et les nouveaux noms
        DB::statement("ALTER TABLE etapes_construction MODIFY nom ENUM('fondement','elevation','finition','fondation','élévation') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL");
        // 2. On met à jour les étapes existantes
        DB::table('etapes_construction')->where('nom', 'fondement')->update(['nom' => 'fondation']);
        DB::table('etapes_construction')->where('nom', 'elevation')->update(['nom' => 'élévation']);
        // 3. On ne garde que les nouveaux noms
        DB::statement("ALTER TABLE etapes_construction MODIFY nom ENUM('fondation','élévation','finition') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        DB::statement("ALTER TABLE etapes_construction MODIFY nom ENUM('fondement','elevation','finition','fondation','élévation') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL");
        DB::table('etapes_construction')->where('nom', 'fondation')->update(['nom' => 'fondement']);
        DB::table('etapes_construction')->where('nom', 'élévation')->update(['nom' => 'elevation']);
        DB::statement("ALTER TABLE etapes_construction MODIFY nom ENUM('fondement','elevation','finition') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL");
    }
};
