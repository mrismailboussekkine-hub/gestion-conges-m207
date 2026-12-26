<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoldeConge extends Model
{
    protected $table = 'solde_conge';

    protected $primaryKey = 'id_solde';

    protected $fillable = ['nbj', 'DateDernier_Mise_Jour', 'annee', 'cin_employe', 'id_type'];

    protected $casts = ['nbj' => 'float'];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'cin_employe', 'cin');
    }

    public function typeConge(): BelongsTo
    {
        return $this->belongsTo(TypeConge::class, 'id_type', 'id_type');
    }

    // Jours déjà demandés mais pas encore traités par le RH
    public function joursEnAttente(?int $saufDemande = null): int
    {
        return $this->compterJours('En attente', $saufDemande);
    }

    // Jours acceptés par le RH
    public function joursPris(): int
    {
        return $this->compterJours('Acceptée');
    }

    private function compterJours(string $statut, ?int $saufDemande = null): int
    {
        $demandes = Conge::where('cin_employe', $this->cin_employe)
            ->where('id_type', $this->id_type)
            ->where('statut', $statut)
            ->get();

        $total = 0;
        foreach ($demandes as $demande) {
            if ($demande->id_demande !== $saufDemande) {
                $total += $demande->joursParAnnee()[$this->annee] ?? 0;
            }
        }

        return $total;
    }

    // Un type de congé est limité s'il existe dans la table solde_conge (ici : Annuel)
    public static function estLimite(int $idType): bool
    {
        return self::where('id_type', $idType)->exists();
    }

    // Crée les soldes qui manquent pour un employé : nb_par_mois x 12. Renvoie le nombre de soldes créés.
    public static function creerPour(Employee $employe, int $annee): int
    {
        $types = self::distinct()->pluck('id_type');
        if ($types->isEmpty()) {
            $types = TypeConge::where('libelle_type', 'Annuel')->pluck('id_type');
        }

        $total = 0;
        foreach ($types as $idType) {
            $solde = self::firstOrCreate(
                ['cin_employe' => $employe->cin, 'id_type' => $idType, 'annee' => $annee],
                ['nbj' => $employe->typeEmploye->nb_par_mois * 12, 'DateDernier_Mise_Jour' => now()->toDateString()]
            );
            $total += $solde->wasRecentlyCreated ? 1 : 0;
        }

        return $total;
    }

    // L'année en cours et la suivante ont toujours un solde, pour tous les employés
    public static function preparerAnnees(): void
    {
        foreach ([now()->year, now()->year + 1] as $annee) {
            $dejaCrees = self::where('annee', $annee)->pluck('cin_employe');
            foreach (Employee::with('typeEmploye')->whereNotIn('cin', $dejaCrees)->get() as $employe) {
                self::creerPour($employe, $annee);
            }
        }
    }

    public static function trouver(Conge $demande, int $annee): ?self
    {
        return self::where('cin_employe', $demande->cin_employe)
            ->where('id_type', $demande->id_type)
            ->where('annee', $annee)
            ->first();
    }

    // Renvoie un message si le solde ne suffit pas, sinon null
    public static function erreur(Conge $demande, bool $compterEnAttente): ?string
    {
        self::preparerAnnees();

        if (! self::estLimite($demande->id_type)) {
            return null;
        }

        foreach ($demande->joursParAnnee() as $annee => $jours) {
            $solde = self::trouver($demande, $annee);
            if (! $solde) {
                return "Il n'y a pas de solde pour l'année $annee.";
            }

            $disponible = $solde->nbj;
            if ($compterEnAttente) {
                $disponible -= $solde->joursEnAttente($demande->id_demande);
            }
            if ($jours > $disponible) {
                $disponible = str_replace('.', ',', max($disponible, 0));

                return "Solde insuffisant pour $annee. Jours demandés : $jours. Jours disponibles : $disponible.";
            }
        }

        return null;
    }

    // Après l'accord du RH
    public static function retirer(Conge $demande): void
    {
        if (! self::estLimite($demande->id_type)) {
            return;
        }

        foreach ($demande->joursParAnnee() as $annee => $jours) {
            $solde = self::trouver($demande, $annee);
            $solde->nbj -= $jours;
            $solde->DateDernier_Mise_Jour = now()->toDateString();
            $solde->save();
        }
    }
}
