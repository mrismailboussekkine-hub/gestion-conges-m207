<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    // Mêmes données que database/donnees_test.sql. Mot de passe : 123456
    public function run(): void
    {
        DB::table('service')->insert([
            ['id_service' => 1, 'nom_service' => 'Informatique', 'fonctionnalite' => 'Développement'],
            ['id_service' => 2, 'nom_service' => 'Ressources humaines', 'fonctionnalite' => 'Gestion du personnel'],
        ]);

        DB::table('type_employe')->insert([
            ['id_type_emp' => 1, 'type_emp' => 'Cadre', 'nb_par_mois' => 2],
            ['id_type_emp' => 2, 'type_emp' => 'Employé', 'nb_par_mois' => 2],
        ]);

        DB::table('type_conge')->insert([
            ['id_type' => 1, 'libelle_type' => 'Annuel', 'description' => 'Congé annuel'],
            ['id_type' => 2, 'libelle_type' => 'Maladie', 'description' => 'Congé maladie avec justificatif'],
            ['id_type' => 3, 'libelle_type' => 'Exceptionnel', 'description' => 'Congé pour un événement familial'],
        ]);

        $employes = [
            ['AA111111', 'Hamdach', 'Oumaima', 'oumaima.hamdach', 'employe', 1, 2],
            ['AA222222', 'Alalou', 'Aya', 'aya.alalou', 'employe', 1, 2],
            ['AA333333', 'Haoun', 'Youssra', 'youssra.haoun', 'employe', 1, 2],
            ['AA444444', 'Rhazali', 'Anas', 'anas.rhazali', 'admin', 1, 2],
            ['AA555555', 'Arjaoui', 'Meryem', 'meryem.arjaoui', 'rh', 2, 2],
            ['AA666666', 'Bouskine', 'Ismail', 'ismail.bouskine', 'responsable', 1, 1],
        ];

        foreach ($employes as [$cin, $nom, $prenom, $login, $role, $service, $type]) {
            Employee::create([
                'cin' => $cin,
                'nom' => $nom,
                'prenom' => $prenom,
                'login' => $login,
                'password' => '123456',
                'role' => $role,
                'adresse' => 'Casablanca',
                'date_naiss' => '2004-01-01',
                'date_deb' => '2026-12-23',
                'nom_entite' => 'Siege',
                'id_service' => $service,
                'id_type_emp' => $type,
            ]);

            DB::table('solde_conge')->insert([
                'nbj' => 22,
                'annee' => 2027,
                'date_dernier_mise_a_jour' => '2026-12-24',
                'cin_employe' => $cin,
            ]);
        }

        DB::table('conge')->insert([
            'nbj_dem' => 5,
            'date_debut' => '2027-01-04',
            'date_fin' => '2027-01-08',
            'motif' => 'Congé annuel',
            'cin_employe' => 'AA111111',
            'id_type' => 1,
        ]);
    }
}
