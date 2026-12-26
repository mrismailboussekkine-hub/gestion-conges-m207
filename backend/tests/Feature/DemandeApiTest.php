<?php

namespace Tests\Feature;

use App\Models\Conge;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

// Données : demande 1 Acceptée, 2 Refusée, 3 En attente (Oumaima), 4 En attente (Aya)
class DemandeApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private array $nouvelle = [
        'id_type' => 1,
        'date_debut' => '2027-10-04',
        'date_fin' => '2027-10-08',
        'motif' => 'Test',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-26 10:00:00');
    }

    private function connecter(string $cin): void
    {
        Sanctum::actingAs(Employee::find($cin));
    }

    public function test_il_faut_etre_connecte(): void
    {
        $this->getJson('/api/demandes')->assertUnauthorized();
        $this->postJson('/api/demandes', $this->nouvelle)->assertUnauthorized();
    }

    public function test_un_employe_voit_seulement_ses_demandes(): void
    {
        $this->connecter('AA111111');

        $this->getJson('/api/demandes')->assertOk()->assertJsonCount(3);
        $this->getJson('/api/demandes/3')->assertOk();
        $this->getJson('/api/demandes/4')->assertForbidden();
    }

    public function test_le_rh_voit_toutes_les_demandes(): void
    {
        $this->connecter('AA555555');

        $this->getJson('/api/demandes')->assertOk()->assertJsonCount(4);
    }

    public function test_le_responsable_voit_les_demandes_de_son_service(): void
    {
        Employee::find('AA222222')->update(['id_service' => 2]);
        $this->connecter('AA666666');

        $this->getJson('/api/demandes')->assertOk()->assertJsonCount(3);
        $this->getJson('/api/demandes/3')->assertOk();
        $this->getJson('/api/demandes/4')->assertForbidden();
    }

    public function test_creer_une_demande(): void
    {
        $this->connecter('AA111111');

        $this->postJson('/api/demandes', [...$this->nouvelle, 'statut' => 'Acceptée', 'cin_employe' => 'AA222222'])
            ->assertCreated()
            ->assertJsonPath('demande.statut', 'En attente')
            ->assertJsonPath('demande.nbj_dem', 5)
            ->assertJsonPath('demande.employe.cin', 'AA111111');
    }

    public function test_un_conge_d_un_seul_jour_est_accepte(): void
    {
        $this->connecter('AA111111');

        $this->postJson('/api/demandes', [...$this->nouvelle, 'date_fin' => '2027-10-04'])
            ->assertCreated()
            ->assertJsonPath('demande.nbj_dem', 1);
    }

    public function test_date_de_fin_avant_la_date_de_debut(): void
    {
        $this->connecter('AA111111');

        $this->postJson('/api/demandes', [...$this->nouvelle, 'date_fin' => '2027-10-01'])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'La date de fin ne peut pas être avant la date de début.');
    }

    public function test_une_date_fausse_est_refusee(): void
    {
        $this->connecter('AA111111');

        $this->postJson('/api/demandes', [...$this->nouvelle, 'date_debut' => 'abc'])->assertUnprocessable();
        $this->postJson('/api/demandes', [...$this->nouvelle, 'date_fin' => '2027-13-45'])->assertUnprocessable();
    }

    public function test_deux_demandes_n_ont_pas_les_memes_jours(): void
    {
        $this->connecter('AA111111');

        // La demande 3 va du 10/05/2027 au 14/05/2027
        $this->postJson('/api/demandes', [...$this->nouvelle, 'date_debut' => '2027-05-14', 'date_fin' => '2027-05-15'])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Vous avez déjà une demande du 10/05/2027 au 14/05/2027.');
        // La demande 2 est refusée : ses jours sont libres
        $this->postJson('/api/demandes', [...$this->nouvelle, 'date_debut' => '2027-03-04', 'date_fin' => '2027-03-04'])->assertCreated();
    }

    public function test_modifier_une_demande_en_attente(): void
    {
        $this->connecter('AA111111');

        $this->putJson('/api/demandes/3', $this->nouvelle)
            ->assertOk()
            ->assertJsonPath('demande.date_debut', '2027-10-04')
            ->assertJsonPath('demande.statut', 'En attente');
    }

    public function test_supprimer_une_demande_en_attente(): void
    {
        $this->connecter('AA111111');

        $this->deleteJson('/api/demandes/3')->assertOk();
        $this->assertNull(Conge::find(3));
        $this->deleteJson('/api/demandes/3')->assertNotFound()->assertJsonPath('message', 'Demande introuvable.');
    }

    public function test_une_demande_traitee_est_verrouillee(): void
    {
        $this->connecter('AA111111');

        foreach ([1, 2] as $id) {
            $this->putJson("/api/demandes/$id", $this->nouvelle)->assertUnprocessable();
            $this->deleteJson("/api/demandes/$id")->assertUnprocessable();
            $this->assertNotNull(Conge::find($id));
        }
    }

    public function test_on_ne_change_pas_la_demande_d_un_autre(): void
    {
        foreach (['AA111111', 'AA555555', 'AA666666'] as $cin) {
            $this->connecter($cin);
            $this->putJson('/api/demandes/4', $this->nouvelle)->assertForbidden();
            $this->deleteJson('/api/demandes/4')->assertForbidden();
        }
    }

    public function test_le_justificatif_est_enregistre_puis_supprime(): void
    {
        Storage::fake();
        $this->connecter('AA111111');

        $id = $this->post('/api/demandes', [...$this->nouvelle, 'piece_justificative' => UploadedFile::fake()->create('certificat.pdf', 100, 'application/pdf')], ['Accept' => 'application/json'])
            ->assertCreated()
            ->json('demande.id_demande');
        $fichier = Conge::find($id)->piece_justificative;
        Storage::assertExists($fichier);
        $this->get("/api/demandes/$id/justificatif")->assertOk();

        $this->connecter('AA222222');
        $this->get("/api/demandes/$id/justificatif")->assertForbidden();
        $this->connecter('AA111111');

        $this->deleteJson("/api/demandes/$id")->assertOk();
        Storage::assertMissing($fichier);
    }

    public function test_un_justificatif_non_autorise_est_refuse(): void
    {
        $this->connecter('AA111111');

        $this->post('/api/demandes', [...$this->nouvelle, 'piece_justificative' => UploadedFile::fake()->create('virus.exe', 10)], ['Accept' => 'application/json'])
            ->assertUnprocessable();
    }

    public function test_solde_et_types(): void
    {
        $this->connecter('AA111111');

        $this->getJson('/api/soldes-conges')->assertOk()
            ->assertJsonPath('0.libelle_type', 'Annuel')
            ->assertJsonPath('0.nbj', 13)
            ->assertJsonPath('0.en_attente', 5)
            ->assertJsonPath('0.pris', 5)
            ->assertJsonPath('0.acquis', 18)
            ->assertJsonPath('0.annee', 2027);
        $this->getJson('/api/types-conges')->assertOk()->assertJsonCount(3);
    }
}
