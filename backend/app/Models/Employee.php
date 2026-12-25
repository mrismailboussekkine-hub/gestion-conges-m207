<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'employe';

    // La clé est le CIN : un texte, pas un nombre
    protected $primaryKey = 'cin';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'cin',
        'nom',
        'prenom',
        'responsable',
        'login',
        'password',
        'adresse',
        'date_naiss',
        'date_deb',
        'nom_entite',
        'role',
        'id_service',
        'id_type_emp',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'id_service', 'id_service');
    }

    public function typeEmploye(): BelongsTo
    {
        return $this->belongsTo(TypeEmploye::class, 'id_type_emp', 'id_type_emp');
    }

    public function soldes(): HasMany
    {
        return $this->hasMany(SoldeConge::class, 'cin_employe', 'cin');
    }

    public function toApiProfile(): array
    {
        return $this->only([
            'cin',
            'nom',
            'prenom',
            'login',
            'role',
            'responsable',
            'nom_entite',
            'id_service',
            'id_type_emp',
        ]);
    }
}
