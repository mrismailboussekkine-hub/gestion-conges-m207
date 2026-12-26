<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    // Mêmes données que database/donnees_test.sql. Les mots de passe sont dans config/comptes.php
    public function run(): void
    {
        // Les données sont ajoutées une seule fois
        if (Employee::exists()) {
            return;
        }

        $motsDePasse = config('comptes');
        if (app()->isProduction() && (! $motsDePasse['equipe'] || ! $motsDePasse['ismail'])) {
            throw new RuntimeException('En production, il faut choisir COMPTES_PASSWORD et ISMAIL_PASSWORD.');
        }

        DB::table('service')->insert([
            ['id_service' => 1, 'nom_service' => 'Informatique', 'fonctionnalite' => 'Développement'],
            ['id_service' => 2, 'nom_service' => 'Ressources humaines', 'fonctionnalite' => 'Gestion du personnel'],
        ]);

        DB::table('type_employe')->insert([
            ['id_type_emp' => 1, 'type_emp' => 'Cadre', 'nb_par_mois' => 2],
            ['id_type_emp' => 2, 'type_emp' => 'Employé', 'nb_par_mois' => 1.5],
        ]);

        DB::table('type_conge')->insert([
            ['id_type' => 1, 'libelle_type' => 'Annuel', 'description' => 'Congé annuel'],
            ['id_type' => 2, 'libelle_type' => 'Maladie', 'description' => 'Congé maladie avec justificatif'],
            ['id_type' => 3, 'libelle_type' => 'Exceptionnel', 'description' => 'Congé pour un événement familial'],
        ]);

        $employes = [
            ['AA111111', 'Hamdach', 'Oumaima', 'non', 'oumaima.hamdach', 'employe', 1, 2],
            ['AA222222', 'Alalou', 'Aya', 'non', 'aya.alalou', 'employe', 1, 2],
            ['AA333333', 'Haoun', 'Youssra', 'non', 'youssra.haoun', 'employe', 1, 2],
            ['AA444444', 'Rhazali', 'Anas', 'non', 'anas.rhazali', 'admin', 1, 2],
            ['AA555555', 'Arjaoui', 'Meryem', 'non', 'meryem.arjaoui', 'rh', 2, 2],
            ['AA666666', 'Boussekkine', 'Ismail', 'oui', 'ismail.boussekkine', 'admin', 1, 1],
        ];

        foreach ($employes as [$cin, $nom, $prenom, $responsable, $login, $role, $service, $type]) {
            Employee::create([
                'cin' => $cin,
                'nom' => $nom,
                'prenom' => $prenom,
                'responsable' => $responsable,
                'login' => $login,
                'password' => $login === 'ismail.boussekkine'
                    ? ($motsDePasse['ismail'] ?? '12345678')
                    : ($motsDePasse['equipe'] ?? '123456'),
                'adresse' => 'Casablanca',
                'date_naiss' => '2004-01-01',
                'date_deb' => '2026-12-23',
                'nom_entite' => 'Siege',
                'role' => $role,
                'id_service' => $service,
                'id_type_emp' => $type,
            ]);
        }

        DB::table('conge')->insert([
            ['id_demande' => 1, 'nbj_dem' => 5, 'date_debut' => '2027-01-11', 'date_fin' => '2027-01-15', 'motif' => 'Voyage en famille', 'statut' => 'Acceptée', 'cin_employe' => 'AA111111', 'id_type' => 1],
            ['id_demande' => 2, 'nbj_dem' => 1, 'date_debut' => '2027-03-04', 'date_fin' => '2027-03-04', 'motif' => 'Rendez-vous administratif', 'statut' => 'Refusée', 'cin_employe' => 'AA111111', 'id_type' => 3],
            ['id_demande' => 3, 'nbj_dem' => 5, 'date_debut' => '2027-05-10', 'date_fin' => '2027-05-14', 'motif' => 'Repos', 'statut' => 'En attente', 'cin_employe' => 'AA111111', 'id_type' => 1],
            ['id_demande' => 4, 'nbj_dem' => 12, 'date_debut' => '2027-08-02', 'date_fin' => '2027-08-13', 'motif' => 'Vacances d\'été', 'statut' => 'En attente', 'cin_employe' => 'AA222222', 'id_type' => 1],
        ]);

        // Solde annuel = nb_par_mois x 12, moins les congés acceptés
        $soldes = ['AA111111' => 13, 'AA222222' => 18, 'AA333333' => 18, 'AA444444' => 18, 'AA555555' => 18, 'AA666666' => 24];

        foreach ($soldes as $cin => $nbj) {
            DB::table('solde_conge')->insert([
                'nbj' => $nbj,
                'DateDernier_Mise_Jour' => '2026-12-24',
                'annee' => 2027,
                'cin_employe' => $cin,
                'id_type' => 1,
            ]);
        }

        DB::table('historique_conge')->insert([
            ['cin_employe' => 'AA111111', 'type_conge' => 'Annuel', 'nbj_conge' => 5, 'date_deb_conge' => '2027-01-11', 'decision' => 'Acceptée', 'commentaire' => 'Bon congé', 'date_decision' => '2026-12-24 10:00:00', 'cin_validateur' => 'AA555555', 'id_demande' => 1],
            ['cin_employe' => 'AA111111', 'type_conge' => 'Exceptionnel', 'nbj_conge' => 1, 'date_deb_conge' => '2027-03-04', 'decision' => 'Refusée', 'commentaire' => 'Justificatif manquant', 'date_decision' => '2026-12-24 10:05:00', 'cin_validateur' => 'AA555555', 'id_demande' => 2],
        ]);
    }
}
