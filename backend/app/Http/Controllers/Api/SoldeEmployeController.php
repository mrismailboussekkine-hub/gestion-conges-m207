<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\SoldeConge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Soldes de tous les employés, réservé à l'administrateur (voir routes/api.php)
class SoldeEmployeController extends Controller
{
    public function index(): JsonResponse
    {
        SoldeConge::preparerAnnees();

        $soldes = SoldeConge::with(['employe', 'typeConge'])->orderByDesc('annee')->orderBy('cin_employe')->get();

        return response()->json($soldes->map(fn ($solde) => [
            'id_solde' => $solde->id_solde,
            'employe' => $solde->employe->only(['cin', 'nom', 'prenom']),
            'libelle_type' => $solde->typeConge->libelle_type,
            'annee' => $solde->annee,
            'nbj' => $solde->nbj,
            'DateDernier_Mise_Jour' => $solde->DateDernier_Mise_Jour,
        ]));
    }

    // Crée les soldes d'une nouvelle année pour tous les employés
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(
            ['annee' => ['required', 'integer', 'between:2020,2100']],
            ['annee.*' => 'Choisissez une année correcte.']
        );

        $total = DB::transaction(function () use ($data) {
            $total = 0;
            foreach (Employee::with('typeEmploye')->get() as $employe) {
                $total += SoldeConge::creerPour($employe, $data['annee']);
            }

            return $total;
        });

        if ($total === 0) {
            return response()->json(['message' => "Tous les employés ont déjà un solde pour {$data['annee']}."], 422);
        }

        return response()->json(['message' => "Soldes créés pour {$data['annee']} : $total."], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $solde = SoldeConge::find($id) ?? abort(404, 'Solde introuvable.');
        $data = $request->validate(
            ['nbj' => ['required', 'numeric', 'decimal:0,1', 'between:0,366']],
            ['nbj.*' => 'Le solde doit être entre 0 et 366 jours, par exemple 10.5.']
        );

        $solde->update(['nbj' => $data['nbj'], 'DateDernier_Mise_Jour' => now()->toDateString()]);

        return response()->json(['message' => 'Solde modifié.']);
    }
}
