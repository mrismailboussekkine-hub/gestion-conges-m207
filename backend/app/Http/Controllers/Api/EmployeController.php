<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conge;
use App\Models\Employee;
use App\Models\HistoriqueConge;
use App\Models\SoldeConge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Réservé à l'administrateur (voir routes/api.php)
class EmployeController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Employee::with(['service', 'typeEmploye'])->orderBy('nom')->orderBy('prenom')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->valider($request, null);

        DB::transaction(function () use ($data) {
            $employe = Employee::create($data);

            // Le nouvel employé reçoit un solde pour chaque année déjà ouverte
            $annees = SoldeConge::where('annee', '>=', now()->year)->distinct()->pluck('annee');
            foreach ($annees as $annee) {
                SoldeConge::creerPour($employe, $annee);
            }
        });

        return response()->json(['message' => 'Employé ajouté.'], 201);
    }

    public function update(Request $request, string $cin): JsonResponse
    {
        $employe = $this->trouver($cin);
        $data = $this->valider($request, $employe);
        $moi = $employe->cin === $request->user()->cin;

        if ($moi && $data['role'] !== 'admin') {
            return response()->json(['message' => 'Vous ne pouvez pas enlever votre propre rôle Administrateur.'], 422);
        }

        // Mot de passe vide : on garde l'ancien
        if (empty($data['password'])) {
            unset($data['password']);
        } elseif (! $moi) {
            $employe->tokens()->delete();
        }
        $employe->update($data);

        return response()->json(['message' => 'Employé modifié.']);
    }

    public function destroy(Request $request, string $cin): JsonResponse
    {
        $employe = $this->trouver($cin);

        if ($employe->cin === $request->user()->cin) {
            return response()->json(['message' => 'Vous ne pouvez pas supprimer votre propre compte.'], 422);
        }
        if (Conge::where('cin_employe', $cin)->exists() || HistoriqueConge::where('cin_validateur', $cin)->exists()) {
            return response()->json([
                'message' => 'Cet employé a des demandes ou des décisions enregistrées. Son compte ne peut pas être supprimé.',
            ], 422);
        }

        DB::transaction(function () use ($employe) {
            $employe->soldes()->delete();
            $employe->tokens()->delete();
            $employe->delete();
        });

        return response()->json(['message' => 'Employé supprimé.']);
    }

    private function trouver(string $cin): Employee
    {
        return Employee::find($cin) ?? abort(404, 'Employé introuvable.');
    }

    private function valider(Request $request, ?Employee $employe): array
    {
        $regles = [
            'nom' => ['required', 'string', 'max:50'],
            'prenom' => ['required', 'string', 'max:50'],
            'login' => ['required', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('employe', 'login')->ignore($employe?->cin, 'cin')],
            'password' => [$employe ? 'nullable' : 'required', 'string', 'min:6', 'max:72'],
            'adresse' => ['nullable', 'string', 'max:150'],
            'date_naiss' => ['bail', 'nullable', 'date_format:Y-m-d', 'before:today'],
            'date_deb' => ['nullable', 'date_format:Y-m-d'],
            'nom_entite' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'in:employe,rh,admin'],
            'responsable' => ['required', 'in:oui,non'],
            'id_service' => ['required', 'exists:service,id_service'],
            'id_type_emp' => ['required', 'exists:type_employe,id_type_emp'],
        ];

        // Le CIN est la clé : on le choisit une seule fois, à la création
        if (! $employe) {
            $request->merge(['cin' => strtoupper((string) $request->input('cin'))]);
            $regles['cin'] = ['required', 'alpha_num:ascii', 'max:8', 'unique:employe,cin'];
        }

        return $request->validate($regles, [
            'cin.unique' => 'Ce CIN existe déjà.',
            'cin.*' => 'Le CIN est obligatoire : 8 lettres et chiffres au maximum.',
            'nom.*' => 'Le nom est obligatoire.',
            'prenom.*' => 'Le prénom est obligatoire.',
            'login.unique' => 'Cet identifiant existe déjà.',
            'login.*' => 'L\'identifiant est obligatoire, sans espace ni accent.',
            'password.*' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'adresse.*' => 'L\'adresse ne doit pas dépasser 150 caractères.',
            'date_naiss.*' => 'La date de naissance n\'est pas correcte.',
            'date_deb.*' => 'La date de début n\'est pas correcte.',
            'nom_entite.*' => 'L\'entité ne doit pas dépasser 50 caractères.',
            'role.*' => 'Choisissez un rôle.',
            'responsable.*' => 'Choisissez oui ou non pour Responsable.',
            'id_service.*' => 'Choisissez un service.',
            'id_type_emp.*' => 'Choisissez un type d\'employé.',
        ]);
    }
}
