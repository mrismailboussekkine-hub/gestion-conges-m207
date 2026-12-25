<?php

namespace App\Models;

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
        'login',
        'password',
        'role',
        'adresse',
        'date_naiss',
        'date_deb',
        'nom_entite',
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

    public function toApiProfile(): array
    {
        return $this->only([
            'cin',
            'nom',
            'prenom',
            'login',
            'role',
            'nom_entite',
            'id_service',
            'id_type_emp',
        ]);
    }
}
