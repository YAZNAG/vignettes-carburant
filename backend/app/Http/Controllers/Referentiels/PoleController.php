<?php

namespace App\Http\Controllers\Referentiels;

use App\Models\Pole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PoleController extends ReferentielController
{
    public const DOMAINE = 'pole';

    protected string $modele = Pole::class;

    protected array $colonnesRecherche = ['libelle'];

    protected array $tris = ['id', 'libelle'];

    protected string $triDefaut = 'libelle';

    protected function libelleEntite(): string
    {
        return 'Pôle';
    }

    protected function regles(?Model $existant): array
    {
        return [
            'libelle' => [
                'required', 'string', 'max:100',
                Rule::unique('poles', 'libelle')->ignore($existant?->id),
            ],
        ];
    }

    protected function colonnesExport(): array
    {
        return [
            'Pôle' => 'libelle',
            'Personnel' => fn (Model $m) => $m->personnels()->count(),
            'Actif' => 'actif',
        ];
    }
}
