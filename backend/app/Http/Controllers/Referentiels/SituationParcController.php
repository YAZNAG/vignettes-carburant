<?php

namespace App\Http\Controllers\Referentiels;

use App\Models\VehiculeSituation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SituationParcController extends ReferentielController
{
    public const DOMAINE = 'situation_parc';

    protected string $modele = VehiculeSituation::class;

    protected array $colonnesRecherche = [];

    protected array $filtres = ['actif', 'exercice_id', 'vehicule_id', 'assurance', 'taxe'];

    protected array $tris = ['id', 'vehicule_id', 'date_visite_technique'];

    protected string $triDefaut = 'vehicule_id';

    protected int $parPageMax = 300;

    protected array $relations = [
        'exercice:id,annee,libelle',
        'vehicule:id,immatriculation,marque_id,modele,type_carburant,puissance_fiscale,annee_acquisition,date_mise_en_service,cout_acquisition,service_id,site_id',
        'vehicule.marque:id,libelle', 'vehicule.service:id,libelle', 'vehicule.site:id,libelle',
    ];

    protected function libelleEntite(): string
    {
        return 'Situation du véhicule';
    }

    /** Filtres sur la fiche du véhicule + recherche par immatriculation. */
    protected function requeteFiltree(Request $request): Builder
    {
        $query = parent::requeteFiltree($request);
        foreach (['service_id', 'marque_id', 'site_id', 'type_carburant'] as $champ) {
            if ($request->filled($champ)) {
                $query->whereHas('vehicule', fn (Builder $v) => $v->where($champ, $request->query($champ)));
            }
        }
        if ($request->query('visite') === 'faite') {
            $query->whereNotNull('date_visite_technique');
        } elseif ($request->query('visite') === 'a_faire') {
            $query->whereNull('date_visite_technique');
        }
        $recherche = trim((string) $request->query('recherche', ''));
        if ($recherche !== '') {
            $motif = '%'.mb_strtolower(str_replace(' ', '', $recherche)).'%';
            $query->where(fn (Builder $q) => $q
                ->whereHas('vehicule', fn (Builder $v) => $v->whereRaw('lower(immatriculation::text) LIKE ?', [$motif])
                    ->orWhereRaw('lower(modele) LIKE ?', [$motif]))
                ->orWhereRaw("lower(coalesce(observation, '')) LIKE ?", [$motif]));
        }

        return $query;
    }

    protected function regles(?Model $existant): array
    {
        return [
            'exercice_id' => ['required', 'integer', Rule::exists('exercices', 'id')],
            'vehicule_id' => [
                'required', 'integer', Rule::exists('vehicules', 'id'),
                Rule::unique('vehicule_situations', 'vehicule_id')
                    ->where('exercice_id', request('exercice_id'))->ignore($existant?->id),
            ],
            'date_visite_technique' => ['nullable', 'date'],
            'visite_observation' => ['nullable', 'string', 'max:100'],
            'assurance' => ['required', Rule::in(VehiculeSituation::ETATS)],
            'taxe' => ['required', Rule::in(VehiculeSituation::ETATS)],
            'observation' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function colonnesExport(): array
    {
        return [
            'Exercice' => 'exercice.annee',
            'Marque' => fn ($s) => trim(($s->vehicule?->marque?->libelle ?? '').' '.($s->vehicule?->modele ?? '')),
            'Type' => 'vehicule.type_carburant',
            'Matricule' => 'vehicule.immatriculation',
            'Puissance fiscale' => 'vehicule.puissance_fiscale',
            "Année d'acquisition" => 'vehicule.annee_acquisition',
            'Date de mise en circulation' => fn ($s) => $s->vehicule?->date_mise_en_service?->format('d/m/Y') ?? $s->vehicule?->date_mise_en_service,
            "Coût d'acquisition (DH)" => 'vehicule.cout_acquisition',
            'Affectation' => 'vehicule.service.libelle',
            'Dernière visite technique' => fn ($s) => $s->date_visite_technique?->format('d/m/Y') ?? $s->visite_observation,
            'Assurance' => 'assurance',
            'Taxe' => 'taxe',
            'Observation' => 'observation',
        ];
    }
}
