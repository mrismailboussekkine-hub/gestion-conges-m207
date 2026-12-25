<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

    public function historique(): HasOne
    {
        return $this->hasOne(HistoriqueConge::class, 'id_demande', 'id_demande');
    }

    // Compte tous les jours, samedi et dimanche compris
    public static function nombreDeJours(string $debut, string $fin): int
    {
        return (int) Carbon::parse($debut)->diffInDays($fin) + 1;
    }

    // Du 31/12/2026 au 05/01/2027 : [2026 => 1, 2027 => 5]
    public function joursParAnnee(): array
    {
        $premiere = (int) substr($this->date_debut, 0, 4);
        $derniere = (int) substr($this->date_fin, 0, 4);

        $jours = [];
        for ($annee = $premiere; $annee <= $derniere; $annee++) {
            $debut = $annee === $premiere ? $this->date_debut : "$annee-01-01";
            $fin = $annee === $derniere ? $this->date_fin : "$annee-12-31";
            $jours[$annee] = self::nombreDeJours($debut, $fin);
        }

        return $jours;
    }

    // Jours de la demande compris entre deux dates
    public function joursEntre(string $du, string $au): int
    {
        $debut = max($this->date_debut, $du);
        $fin = min($this->date_fin, $au);

        return $debut <= $fin ? self::nombreDeJours($debut, $fin) : 0;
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
            'commentaire' => $this->historique?->commentaire,
            'date_decision' => $this->historique?->date_decision,
            'validateur' => $this->historique?->validateur?->only(['nom', 'prenom']),
            'employe' => $this->employe->only(['cin', 'nom', 'prenom']),
        ];
    }
}
