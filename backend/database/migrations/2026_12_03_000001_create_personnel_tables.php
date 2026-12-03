<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Module « Personnel » : fiche personnelle + professionnelle,
 * avec trois référentiels paramétrables (rôle, pôle, classification).
 */
return new class extends Migration
{
    private const REFERENTIELS = [
        'roles_personnel' => ['Directeur', 'Directeur Général', 'Chef de département', 'Cadre', 'Technicien', 'Assistant(e)', 'Administrateur'],
        'poles' => ['Direction des Affaires et Finances', 'Travaux', 'Études et Programmation'],
        'classifications_poste' => ['Ingénieur', 'Cadre', 'Technicien'],
    ];

    private const DOMAINES = [
        'personnel' => 'Personnel',
        'role_personnel' => 'Rôles du personnel',
        'pole' => 'Pôles',
        'classification_poste' => 'Classifications de poste',
    ];

    public function up(): void
    {
        foreach (self::REFERENTIELS as $table => $valeurs) {
            Schema::create($table, function (Blueprint $t) {
                $t->id();
                $t->string('libelle', 100)->unique();
                $t->boolean('actif')->default(true);
                $t->timestamps();
                $t->foreignId('created_by')->nullable()->constrained('users');
                $t->foreignId('updated_by')->nullable()->constrained('users');
            });
            DB::table($table)->insert(array_map(fn ($v) => [
                'libelle' => $v, 'actif' => true, 'created_at' => now(), 'updated_at' => now(),
            ], $valeurs));
        }

        Schema::create('personnels', function (Blueprint $t) {
            $t->id();
            // Informations personnelles
            $t->string('nom', 50);
            $t->string('prenom', 50);
            $t->string('cin', 20)->nullable()->unique();
            $t->date('date_naissance')->nullable();
            $t->string('sexe', 1)->nullable();
            $t->string('situation_familiale', 20)->nullable();
            $t->string('telephone', 20)->nullable();
            $t->string('email', 120)->nullable();
            $t->string('adresse', 255)->nullable();
            // Informations professionnelles
            $t->string('matricule', 20)->unique();
            $t->string('fonction', 80)->nullable();
            $t->foreignId('role_personnel_id')->nullable()->constrained('roles_personnel')->restrictOnDelete();
            $t->foreignId('pole_id')->nullable()->constrained('poles')->restrictOnDelete();
            $t->foreignId('classification_poste_id')->nullable()->constrained('classifications_poste')->restrictOnDelete();
            $t->foreignId('service_id')->nullable()->constrained('services')->restrictOnDelete();
            $t->foreignId('site_id')->nullable()->constrained('sites')->restrictOnDelete();
            $t->date('date_recrutement')->nullable();
            $t->boolean('actif')->default(true);
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users');
            $t->foreignId('updated_by')->nullable()->constrained('users');
        });

        // Permissions (aussi dans RolePermissionSeeder) : l'administrateur reçoit tout,
        // le gestionnaire crée/modifie, valideur et consultation consultent.
        $now = now();
        $matrice = ['administrateur' => ['consulter', 'creer', 'modifier', 'desactiver'],
            'gestionnaire' => ['consulter', 'creer', 'modifier'],
            'valideur' => ['consulter'], 'consultation' => ['consulter']];
        $libelles = ['consulter' => 'Consulter', 'creer' => 'Créer', 'modifier' => 'Modifier', 'desactiver' => 'Désactiver'];

        foreach (self::DOMAINES as $domaine => $libelle) {
            foreach ($libelles as $action => $verbe) {
                DB::table('permissions')->updateOrInsert(
                    ['code' => "$domaine.$action"],
                    ['libelle' => "$verbe : $libelle", 'domaine' => $domaine, 'created_at' => $now, 'updated_at' => $now],
                );
            }
            foreach ($matrice as $codeRole => $actions) {
                $roleId = DB::table('roles')->where('code', $codeRole)->value('id');
                if (! $roleId) {
                    continue;
                }
                foreach ($actions as $action) {
                    $permId = DB::table('permissions')->where('code', "$domaine.$action")->value('id');
                    DB::table('permission_role')->insertOrIgnore(['role_id' => $roleId, 'permission_id' => $permId]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('personnels');
        foreach (array_keys(self::REFERENTIELS) as $table) {
            Schema::dropIfExists($table);
        }
        DB::table('permissions')->whereIn('domaine', array_keys(self::DOMAINES))->delete();
    }
};
