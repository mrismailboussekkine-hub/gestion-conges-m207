<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conge;
use App\Models\Employee;
use App\Models\HistoriqueConge;
use App\Models\SoldeConge;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DemandeController extends Controller
{
    // Employé : ses demandes. Responsable : son service. RH : toutes les demandes.
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Conge::with(['employe', 'typeConge', 'historique.validateur'])->orderByDesc('date_debut');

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

        // Le RH regarde le solde avant de décider
        $soldes = SoldeConge::where('cin_employe', $demande->cin_employe)
            ->where('id_type', $demande->id_type)
            ->whereIn('annee', array_keys($demande->joursParAnnee()))
            ->orderBy('annee')
            ->get(['annee', 'nbj']);

        return response()->json([...$demande->toApi(), 'soldes' => $soldes]);
    }

    public function store(Request $request): JsonResponse
    {
        $demande = new Conge;
        $demande->cin_employe = $request->user()->cin;
        $demande->statut = 'En attente';

        if ($erreur = $this->enregistrer($request, $demande)) {
            return $erreur;
        }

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
        if ($erreur = $this->enregistrer($request, $demande)) {
            return $erreur;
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

    // Réservé au RH (voir routes/api.php)
    public function decision(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:Acceptée,Refusée'],
            'commentaire' => ['nullable', 'string', 'max:500'],
        ], [
            'decision.*' => 'Choisissez Acceptée ou Refusée.',
            'commentaire.*' => 'Le commentaire ne doit pas dépasser 500 caractères.',
        ]);

        // Si une étape échoue, aucune modification n'est gardée dans la base
        return DB::transaction(function () use ($request, $id, $data) {
            // lockForUpdate : deux RH ne peuvent pas traiter la même demande en même temps
            $demande = Conge::lockForUpdate()->find($id) ?? abort(404, 'Demande introuvable.');

            if ($demande->cin_employe === $request->user()->cin) {
                return response()->json(['message' => 'Vous ne pouvez pas traiter votre propre demande.'], 403);
            }
            if ($demande->statut !== 'En attente') {
                return response()->json(['message' => 'Cette demande est déjà traitée.'], 422);
            }

            if ($data['decision'] === 'Acceptée') {
                if ($erreur = SoldeConge::erreur($demande, false)) {
                    return response()->json(['message' => $erreur], 422);
                }
                SoldeConge::retirer($demande);
            }

            $demande->update(['statut' => $data['decision']]);

            HistoriqueConge::create([
                'cin_employe' => $demande->cin_employe,
                'type_conge' => $demande->typeConge->libelle_type,
                'nbj_conge' => $demande->nbj_dem,
                'date_deb_conge' => $demande->date_debut,
                'decision' => $data['decision'],
                'commentaire' => $data['commentaire'] ?? null,
                'date_decision' => now(),
                'cin_validateur' => $request->user()->cin,
                'id_demande' => $demande->id_demande,
            ]);

            return response()->json([
                'message' => $data['decision'] === 'Acceptée' ? 'Demande acceptée.' : 'Demande refusée.',
                'demande' => $demande->fresh()->toApi(),
            ]);
        });
    }

    public function justificatif(Request $request, int $id): Response
    {
        $demande = $this->trouver($id);

        if (! $this->peutVoir($request->user(), $demande)) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }
        if (! $demande->piece_justificative || ! Storage::exists($demande->piece_justificative)) {
            return response()->json(['message' => 'Aucun justificatif pour cette demande.'], 404);
        }

        return Storage::download($demande->piece_justificative);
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

    // Vérifie le formulaire et le solde, puis enregistre. Renvoie une réponse seulement en cas d'erreur.
    private function enregistrer(Request $request, Conge $demande): ?JsonResponse
    {
        $data = $request->validate([
            'id_type' => ['required', 'exists:type_conge,id_type'],
            'date_debut' => ['bail', 'required', 'date_format:Y-m-d', 'after:2000-01-01'],
            'date_fin' => ['bail', 'required', 'date_format:Y-m-d'],
            'motif' => ['nullable', 'string', 'max:500'],
            'piece_justificative' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'id_type.*' => 'Choisissez un type de congé.',
            'date_debut.*' => 'Choisissez la date de début.',
            'date_fin.*' => 'Choisissez la date de fin.',
            'motif.*' => 'Le motif ne doit pas dépasser 500 caractères.',
            'piece_justificative.*' => 'Le justificatif doit être un fichier PDF, JPG ou PNG de 2 Mo maximum.',
        ]);

        // Les dates AAAA-MM-JJ se comparent comme du texte
        if ($data['date_fin'] < $data['date_debut']) {
            return response()->json(['message' => 'La date de fin ne peut pas être avant la date de début.'], 422);
        }

        $demande->id_type = (int) $data['id_type'];
        $demande->date_debut = $data['date_debut'];
        $demande->date_fin = $data['date_fin'];
        $demande->motif = $data['motif'] ?? null;
        $demande->nbj_dem = Conge::nombreDeJours($data['date_debut'], $data['date_fin']);

        // Deux demandes du même employé ne peuvent pas avoir les mêmes jours
        $autre = Conge::where('cin_employe', $demande->cin_employe)
            ->where('id_demande', '!=', $demande->id_demande ?? 0)
            ->whereIn('statut', ['En attente', 'Acceptée'])
            ->where('date_debut', '<=', $demande->date_fin)
            ->where('date_fin', '>=', $demande->date_debut)
            ->first();
        if ($autre) {
            $debut = Carbon::parse($autre->date_debut)->format('d/m/Y');
            $fin = Carbon::parse($autre->date_fin)->format('d/m/Y');

            return response()->json(['message' => "Vous avez déjà une demande du $debut au $fin."], 422);
        }

        if ($erreur = SoldeConge::erreur($demande, true)) {
            return response()->json(['message' => $erreur], 422);
        }

        $ancienFichier = $demande->piece_justificative;
        if ($request->hasFile('piece_justificative')) {
            $demande->piece_justificative = $request->file('piece_justificative')->store('justificatifs');
        }
        $demande->save();

        if ($ancienFichier && $ancienFichier !== $demande->piece_justificative) {
            Storage::delete($ancienFichier);
        }

        return null;
    }
}
