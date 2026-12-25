<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conge;
use App\Models\SoldeConge;
use App\Models\TypeConge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// La liste est ouverte à tous. Ajouter, modifier et supprimer : administrateur (voir routes/api.php)
class TypeCongeController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(TypeConge::orderBy('id_type')->get());
    }

    public function store(Request $request): JsonResponse
    {
        TypeConge::create($this->valider($request));

        return response()->json(['message' => 'Type de congé ajouté.'], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $this->trouver($id)->update($this->valider($request, $id));

        return response()->json(['message' => 'Type de congé modifié.']);
    }

    public function destroy(int $id): JsonResponse
    {
        $ligne = $this->trouver($id);

        if (Conge::where('id_type', $id)->exists() || SoldeConge::where('id_type', $id)->exists()) {
            return response()->json(['message' => 'Ce type est déjà utilisé. Il ne peut pas être supprimé.'], 422);
        }

        $ligne->delete();

        return response()->json(['message' => 'Type de congé supprimé.']);
    }

    private function trouver(int $id): TypeConge
    {
        return TypeConge::find($id) ?? abort(404, 'Type de congé introuvable.');
    }

    private function valider(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'libelle_type' => ['required', 'string', 'max:100', Rule::unique('type_conge')->ignore($id, 'id_type')],
            'description' => ['nullable', 'string', 'max:255'],
            'prix_type' => ['nullable', 'numeric', 'decimal:0,2', 'between:0,99999999'],
        ], [
            'libelle_type.unique' => 'Ce type de congé existe déjà.',
            'libelle_type.*' => 'Le nom du type est obligatoire.',
            'description.*' => 'La description ne doit pas dépasser 255 caractères.',
            'prix_type.*' => 'Le prix doit être un nombre positif.',
        ]);
    }
}
