<?php

namespace Tests\Feature;

use App\Models\Conge;
use App\Models\Employee;
use App\Models\HistoriqueConge;
use App\Models\SoldeConge;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

// Oumaima : solde 13 jours en 2027, demande 3 de 5 jours « En attente »
class DecisionApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-26 10:00:00');
    }

    private function connecter(string $cin): void
    {
        Sanctum::actingAs(Employee::find($cin));
    }

    private function demander(string $debut, string $fin, int $type = 1)
    {
        return $this->postJson('/api/demandes', ['id_type' => $type, 'date_debut' => $debut, 'date_fin' => $fin]);
    }

    private function solde(string $cin): float
    {
        return SoldeConge::where('cin_employe', $cin)->where('annee', 2027)->value('nbj');
    }

    public function test_les_jours_ne_depassent_pas_le_solde(): void
    {
        $this->connecter('AA111111');

        // 13 jours de solde, dont 5 déjà en attente : il reste 8 jours
        $this->demander('2027-10-01', '2027-10-09')->assertUnprocessable()
            ->assertJsonPath('message', 'Solde insuffisant pour 2027. Jours demandés : 9. Jours disponibles : 8.');
        $this->demander('2027-10-01', '2027-10-08')->assertCreated();
        $this->demander('2027-11-01', '2027-11-01')->assertUnprocessable();
    }

    public function test_modifier_ne_compte_pas_deux_fois_la_demande(): void
    {
        $this->connecter('AA111111');
        $demande = ['id_type' => 1, 'date_debut' => '2027-05-01', 'date_fin' => '2027-05-13'];

        $this->putJson('/api/demandes/3', $demande)->assertOk();
        $this->putJson('/api/demandes/3', [...$demande, 'date_fin' => '2027-05-14'])->assertUnprocessable();
        $this->assertSame(13, Conge::find(3)->nbj_dem);
    }

    public function test_conge_sur_deux_annees(): void
    {
        $this->connecter('AA111111');
        SoldeConge::create(['cin_employe' => 'AA111111', 'id_type' => 1, 'annee' => 2026, 'nbj' => 1]);
        $id = $this->demander('2026-12-31', '2027-01-05')->assertCreated()->json('demande.id_demande');

        $this->connecter('AA555555');
        $this->patchJson("/api/demandes/$id/decision", ['decision' => 'Acceptée'])->assertOk();
        $this->assertSame(8.0, $this->solde('AA111111'));
        $this->assertEquals(0, SoldeConge::where('annee', 2026)->where('cin_employe', 'AA111111')->value('nbj'));
    }

    public function test_l_annee_en_cours_a_toujours_un_solde(): void
    {
        $this->connecter('AA111111');
        $this->demander('2026-12-29', '2026-12-30')->assertCreated();

        // Deux ans plus tard, sans aucune action de l'administrateur
        $this->travelTo('2028-03-01 10:00:00');
        $this->getJson('/api/soldes-conges')->assertOk()
            ->assertJsonPath('0.annee', 2029)
            ->assertJsonPath('1.annee', 2028)
            ->assertJsonPath('1.nbj', 18);
        $this->demander('2028-04-03', '2028-04-05')->assertCreated();
        $this->assertSame(6, SoldeConge::where('annee', 2028)->count());
    }

    public function test_une_annee_trop_loin_n_a_pas_de_solde(): void
    {
        $this->connecter('AA111111');

        $this->demander('2030-01-07', '2030-01-08')->assertUnprocessable()
            ->assertJsonPath('message', "Il n'y a pas de solde pour l'année 2030.");
    }

    public function test_un_conge_maladie_ne_change_pas_le_solde(): void
    {
        $this->connecter('AA111111');
        $id = $this->demander('2027-09-01', '2027-09-30', 2)->assertCreated()->json('demande.id_demande');

        $this->connecter('AA555555');
        $this->patchJson("/api/demandes/$id/decision", ['decision' => 'Acceptée'])->assertOk();
        $this->assertSame(13.0, $this->solde('AA111111'));
    }

    public function test_le_rh_accepte_une_demande(): void
    {
        $this->connecter('AA555555');

        $this->patchJson('/api/demandes/3/decision', ['decision' => 'Acceptée', 'commentaire' => 'Bon congé'])
            ->assertOk()
            ->assertJsonPath('demande.statut', 'Acceptée')
            ->assertJsonPath('demande.commentaire', 'Bon congé')
            ->assertJsonPath('demande.validateur.nom', 'Arjaoui');

        $this->assertSame(8.0, $this->solde('AA111111'));
        $this->assertDatabaseHas('historique_conge', [
            'id_demande' => 3,
            'cin_employe' => 'AA111111',
            'type_conge' => 'Annuel',
            'decision' => 'Acceptée',
            'cin_validateur' => 'AA555555',
        ]);
    }

    public function test_le_rh_voit_le_solde_de_l_employe(): void
    {
        $this->connecter('AA555555');

        $this->getJson('/api/demandes/3')->assertOk()
            ->assertJsonPath('soldes.0.annee', 2027)
            ->assertJsonPath('soldes.0.nbj', 13);
    }

    public function test_un_refus_ne_change_pas_le_solde(): void
    {
        $this->connecter('AA555555');

        $this->patchJson('/api/demandes/3/decision', ['decision' => 'Refusée'])->assertOk();
        $this->assertSame(13.0, $this->solde('AA111111'));
        $this->assertSame('Refusée', Conge::find(3)->statut);
    }

    public function test_une_demande_est_traitee_une_seule_fois(): void
    {
        $this->connecter('AA555555');

        $this->patchJson('/api/demandes/3/decision', ['decision' => 'Acceptée'])->assertOk();
        $this->patchJson('/api/demandes/3/decision', ['decision' => 'Refusée'])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Cette demande est déjà traitée.');
        $this->assertSame(8.0, $this->solde('AA111111'));
        $this->assertSame(1, HistoriqueConge::where('id_demande', 3)->count());
    }

    public function test_seul_le_rh_peut_decider(): void
    {
        foreach (['AA111111', 'AA666666', 'AA444444'] as $cin) {
            $this->connecter($cin);
            $this->patchJson('/api/demandes/4/decision', ['decision' => 'Acceptée'])->assertForbidden();
        }
        $this->assertSame('En attente', Conge::find(4)->statut);
    }

    public function test_le_rh_ne_traite_pas_sa_propre_demande(): void
    {
        $this->connecter('AA555555');
        $id = $this->demander('2027-10-01', '2027-10-02')->json('demande.id_demande');

        $this->patchJson("/api/demandes/$id/decision", ['decision' => 'Acceptée'])
            ->assertForbidden()
            ->assertJsonPath('message', 'Vous ne pouvez pas traiter votre propre demande.');
    }

    public function test_decision_refusee_si_le_solde_ne_suffit_plus(): void
    {
        SoldeConge::where('cin_employe', 'AA111111')->update(['nbj' => 2]);
        $this->connecter('AA555555');

        $this->patchJson('/api/demandes/3/decision', ['decision' => 'Acceptée'])->assertUnprocessable();
        $this->assertSame('En attente', Conge::find(3)->statut);
        $this->assertSame(2.0, $this->solde('AA111111'));
    }

    public function test_decision_inconnue_ou_demande_inexistante(): void
    {
        $this->connecter('AA555555');

        $this->patchJson('/api/demandes/3/decision', ['decision' => 'Peut-être'])->assertUnprocessable();
        $this->patchJson('/api/demandes/99/decision', ['decision' => 'Acceptée'])->assertNotFound();
    }
}
