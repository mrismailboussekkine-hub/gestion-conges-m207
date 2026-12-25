<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeConge extends Model
{
    protected $table = 'type_conge';

    protected $primaryKey = 'id_type';

    protected $fillable = ['libelle_type', 'description', 'prix_type'];

    protected $casts = ['prix_type' => 'float'];
}
