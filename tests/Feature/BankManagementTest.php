<?php

namespace Tests\Feature;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Compte;
use App\Models\CompteCourant;
use App\Models\CompteEpargne;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BankManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_pages_are_available(): void
    {
        $this->get('/')->assertOk()->assertViewIs('dashboard')->assertViewHas('totalComptes', 0);
        $this->get(route('comptes.index'))->assertOk();
        $this->get(route('clients.index'))->assertOk();
        $this->get(route('agences.index'))->assertOk();
    }

    public function test_agency_designations_must_be_unique(): void
    {
        Agence::create(['code' => 'AG-001', 'designation' => 'Agence centrale']);

        $this->from(route('agences.create'))
            ->post(route('agences.store'), [
                'code' => 'AG-002',
                'designation' => 'Agence centrale',
            ])
            ->assertRedirect(route('agences.create'))
            ->assertSessionHasErrors(['designation']);

        $this->assertDatabaseMissing('agences', ['code' => 'AG-002']);
    }

    public function test_client_names_require_an_uppercase_letter_at_the_start_of_each_word(): void
    {
        $this->from(route('clients.create'))
            ->post(route('clients.store'), [
                'numero' => 'CL-CASE',
                'nom' => 'doe',
                'prenom' => 'jane doe',
                'lieu_naissance' => 'Dakar centre',
                'date_naissance' => '1999-02-03',
                'date_inscrit' => '2026-01-02',
            ])
            ->assertRedirect(route('clients.create'))
            ->assertSessionHasErrors(['nom', 'prenom', 'lieu_naissance']);

        $this->assertDatabaseMissing('clients', ['numero' => 'CL-CASE']);
    }

    public function test_agency_designation_requires_each_word_to_start_with_an_uppercase_letter(): void
    {
        $this->from(route('agences.create'))
            ->post(route('agences.store'), [
                'code' => 'AG-CASE',
                'designation' => 'Dakar centre',
            ])
            ->assertRedirect(route('agences.create'))
            ->assertSessionHasErrors(['designation']);

        $this->assertDatabaseMissing('agences', ['code' => 'AG-CASE']);
    }

    public function test_crud_forms_render_for_each_resource(): void
    {
        $this->get(route('agences.create'))->assertOk();
        $this->get(route('clients.create'))->assertOk();
        $this->get(route('comptes.create'))->assertOk();

        $agence = Agence::create(['code' => 'FORM-01', 'designation' => 'Agence test']);
        $client = $this->makeClient('CL-FORM');
        $compte = CompteCourant::create([
            'numero_compte' => 'CC-FORM',
            'agence_code' => $agence->code,
            'date_creation' => '2026-03-01',
            'actif' => true,
            'autorise_pret' => false,
        ]);

        $this->get(route('agences.edit', $agence))->assertOk();
        $this->get(route('clients.edit', $client))->assertOk();
        $this->get(route('comptes.edit', $compte))->assertOk();
    }

    public function test_client_creation_always_starts_active_and_can_be_deactivated(): void
    {
        $response = $this->post(route('clients.store'), [
            'numero' => 'CL-001',
            'nom' => 'Diarra',
            'prenom' => 'Élodie Anne',
            'lieu_naissance' => 'Saint-Louis',
            'date_naissance' => '1999-02-03',
            'date_inscrit' => '2026-01-02',
            'actif' => false,
            'date_desactivation' => '2026-01-02',
        ]);

        $client = Client::firstOrFail();
        $response->assertRedirect(route('clients.show', $client));
        $this->get(route('clients.show', $client))->assertOk();
        $this->assertTrue($client->actif);
        $this->assertNull($client->date_desactivation);

        $this->post(route('clients.desactiver', $client))->assertRedirect();
        $this->assertFalse($client->fresh()->actif);
        $this->assertNotNull($client->fresh()->date_desactivation);
    }

    public function test_account_creation_enforces_agency_active_client_and_single_primary_holder(): void
    {
        $agence = Agence::create(['code' => 'DAK-01', 'designation' => 'Dakar Centre']);
        $this->get(route('agences.show', $agence))->assertOk();
        $clientPrincipal = $this->makeClient('CL-001');
        $autreClient = $this->makeClient('CL-002');

        $this->post(route('comptes.store'), [
            'numero_compte' => 'CC-001',
            'type' => 'courant',
            'agence_code' => $agence->code,
            'date_creation' => '2026-03-01',
            'client_id' => $clientPrincipal->id,
            'autorise_pret' => '1',
        ])->assertRedirect();

        $compte = Compte::firstOrFail();
        $this->get(route('comptes.show', $compte))->assertOk();
        $this->assertInstanceOf(CompteCourant::class, $compte);
        $this->assertSame($clientPrincipal->id, $compte->clients()->wherePivot('titulaire_principal', true)->value('clients.id'));

        $this->post(route('comptes.titulaires.store', $compte), [
            'client_id' => $autreClient->id,
            'titulaire_principal' => '1',
        ])->assertRedirect();

        $this->assertSame(1, DB::table('appartenir')->where('compte_id', $compte->id)->where('titulaire_principal', true)->count());
        $this->assertSame($autreClient->id, $compte->fresh()->clients()->wherePivot('titulaire_principal', true)->value('clients.id'));
    }

    public function test_database_rejects_a_second_primary_holder(): void
    {
        $agence = Agence::create(['code' => 'DAK-02', 'designation' => 'Dakar Nord']);
        $clientOne = $this->makeClient('CL-101');
        $clientTwo = $this->makeClient('CL-102');
        $compte = CompteCourant::create([
            'numero_compte' => 'CC-101',
            'agence_code' => $agence->code,
            'date_creation' => '2026-03-01',
            'actif' => true,
            'autorise_pret' => true,
        ]);
        $compte->clients()->attach($clientOne->id, ['titulaire_principal' => true]);

        $this->expectException(QueryException::class);
        $compte->clients()->attach($clientTwo->id, ['titulaire_principal' => true]);
    }

    public function test_current_and_savings_accounts_record_their_operations(): void
    {
        $agence = Agence::create(['code' => 'DAK-03', 'designation' => 'Dakar Sud']);
        $courant = CompteCourant::create([
            'numero_compte' => 'CC-201',
            'agence_code' => $agence->code,
            'date_creation' => '2026-03-01',
            'actif' => true,
            'autorise_pret' => true,
        ]);
        $epargne = CompteEpargne::create([
            'numero_compte' => 'CE-201',
            'agence_code' => $agence->code,
            'date_creation' => '2026-03-01',
            'actif' => true,
            'taux' => 3.5,
        ]);

        $courant->preter(1250.50);
        $epargne->epargner(500.25);

        $this->assertSame('1250.50', $courant->fresh()->solde);
        $this->assertSame('500.25', $epargne->fresh()->solde);
        $this->assertSame('pret', $courant->operations()->firstOrFail()->type);
        $this->assertSame('epargne', $epargne->operations()->firstOrFail()->type);
    }

    public function test_loan_repayments_reduce_the_balance_and_track_each_loan_separately(): void
    {
        $agence = Agence::create(['code' => 'DAK-05', 'designation' => 'Dakar Est']);
        $compte = CompteCourant::create([
            'numero_compte' => 'CC-501',
            'agence_code' => $agence->code,
            'date_creation' => '2026-03-01',
            'actif' => true,
            'autorise_pret' => true,
        ]);

        $compte->preter(1000);
        $compte->preter(500);
        $premierPret = $compte->prets()->oldest('id')->firstOrFail();
        $secondPret = $compte->prets()->latest('id')->firstOrFail();

        $this->post(route('comptes.operations.store', $compte), [
            'type' => 'remboursement',
            'pret_id' => $premierPret->id,
            'montant' => '250.00',
        ])->assertRedirect();

        $this->assertSame('1250.00', $compte->fresh()->solde);
        $this->assertSame('750.00', $premierPret->fresh()->reste_a_rembourser);
        $this->assertSame('500.00', $secondPret->fresh()->reste_a_rembourser);
        $this->get(route('comptes.show', $compte))
            ->assertOk()
            ->assertSee('Suivi des prêts')
            ->assertSee('Prêt n° '.$premierPret->id)
            ->assertSee('Rembourser');

        $this->from(route('comptes.show', $compte))
            ->post(route('comptes.operations.store', $compte), [
                'type' => 'remboursement',
                'pret_id' => $premierPret->id,
                'montant' => '800.00',
            ])
            ->assertRedirect(route('comptes.show', $compte))
            ->assertSessionHasErrors(['montant']);

        $this->assertSame('1250.00', $compte->fresh()->solde);
        $this->assertSame('750.00', $premierPret->fresh()->reste_a_rembourser);

        $this->post(route('comptes.operations.store', $compte), [
            'type' => 'remboursement',
            'pret_id' => $premierPret->id,
            'montant' => '750.00',
        ])->assertRedirect();

        $this->assertSame('500.00', $compte->fresh()->solde);
        $this->assertSame('0.00', $premierPret->fresh()->reste_a_rembourser);
        $this->assertSame('500.00', $secondPret->fresh()->reste_a_rembourser);
        $this->assertSame('remboursement', $compte->operations()->latest('id')->firstOrFail()->type);
        $this->assertSame($premierPret->id, $compte->operations()->latest('id')->firstOrFail()->pret_id);
        $this->get(route('comptes.show', $compte))->assertOk()->assertSee('Remboursé');
    }

    public function test_closed_agencies_and_inactive_clients_cannot_be_used_for_new_accounts(): void
    {
        $agence = Agence::create(['code' => 'DAK-04', 'designation' => 'Agence fermée']);
        $agence->forceFill(['date_cloture' => '2026-04-01'])->save();
        $client = $this->makeClient('CL-401');
        $client->desactiver();

        $this->from(route('comptes.create'))
            ->post(route('comptes.store'), [
                'numero_compte' => 'CC-401',
                'type' => 'courant',
                'agence_code' => $agence->code,
                'date_creation' => '2026-03-01',
                'client_id' => $client->id,
                'autorise_pret' => '1',
            ])
            ->assertRedirect(route('comptes.create'))
            ->assertSessionHasErrors(['agence_code', 'client_id']);

        $this->assertDatabaseMissing('comptes', ['numero_compte' => 'CC-401']);
    }

    private function makeClient(string $numero): Client
    {
        return Client::create([
            'numero' => $numero,
            'nom' => 'Doe',
            'prenom' => 'Alex',
            'lieu_naissance' => 'Dakar',
            'date_naissance' => '1999-02-03',
            'date_inscrit' => '2026-01-02',
            'actif' => true,
        ]);
    }
}
