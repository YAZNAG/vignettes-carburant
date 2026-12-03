<?php

namespace App\Models;

use App\Models\Concerns\Referentiel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** État annuel d'un véhicule du parc (visite technique, assurance, taxe). */
class VehiculeSituation extends Model
{
    use Referentiel;

    public const ETATS = ['OK', 'Non', 'En cours'];

    protected $fillable = [
        'exercice_id', 'vehicule_id', 'date_visite_technique', 'visite_observation',
        'assurance', 'taxe', 'observation', 'actif',
    ];

    protected function casts(): array
    {
        return ['actif' => 'boolean', 'date_visite_technique' => 'date:Y-m-d'];
    }

    public function exercice(): BelongsTo
    {
        return $this->belongsTo(Exercice::class);
    }

    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class);
    }
}
