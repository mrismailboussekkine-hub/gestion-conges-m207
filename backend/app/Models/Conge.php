<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Conge extends Model
{
    protected $table = 'conge';

    protected $primaryKey = 'id_demande';

    protected $fillable = [
        'nbj_dem',
        'date_debut',
        'date_fin',
        'motif',
        'piece_justificative',
        'statut',
        'cin_employe',
        'id_type',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'cin_employe', 'cin');
    }

    public function typeConge(): BelongsTo
    {
        return $this->belongsTo(TypeConge::class, 'id_type', 'id_type');
    }

    // Format envoyé à React (voir documentation/Contrat_API.md)
    public function toApi(): array
    {
        return [
            'id_demande' => $this->id_demande,
            'id_type' => $this->id_type,
            'libelle_type' => $this->typeConge->libelle_type,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'nbj_dem' => $this->nbj_dem,
            'motif' => $this->motif,
            'piece_justificative' => $this->piece_justificative,
            'statut' => $this->statut,
            'employe' => $this->employe->only(['cin', 'nom', 'prenom']),
        ];
    }
}
