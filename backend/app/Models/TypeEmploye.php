<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeEmploye extends Model
{
    protected $table = 'type_employe';

    protected $primaryKey = 'id_type_emp';

    protected $fillable = ['type_emp', 'nb_par_mois'];

    protected $casts = ['nb_par_mois' => 'float'];
}
