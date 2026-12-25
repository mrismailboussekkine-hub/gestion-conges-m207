<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conge;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DemandeController extends Controller
{
    // Employé : ses demandes. Responsable : son service. RH : toutes les demandes.
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Conge::with(['employe', 'typeConge'])->orderByDesc('date_debut');

        if ($user->role !== 'rh') {
            if ($user->responsable === 'oui') {
                $query->whereHas('employe', fn ($q) => $q->where('id_service', $user->id_service));
            } else {
                $query->where('cin_employe', $user->cin);
            }
        }

        return response()->json($query->get()->map(fn ($demande) => $demande->toApi()));
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $demande = $this->trouver($id);

        if (! $this->peutVoir($request->user(), $demande)) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        return response()->json($demande->toApi());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->valider($request);
        $data['cin_employe'] = $request->user()->cin;
        $data['statut'] = 'En attente';

        $demande = Conge::create($data);

        return response()->json([
            'message' => 'Demande envoyée.',
            'demande' => $demande->toApi(),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $demande = $this->trouver($id);

        if ($refus = $this->refuserSiVerrouillee($request, $demande)) {
            return $refus;
        }

        $data = $this->valider($request);
        $ancienFichier = $demande->piece_justificative;
        $demande->update($data);

        if (isset($data['piece_justificative']) && $ancienFichier) {
            Storage::delete($ancienFichier);
        }

        return response()->json([
            'message' => 'Demande modifiée.',
            'demande' => $demande->fresh()->toApi(),
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $demande = $this->trouver($id);

        if ($refus = $this->refuserSiVerrouillee($request, $demande)) {
            return $refus;
        }

        if ($demande->piece_justificative) {
            Storage::delete($demande->piece_justificative);
        }
        $demande->delete();

        return response()->json(['message' => 'Demande supprimée.']);
    }

    private function trouver(int $id): Conge
    {
        return Conge::find($id) ?? abort(404, 'Demande introuvable.');
    }

    private function peutVoir(Employee $user, Conge $demande): bool
    {
        return $demande->cin_employe === $user->cin
            || $user->role === 'rh'
            || ($user->responsable === 'oui' && $demande->employe->id_service === $user->id_service);
    }

    // Seul l'employé qui a fait la demande peut la changer, et seulement si elle est « En attente »
    private function refuserSiVerrouillee(Request $request, Conge $demande): ?JsonResponse
    {
        if ($demande->cin_employe !== $request->user()->cin) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        if ($demande->statut !== 'En attente') {
            return response()->json([
                'message' => 'Cette demande est déjà traitée. Elle ne peut plus être modifiée ni supprimée.',
            ], 422);
        }

        return null;
    }

    private function valider(Request $request): array
    {
        $data = $request->validate([
            'id_type' => ['required', 'exists:type_conge,id_type'],
            'date_debut' => ['required', 'date_format:Y-m-d'],
            'date_fin' => ['required', 'date_format:Y-m-d', 'after_or_equal:date_debut'],
            'motif' => ['nullable', 'string', 'max:500'],
            'piece_justificative' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'id_type.*' => 'Choisissez un type de congé.',
            'date_debut.*' => 'Choisissez la date de début.',
            'date_fin.after_or_equal' => 'La date de fin ne peut pas être avant la date de début.',
            'date_fin.*' => 'Choisissez la date de fin.',
            'motif.*' => 'Le motif ne doit pas dépasser 500 caractères.',
            'piece_justificative.*' => 'Le justificatif doit être un fichier PDF, JPG ou PNG de 2 Mo maximum.',
        ]);

        // Compte tous les jours, samedi et dimanche compris
        $data['nbj_dem'] = (int) Carbon::parse($data['date_debut'])->diffInDays($data['date_fin']) + 1;

        if ($request->hasFile('piece_justificative')) {
            $data['piece_justificative'] = $request->file('piece_justificative')->store('justificatifs');
        } else {
            unset($data['piece_justificative']);
        }

        return $data;
    }
}
