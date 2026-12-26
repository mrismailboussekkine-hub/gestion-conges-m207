<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\SoldeConge;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private array $employe = [
        'cin' => 'bb123456',
        'nom' => 'Test',
        'prenom' => 'Sara',
        'login' => 'sara.test',
        'password' => 'secret1',
        'role' => 'employe',
        'responsable' => 'non',
        'id_service' => 1,
        'id_type_emp' => 1,
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-26 10:00:00');
    }

    private function connecter(string $cin = 'AA444444'): void
    {
        Sanctum::actingAs(Employee::find($cin));
    }

    public function test_les_routes_admin_sont_interdites_aux_autres(): void
    {
        foreach (['AA111111', 'AA222222', 'AA555555'] as $cin) {
            $this->connecter($cin);
            foreach (['employes', 'services', 'types-employes', 'soldes-employes'] as $route) {
                $this->getJson("/api/$route")->assertForbidden();
            }
            $this->postJson('/api/employes', $this->employe)->assertForbidden();
            $this->putJson('/api/employes/AA111111', ['role' => 'admin'])->assertForbidden();
            $this->postJson('/api/types-conges', ['libelle_type' => 'X'])->assertForbidden();
        }
    }

    public function test_ajouter_un_employe_avec_son_solde(): void
    {
        $this->connecter();

        $this->postJson('/api/employes', $this->employe)->assertCreated();

        $sara = Employee::find('BB123456');
        $this->assertNotSame('secret1', $sara->password);
        $this->assertSame(24.0, $sara->soldes()->where('annee', 2027)->first()->nbj);
        $this->postJson('/api/login', ['login' => 'sara.test', 'password' => 'secret1'])->assertOk();
    }

    public function test_l_administrateur_ajoute_chaque_role(): void
    {
        $roles = [['employe', 'non'], ['employe', 'oui'], ['rh', 'non'], ['admin', 'non']];
        foreach ($roles as $i => [$role, $responsable]) {
            $this->connecter('AA666666');
            $this->postJson('/api/employes', [
                ...$this->employe, 'cin' => "BB00000$i", 'login' => "compte$i", 'role' => $role, 'responsable' => $responsable,
            ])->assertCreated();
            $this->postJson('/api/login', ['login' => "compte$i", 'password' => 'secret1'])->assertOk()
                ->assertJsonPath('employee.role', $role)
                ->assertJsonPath('employee.responsable', $responsable);
        }
    }

    public function test_cin_et_identifiant_uniques(): void
    {
        $this->connecter();

        $this->postJson('/api/employes', [...$this->employe, 'cin' => 'AA111111'])
            ->assertUnprocessable()->assertJsonPath('message', 'Ce CIN existe déjà.');
        $this->postJson('/api/employes', [...$this->employe, 'login' => 'aya.alalou'])
            ->assertUnprocessable()->assertJsonPath('message', 'Cet identifiant existe déjà.');
        $this->postJson('/api/employes', [...$this->employe, 'role' => 'chef'])->assertUnprocessable();
    }

    public function test_le_mot_de_passe_n_est_jamais_renvoye(): void
    {
        $this->connecter();

        $this->getJson('/api/employes')->assertOk()->assertJsonCount(6)
            ->assertJsonMissingPath('0.password')
            ->assertJsonPath('0.service.nom_service', 'Informatique');
    }

    public function test_changer_le_role_et_garder_le_mot_de_passe(): void
    {
        $this->connecter();
        $data = [...$this->employe, 'login' => 'aya.alalou', 'role' => 'rh', 'password' => ''];

        $this->putJson('/api/employes/AA222222', $data)->assertOk();

        $this->assertSame('rh', Employee::find('AA222222')->role);
        $this->postJson('/api/login', ['login' => 'aya.alalou', 'password' => '123456'])->assertOk();
    }

    public function test_l_admin_garde_son_role_et_son_compte(): void
    {
        $this->connecter();

        $this->putJson('/api/employes/AA444444', [...$this->employe, 'login' => 'anas.rhazali', 'password' => ''])->assertUnprocessable();
        $this->deleteJson('/api/employes/AA444444')->assertUnprocessable();
        $this->assertSame('admin', Employee::find('AA444444')->role);
    }

    public function test_supprimer_un_employe_sans_demande(): void
    {
        $this->connecter();

        $this->deleteJson('/api/employes/AA333333')->assertOk();
        $this->assertNull(Employee::find('AA333333'));
        $this->assertFalse(SoldeConge::where('cin_employe', 'AA333333')->exists());

        // Oumaima a des demandes, Meryem a pris des décisions
        $this->deleteJson('/api/employes/AA111111')->assertUnprocessable();
        $this->deleteJson('/api/employes/AA555555')->assertUnprocessable();
        $this->deleteJson('/api/employes/ZZ999999')->assertNotFound();
    }

    public function test_gerer_les_services(): void
    {
        $this->connecter();

        $this->postJson('/api/services', ['nom_service' => 'Comptabilité'])->assertCreated();
        $this->postJson('/api/services', ['nom_service' => 'Comptabilité'])->assertUnprocessable();
        $this->putJson('/api/services/3', ['nom_service' => 'Finance'])->assertOk();
        $this->deleteJson('/api/services/3')->assertOk();
        $this->deleteJson('/api/services/1')->assertUnprocessable();
    }

    public function test_gerer_les_types(): void
    {
        $this->connecter();

        $this->postJson('/api/types-conges', ['libelle_type' => 'Maternité', 'prix_type' => 0])->assertCreated();
        $this->putJson('/api/types-conges/4', ['libelle_type' => 'Congé maternité'])->assertOk();
        $this->deleteJson('/api/types-conges/4')->assertOk();
        $this->deleteJson('/api/types-conges/1')->assertUnprocessable();

        $this->putJson('/api/types-employes/2', ['type_emp' => 'Employé', 'nb_par_mois' => 1.8])->assertOk();
        $this->postJson('/api/types-employes', ['type_emp' => 'Stagiaire', 'nb_par_mois' => 50])->assertUnprocessable();
        $this->deleteJson('/api/types-employes/1')->assertUnprocessable();
    }

    public function test_ouvrir_une_annee_et_modifier_un_solde(): void
    {
        $this->connecter();

        $this->postJson('/api/soldes-employes', ['annee' => 2028])->assertCreated()
            ->assertJsonPath('message', 'Soldes créés pour 2028 : 6.');
        $this->postJson('/api/soldes-employes', ['annee' => 2028])->assertUnprocessable();
        $this->assertSame(18.0, SoldeConge::where('annee', 2028)->where('cin_employe', 'AA111111')->first()->nbj);

        $id = SoldeConge::where('annee', 2027)->where('cin_employe', 'AA111111')->value('id_solde');
        $this->putJson("/api/soldes-employes/$id", ['nbj' => 10.5])->assertOk();
        $this->assertSame(10.5, SoldeConge::find($id)->nbj);
        $this->putJson("/api/soldes-employes/$id", ['nbj' => -1])->assertUnprocessable();
    }

    public function test_statistiques_du_rh(): void
    {
        $this->connecter('AA444444');
        $this->getJson('/api/statistiques')->assertForbidden();

        $this->connecter('AA555555');
        $this->getJson('/api/statistiques?annee=2027')->assertOk()
            ->assertJsonPath('total', ['demandes' => 4, 'en_attente' => 2, 'acceptees' => 1, 'refusees' => 1, 'jours' => 5])
            ->assertJsonPath('par_mois.0', 5)
            ->assertJsonPath('par_type.0.nom', 'Annuel')
            ->assertJsonPath('par_type.0.demandes', 3)
            ->assertJsonPath('par_service.0.nom', 'Informatique');
    }
}
