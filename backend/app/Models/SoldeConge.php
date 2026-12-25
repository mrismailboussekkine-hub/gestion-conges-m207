<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoldeConge extends Model
{
    protected $table = 'solde_conge';

    protected $primaryKey = 'id_solde';

    protected $fillable = ['nbj', 'DateDernier_Mise_Jour', 'annee', 'cin_employe', 'id_type'];

    public function typeConge(): BelongsTo
    {
        return $this->belongsTo(TypeConge::class, 'id_type', 'id_type');
    }
}
