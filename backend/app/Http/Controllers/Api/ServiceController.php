<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Réservé à l'administrateur (voir routes/api.php)
class ServiceController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Service::orderBy('nom_service')->get());
    }

    public function store(Request $request): JsonResponse
    {
        Service::create($this->valider($request));

        return response()->json(['message' => 'Service ajouté.'], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $this->trouver($id)->update($this->valider($request, $id));

        return response()->json(['message' => 'Service modifié.']);
    }

    public function destroy(int $id): JsonResponse
    {
        $ligne = $this->trouver($id);

        if (Employee::where('id_service', $id)->exists()) {
            return response()->json(['message' => 'Ce service contient des employés. Il ne peut pas être supprimé.'], 422);
        }

        $ligne->delete();

        return response()->json(['message' => 'Service supprimé.']);
    }

    private function trouver(int $id): Service
    {
        return Service::find($id) ?? abort(404, 'Service introuvable.');
    }

    private function valider(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nom_service' => ['required', 'string', 'max:100', Rule::unique('service')->ignore($id, 'id_service')],
            'fonctionnalite' => ['nullable', 'string', 'max:150'],
        ], [
            'nom_service.unique' => 'Ce service existe déjà.',
            'nom_service.*' => 'Le nom du service est obligatoire.',
            'fonctionnalite.*' => 'La fonctionnalité ne doit pas dépasser 150 caractères.',
        ]);
    }
}
