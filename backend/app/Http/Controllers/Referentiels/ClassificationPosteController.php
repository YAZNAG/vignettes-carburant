<?php

namespace App\Http\Controllers\Referentiels;

use App\Models\ClassificationPoste;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ClassificationPosteController extends ReferentielController
{
    public const DOMAINE = 'classification_poste';

    protected string $modele = ClassificationPoste::class;

    protected array $colonnesRecherche = ['libelle'];

    protected array $tris = ['id', 'libelle'];

    protected string $triDefaut = 'libelle';

    protected function libelleEntite(): string
    {
        return 'Classification de poste';
    }

    protected function regles(?Model $existant): array
    {
        return [
            'libelle' => [
                'required', 'string', 'max:100',
                Rule::unique('classifications_poste', 'libelle')->ignore($existant?->id),
            ],
        ];
    }

    protected function colonnesExport(): array
    {
        return [
            'Classification de poste' => 'libelle',
            'Personnel' => fn (Model $m) => $m->personnels()->count(),
            'Actif' => 'actif',
        ];
    }
}
