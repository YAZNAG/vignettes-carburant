<?php

namespace App\Http\Controllers\Referentiels;

use App\Models\RolePersonnel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class RolePersonnelController extends ReferentielController
{
    public const DOMAINE = 'role_personnel';

    protected string $modele = RolePersonnel::class;

    protected array $colonnesRecherche = ['libelle'];

    protected array $tris = ['id', 'libelle'];

    protected string $triDefaut = 'libelle';

    protected function libelleEntite(): string
    {
        return 'Rôle du personnel';
    }

    protected function regles(?Model $existant): array
    {
        return [
            'libelle' => [
                'required', 'string', 'max:100',
                Rule::unique('roles_personnel', 'libelle')->ignore($existant?->id),
            ],
        ];
    }

    protected function colonnesExport(): array
    {
        return [
            'Rôle du personnel' => 'libelle',
            'Personnel' => fn (Model $m) => $m->personnels()->count(),
            'Actif' => 'actif',
        ];
    }
}
