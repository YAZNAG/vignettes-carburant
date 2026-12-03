<?php

namespace App\Models;

use App\Models\Concerns\Referentiel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Personnel extends Model
{
    use Referentiel;

    protected $table = 'personnels';

    protected $fillable = [
        // informations personnelles
        'nom', 'prenom', 'cin', 'date_naissance', 'sexe', 'situation_familiale',
        'telephone', 'email', 'adresse',
        // informations professionnelles
        'matricule', 'fonction', 'role_personnel_id', 'pole_id', 'classification_poste_id',
        'service_id', 'site_id', 'date_recrutement', 'actif',
    ];

    protected $appends = ['nom_complet'];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
            'date_naissance' => 'date:Y-m-d',
            'date_recrutement' => 'date:Y-m-d',
        ];
    }

    protected function nomComplet(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->prenom} {$this->nom}"));
    }

    public function rolePersonnel(): BelongsTo
    {
        return $this->belongsTo(RolePersonnel::class);
    }

    public function pole(): BelongsTo
    {
        return $this->belongsTo(Pole::class);
    }

    public function classificationPoste(): BelongsTo
    {
        return $this->belongsTo(ClassificationPoste::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
