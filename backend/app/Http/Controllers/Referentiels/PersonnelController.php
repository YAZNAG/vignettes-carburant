<?php

namespace App\Http\Controllers\Referentiels;

use App\Models\Personnel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PersonnelController extends ReferentielController
{
    public const DOMAINE = 'personnel';

    protected string $modele = Personnel::class;

    protected array $colonnesRecherche = ['matricule', 'nom', 'prenom', 'cin', 'fonction'];

    protected array $filtres = ['actif', 'role_personnel_id', 'pole_id', 'classification_poste_id'];

    protected array $tris = ['id', 'matricule', 'nom', 'date_recrutement', 'created_at'];

    protected string $triDefaut = 'nom';

    protected array $relations = [
        'rolePersonnel:id,libelle', 'pole:id,libelle', 'classificationPoste:id,libelle',
        'service:id,libelle', 'site:id,libelle',
    ];

    protected function libelleEntite(): string
    {
        return 'Membre du personnel';
    }

    protected function regles(?Model $existant): array
    {
        $actif = fn (string $table) => Rule::exists($table, 'id')->where('actif', true);

        return [
            'nom' => ['required', 'string', 'max:50'],
            'prenom' => ['required', 'string', 'max:50'],
            'cin' => ['nullable', 'string', 'max:20', Rule::unique('personnels', 'cin')->ignore($existant?->id)],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'sexe' => ['nullable', Rule::in(['M', 'F'])],
            'situation_familiale' => ['nullable', Rule::in(['Célibataire', 'Marié(e)', 'Divorcé(e)', 'Veuf(ve)'])],
            'telephone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:120'],
            'adresse' => ['nullable', 'string', 'max:255'],

            'matricule' => ['required', 'string', 'max:20', Rule::unique('personnels', 'matricule')->ignore($existant?->id)],
            'fonction' => ['nullable', 'string', 'max:80'],
            'role_personnel_id' => ['nullable', 'integer', $actif('roles_personnel')],
            'pole_id' => ['nullable', 'integer', $actif('poles')],
            'classification_poste_id' => ['nullable', 'integer', $actif('classifications_poste')],
            'service_id' => ['nullable', 'integer', $actif('services')],
            'site_id' => ['nullable', 'integer', $actif('sites')],
            'date_recrutement' => ['nullable', 'date'],
        ];
    }

    protected function normaliser(array $donnees): array
    {
        $donnees = parent::normaliser($donnees);

        foreach (['matricule', 'cin'] as $champ) {
            if (isset($donnees[$champ])) {
                $donnees[$champ] = mb_strtoupper(preg_replace('/\s+/u', '', $donnees[$champ]));
            }
        }
        foreach (['nom', 'prenom'] as $champ) {
            if (isset($donnees[$champ])) {
                $donnees[$champ] = mb_convert_case(mb_strtolower($donnees[$champ]), MB_CASE_TITLE, 'UTF-8');
            }
        }
        if (isset($donnees['email'])) {
            $donnees['email'] = mb_strtolower($donnees['email']);
        }

        return $donnees;
    }

    protected function colonnesExport(): array
    {
        return [
            'Matricule' => 'matricule',
            'Nom' => 'nom',
            'Prénom' => 'prenom',
            'CIN' => 'cin',
            'Date de naissance' => fn (Model $p) => $p->date_naissance?->format('d/m/Y'),
            'Sexe' => 'sexe',
            'Situation familiale' => 'situation_familiale',
            'Téléphone' => 'telephone',
            'E-mail' => 'email',
            'Adresse' => 'adresse',
            'Fonction' => 'fonction',
            'Rôle' => 'rolePersonnel.libelle',
            'Pôle' => 'pole.libelle',
            'Classification' => 'classificationPoste.libelle',
            'Service' => 'service.libelle',
            'Site' => 'site.libelle',
            'Date de recrutement' => fn (Model $p) => $p->date_recrutement?->format('d/m/Y'),
            'Actif' => 'actif',
        ];
    }
}
