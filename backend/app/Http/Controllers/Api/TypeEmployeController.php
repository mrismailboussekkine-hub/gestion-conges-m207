<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\TypeEmploye;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Réservé à l'administrateur (voir routes/api.php)
class TypeEmployeController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(TypeEmploye::orderBy('type_emp')->get());
    }

    public function store(Request $request): JsonResponse
    {
        TypeEmploye::create($this->valider($request));

        return response()->json(['message' => 'Type d\'employé ajouté.'], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $this->trouver($id)->update($this->valider($request, $id));

        return response()->json(['message' => 'Type d\'employé modifié.']);
    }

    public function destroy(int $id): JsonResponse
    {
        $ligne = $this->trouver($id);

        if (Employee::where('id_type_emp', $id)->exists()) {
            return response()->json(['message' => 'Ce type est utilisé par des employés. Il ne peut pas être supprimé.'], 422);
        }

        $ligne->delete();

        return response()->json(['message' => 'Type d\'employé supprimé.']);
    }

    private function trouver(int $id): TypeEmploye
    {
        return TypeEmploye::find($id) ?? abort(404, 'Type d\'employé introuvable.');
    }

    private function valider(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'type_emp' => ['required', 'string', 'max:50', Rule::unique('type_employe')->ignore($id, 'id_type_emp')],
            'nb_par_mois' => ['required', 'numeric', 'decimal:0,1', 'between:0,31'],
        ], [
            'type_emp.unique' => 'Ce type d\'employé existe déjà.',
            'type_emp.*' => 'Le nom du type est obligatoire.',
            'nb_par_mois.*' => 'Le nombre de jours par mois doit être entre 0 et 31, par exemple 1.5.',
        ]);
    }
}
