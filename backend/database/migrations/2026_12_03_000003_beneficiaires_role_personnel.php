<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Les bénéficiaires sont du personnel : leur « fonction » devient le rôle
 * du référentiel roles_personnel. Les fonctions libres existantes sont
 * reprises dans ce référentiel puis rattachées.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiaires', function (Blueprint $t) {
            $t->foreignId('role_personnel_id')->nullable()->after('prenom')
                ->constrained('roles_personnel')->restrictOnDelete();
        });

        $fonctions = DB::table('beneficiaires')->whereNotNull('fonction')
            ->where('fonction', '<>', '')->distinct()->pluck('fonction');

        foreach ($fonctions as $fonction) {
            $libelle = trim($fonction);
            $id = DB::table('roles_personnel')->whereRaw('lower(libelle) = ?', [mb_strtolower($libelle)])->value('id')
                ?? DB::table('roles_personnel')->insertGetId([
                    'libelle' => $libelle, 'actif' => true, 'created_at' => now(), 'updated_at' => now(),
                ]);
            DB::table('beneficiaires')->where('fonction', $fonction)->update(['role_personnel_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('beneficiaires', function (Blueprint $t) {
            $t->dropConstrainedForeignId('role_personnel_id');
        });
    }
};
