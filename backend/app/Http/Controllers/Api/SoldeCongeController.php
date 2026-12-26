<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SoldeConge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SoldeCongeController extends Controller
{
    // Soldes de l'employé connecté : une ligne par type de congé, l'année la plus récente en premier
    public function index(Request $request): JsonResponse
    {
        SoldeConge::preparerAnnees();

        $soldes = SoldeConge::with('typeConge')
            ->where('cin_employe', $request->user()->cin)
            ->orderByDesc('annee')
            ->orderBy('id_type')
            ->get();

        return response()->json($soldes->map(fn ($solde) => [
            'id_type' => $solde->id_type,
            'libelle_type' => $solde->typeConge->libelle_type,
            'nbj' => $solde->nbj,
            'en_attente' => $solde->joursEnAttente(),
            'pris' => $solde->joursPris(),
            'acquis' => $solde->nbj + $solde->joursPris(),
            'annee' => $solde->annee,
            'DateDernier_Mise_Jour' => $solde->DateDernier_Mise_Jour,
        ]));
    }
}
