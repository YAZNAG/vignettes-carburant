<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Situation du parc auto : caractéristiques d'acquisition du véhicule
 * + état annuel (par exercice) : visite technique, assurance, taxe.
 * Reprend le fichier « Situation du parc auto 2026 AREP DOE ».
 */
return new class extends Migration
{
    private const PARC = [
        // immatriculation => [puissance, année, coût, date visite, obs visite, assurance, taxe]
        '5884-A-70' => [9, 2017, 350000, '2026-02-17', null, 'OK', 'OK'],
        'M214131' => [8, 2017, 198000, '2026-02-17', null, 'OK', 'OK'],
        'M214134' => [8, 2017, 198000, '2026-02-17', null, 'OK', 'OK'],
        'M216999' => [6, 2018, 196000, '2026-02-17', null, 'OK', 'OK'],
        'M227873' => [8, 2020, 181500, '2026-02-17', null, 'OK', 'OK'],
        'M227874' => [8, 2020, 181500, '2026-02-21', null, 'OK', 'OK'],
        'M228749' => [6, 2020, 120000, '2026-02-21', null, 'OK', 'OK'],
        'M259220' => [6, 2025, 180000, null, 'Pas encore', 'OK', 'OK'],
        'M259219' => [5, 2025, 265000, null, 'Pas encore', 'OK', 'OK'],
    ];

    public function up(): void
    {
        Schema::table('vehicules', function (Blueprint $t) {
            $t->unsignedSmallInteger('puissance_fiscale')->nullable();
            $t->unsignedSmallInteger('annee_acquisition')->nullable();
            $t->decimal('cout_acquisition', 12, 2)->nullable();
        });

        Schema::create('vehicule_situations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('exercice_id')->constrained('exercices')->restrictOnDelete();
            $t->foreignId('vehicule_id')->constrained('vehicules')->restrictOnDelete();
            $t->date('date_visite_technique')->nullable();
            $t->string('visite_observation', 100)->nullable();
            $t->string('assurance', 20)->default('Non');
            $t->string('taxe', 20)->default('Non');
            $t->text('observation')->nullable();
            $t->boolean('actif')->default(true);
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users');
            $t->foreignId('updated_by')->nullable()->constrained('users');
            $t->unique(['exercice_id', 'vehicule_id']);
        });

        $now = now();
        $matrice = ['administrateur' => ['consulter', 'creer', 'modifier', 'desactiver'],
            'gestionnaire' => ['consulter', 'creer', 'modifier'],
            'valideur' => ['consulter'], 'consultation' => ['consulter']];
        $libelles = ['consulter' => 'Consulter', 'creer' => 'Créer', 'modifier' => 'Modifier', 'desactiver' => 'Désactiver'];
        foreach ($libelles as $action => $verbe) {
            DB::table('permissions')->updateOrInsert(
                ['code' => "situation_parc.$action"],
                ['libelle' => "$verbe : Situation du parc auto", 'domaine' => 'situation_parc', 'created_at' => $now, 'updated_at' => $now],
            );
        }
        foreach ($matrice as $codeRole => $actions) {
            $roleId = DB::table('roles')->where('code', $codeRole)->value('id');
            if (! $roleId) {
                continue;
            }
            foreach ($actions as $action) {
                $permId = DB::table('permissions')->where('code', "situation_parc.$action")->value('id');
                DB::table('permission_role')->insertOrIgnore(['role_id' => $roleId, 'permission_id' => $permId]);
            }
        }

        // Données du fichier (exercice 2026)
        $exercice = DB::table('exercices')->where('annee', 2026)->value('id');
        foreach (self::PARC as $immat => [$cv, $annee, $cout, $visite, $obs, $assurance, $taxe]) {
            $vehicule = DB::table('vehicules')->where('immatriculation', $immat)->value('id');
            if (! $vehicule) {
                continue;
            }
            DB::table('vehicules')->where('id', $vehicule)->update([
                'puissance_fiscale' => $cv, 'annee_acquisition' => $annee, 'cout_acquisition' => $cout,
            ]);
            if ($exercice) {
                DB::table('vehicule_situations')->insertOrIgnore([
                    'exercice_id' => $exercice, 'vehicule_id' => $vehicule,
                    'date_visite_technique' => $visite, 'visite_observation' => $obs,
                    'assurance' => $assurance, 'taxe' => $taxe, 'actif' => true,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicule_situations');
        Schema::table('vehicules', function (Blueprint $t) {
            $t->dropColumn(['puissance_fiscale', 'annee_acquisition', 'cout_acquisition']);
        });
        DB::table('permissions')->where('domaine', 'situation_parc')->delete();
    }
};
