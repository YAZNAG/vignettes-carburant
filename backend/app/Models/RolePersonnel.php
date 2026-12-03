<?php

namespace App\Models;

use App\Models\Concerns\Referentiel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RolePersonnel extends Model
{
    use Referentiel;

    protected $table = 'roles_personnel';

    protected $fillable = ['libelle', 'actif'];

    protected function casts(): array
    {
        return ['actif' => 'boolean'];
    }

    public function personnels(): HasMany
    {
        return $this->hasMany(Personnel::class);
    }

    public function relationsUsage(): array
    {
        return ['personnels'];
    }
}
