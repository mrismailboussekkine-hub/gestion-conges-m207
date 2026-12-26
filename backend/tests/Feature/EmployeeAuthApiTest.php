<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EmployeeAuthApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function connecter(string $login): string
    {
        return $this->postJson('/api/login', ['login' => $login, 'password' => '123456'])
            ->assertOk()
            ->json('token');
    }

    public function test_connexion_avec_identifiants_valides(): void
    {
        $this->postJson('/api/login', ['login' => 'oumaima.hamdach', 'password' => '123456'])
            ->assertOk()
            ->assertJsonPath('employee.cin', 'AA111111')
            ->assertJsonPath('employee.role', 'employe')
            ->assertJsonStructure(['message', 'employee', 'token'])
            ->assertJsonMissingPath('employee.password');
    }

    public function test_connexion_refusee_avec_mauvais_mot_de_passe(): void
    {
        $this->postJson('/api/login', ['login' => 'oumaima.hamdach', 'password' => 'faux'])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Identifiant ou mot de passe incorrect.');
    }

    public function test_ismail_est_administrateur_et_responsable(): void
    {
        $this->postJson('/api/login', ['login' => 'ismail.boussekkine', 'password' => '12345678'])
            ->assertOk()
            ->assertJsonPath('employee.role', 'admin')
            ->assertJsonPath('employee.responsable', 'oui');
    }

    public function test_connexion_bloquee_une_minute_apres_cinq_erreurs(): void
    {
        $faux = ['login' => 'oumaima.hamdach', 'password' => 'faux'];
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', $faux)->assertUnauthorized();
        }

        // Même le bon mot de passe doit attendre. Les autres comptes ne sont pas bloqués.
        $this->postJson('/api/login', [...$faux, 'password' => '123456'])->assertTooManyRequests();
        $this->connecter('aya.alalou');

        $this->travel(61)->seconds();
        $this->connecter('oumaima.hamdach');
    }

    public function test_connexion_refusee_si_le_compte_n_existe_pas(): void
    {
        $this->postJson('/api/login', ['login' => 'inconnu', 'password' => '123456'])
            ->assertUnauthorized();
    }

    public function test_login_et_mot_de_passe_obligatoires(): void
    {
        $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['login', 'password']);
    }

    public function test_le_mot_de_passe_est_hache_dans_la_base(): void
    {
        $this->assertNotSame('123456', Employee::find('AA111111')->password);
    }

    public function test_profil_refuse_sans_token(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_profil_de_l_employe_connecte(): void
    {
        $token = $this->connecter('meryem.arjaoui');

        $this->withToken($token)->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('employee.cin', 'AA555555')
            ->assertJsonPath('employee.role', 'rh');
    }

    public function test_le_token_ne_marche_plus_apres_la_deconnexion(): void
    {
        $token = $this->connecter('oumaima.hamdach');

        $this->withToken($token)->postJson('/api/logout')->assertOk();
        Auth::forgetGuards();

        $this->withToken($token)->getJson('/api/user')->assertUnauthorized();
    }

    public function test_une_route_rh_est_refusee_a_un_employe(): void
    {
        Route::middleware(['auth:sanctum', 'role:rh'])->get('/api/test-rh', fn () => 'ok');

        $this->withToken($this->connecter('oumaima.hamdach'))->getJson('/api/test-rh')->assertForbidden();
        Auth::forgetGuards();
        $this->withToken($this->connecter('meryem.arjaoui'))->getJson('/api/test-rh')->assertOk();
    }
}
