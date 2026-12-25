<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueConge extends Model
{
    protected $table = 'historique_conge';

    protected $primaryKey = 'id_historique';

    protected $fillable = [
        'cin_employe',
        'type_conge',
        'nbj_conge',
        'date_deb_conge',
        'decision',
        'commentaire',
        'date_decision',
        'cin_validateur',
        'id_demande',
    ];

    public function validateur(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'cin_validateur', 'cin');
    }
}
