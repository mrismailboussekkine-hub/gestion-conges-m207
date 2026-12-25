<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

// Réservé au RH (voir routes/api.php)
class StatistiqueController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $annees = Conge::pluck('date_debut')->merge(Conge::pluck('date_fin'))
            ->map(fn ($date) => (int) substr($date, 0, 4))
            ->unique()->sortDesc()->values();
        $annee = (int) $request->query('annee', $annees->first() ?? now()->year);

        // Toutes les demandes qui ont au moins un jour dans l'année
        $demandes = Conge::with(['typeConge', 'employe.service'])
            ->where('date_debut', '<=', "$annee-12-31")
            ->where('date_fin', '>=', "$annee-01-01")
            ->get();

        $parMois = [];
        for ($mois = 1; $mois <= 12; $mois++) {
            $debut = sprintf('%d-%02d-01', $annee, $mois);
            $fin = date('Y-m-t', strtotime($debut));
            $parMois[] = $demandes->where('statut', 'Acceptée')->sum(fn ($demande) => $demande->joursEntre($debut, $fin));
        }

        return response()->json([
            'annee' => $annee,
            'annees' => $annees,
            'total' => $this->compter($demandes, $annee),
            'par_mois' => $parMois,
            'par_type' => $this->grouper($demandes, $annee, fn ($demande) => $demande->typeConge->libelle_type),
            'par_service' => $this->grouper($demandes, $annee, fn ($demande) => $demande->employe->service->nom_service),
        ]);
    }

    private function compter(Collection $demandes, int $annee): array
    {
        $acceptees = $demandes->where('statut', 'Acceptée');

        return [
            'demandes' => $demandes->count(),
            'en_attente' => $demandes->where('statut', 'En attente')->count(),
            'acceptees' => $acceptees->count(),
            'refusees' => $demandes->where('statut', 'Refusée')->count(),
            'jours' => $acceptees->sum(fn ($demande) => $demande->joursEntre("$annee-01-01", "$annee-12-31")),
        ];
    }

    private function grouper(Collection $demandes, int $annee, callable $nom): array
    {
        return $demandes->groupBy($nom)->sortKeys()
            ->map(fn ($groupe, $cle) => ['nom' => $cle, ...$this->compter($groupe, $annee)])
            ->values()->all();
    }
}
