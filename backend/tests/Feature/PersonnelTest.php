<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PersonnelTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_referentiels_du_personnel_sont_initialises(): void
    {
        $this->assertSame(
            ['Cadre', 'Ingénieur', 'Technicien'],
            DB::table('classifications_poste')->orderBy('libelle')->pluck('libelle')->all(),
        );
        $this->assertSame(3, DB::table('poles')->count());
        $this->assertDatabaseHas('roles_personnel', ['libelle' => 'Directeur Général']);
    }

    public function test_creation_d_une_fiche_personnel_complete(): void
    {
        $admin = $this->admin();
        $role = DB::table('roles_personnel')->where('libelle', 'Cadre')->value('id');
        $pole = DB::table('poles')->where('libelle', 'Travaux')->value('id');
        $classe = DB::table('classifications_poste')->where('libelle', 'Ingénieur')->value('id');

        $reponse = $this->actingAs($admin)->postJson('/api/personnels', [
            'nom' => 'ELALAOUI', 'prenom' => 'samira', 'cin' => 'ab 12345',
            'date_naissance' => '1990-05-12', 'sexe' => 'F', 'email' => 'S.Elalaoui@Exemple.ma',
            'matricule' => 'p 001', 'fonction' => 'Ingénieure travaux',
            'role_personnel_id' => $role, 'pole_id' => $pole, 'classification_poste_id' => $classe,
        ])->assertCreated();

        $reponse->assertJsonPath('nom_complet', 'Samira Elalaoui')
            ->assertJsonPath('pole.libelle', 'Travaux')
            ->assertJsonPath('classification_poste.libelle', 'Ingénieur');
        $this->assertDatabaseHas('personnels', ['matricule' => 'P001', 'cin' => 'AB12345', 'email' => 's.elalaoui@exemple.ma']);

        // matricule unique
        $this->actingAs($admin)->postJson('/api/personnels', ['nom' => 'X', 'prenom' => 'Y', 'matricule' => 'P001'])
            ->assertStatus(422)->assertJsonValidationErrors('matricule');

        // un pôle utilisé ne peut pas être supprimé
        $this->actingAs($admin)->deleteJson("/api/poles/$pole")->assertStatus(409);

        // filtre par classification
        $this->actingAs($admin)->getJson("/api/personnels?classification_poste_id=$classe")
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_les_referentiels_sont_parametrables(): void
    {
        $this->actingAs($this->admin())->postJson('/api/poles', ['libelle' => 'Ressources humaines'])
            ->assertCreated();
        $this->assertDatabaseHas('poles', ['libelle' => 'Ressources humaines']);
    }
}
