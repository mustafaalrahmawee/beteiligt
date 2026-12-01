<?php

namespace Tests\Feature\Uc01;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\Fluent\AssertableJson;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->nora = User::factory()->create(['email' => 'nora@example.org']);
    $this->credentials = ['email' => $this->nora->email, 'password' => 'password'];
});

function loginDatabaseState(): array
{
    return [
        'users' => DB::table('users')->orderBy('id')->get()->all(),
        'tokens' => DB::table('personal_access_tokens')->orderBy('id')->get()->all(),
    ];
}

it('S1 / BR-001: stellt bei der ersten Anmeldung ein gültiges Token aus', function () {
    $response = $this->postJson('/api/login', $this->credentials)
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json->whereType('token', 'string'));

    $this->assertDatabaseCount('personal_access_tokens', 1);
    expect($this->nora->tokens()->count())->toBe(1);

    $this->getJson('/api/user', ['Authorization' => 'Bearer '.$response->json('token')])
        ->assertOk()
        ->assertJsonPath('id', $this->nora->id)
        ->assertJsonPath('email', $this->nora->email);
});

it('S1 / BR-001 / 3a: lehnt eine unbekannte E-Mail-Adresse ab', function () {
    $this->nora->createToken('vorhanden');
    $before = loginDatabaseState();

    $this->postJson('/api/login', [...$this->credentials, 'email' => 'niemand@example.org'])
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Anmeldung fehlgeschlagen.']);

    expect(loginDatabaseState())->toEqual($before);
});

it('S1 / BR-001 / 3b: lehnt ein falsches Passwort ab', function () {
    $this->nora->createToken('vorhanden');
    $before = loginDatabaseState();

    $this->postJson('/api/login', [...$this->credentials, 'password' => 'falsch'])
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Anmeldung fehlgeschlagen.']);

    expect(loginDatabaseState())->toEqual($before);
});

it('S1 / BR-002 / 4a: lehnt ein deaktiviertes Konto trotz richtigem Passwort ab', function () {
    $this->nora->createToken('vorhanden');
    $this->nora->is_active = false;
    $this->nora->save();
    $before = loginDatabaseState();

    $this->postJson('/api/login', $this->credentials)
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Anmeldung fehlgeschlagen.']);

    expect(loginDatabaseState())->toEqual($before);
});

it('S1 / 2a: meldet eine ungültige E-Mail-Adresse als Eingabefehler', function () {
    $this->nora->createToken('vorhanden');
    $before = loginDatabaseState();

    $this->postJson('/api/login', [...$this->credentials, 'email' => 'nora@'])
        ->assertUnprocessable()
        ->assertJson(fn (AssertableJson $json) => $json
            ->whereType('message', 'string')
            ->whereType('errors.email.0', 'string'));

    expect(loginDatabaseState())->toEqual($before);
});

it('S1 / 2b: meldet ein fehlendes Passwort als Eingabefehler', function () {
    $this->nora->createToken('vorhanden');
    $before = loginDatabaseState();

    $this->postJson('/api/login', ['email' => $this->nora->email])
        ->assertUnprocessable()
        ->assertJson(fn (AssertableJson $json) => $json
            ->whereType('message', 'string')
            ->whereType('errors.password.0', 'string'));

    expect(loginDatabaseState())->toEqual($before);
});

it('S1: ersetzt bei erneuter Anmeldung das bisherige Token des Kontos', function () {
    $oldToken = $this->nora->createToken('vorhanden');
    $otherToken = User::factory()->create()->createToken('vorhanden');

    $response = $this->postJson('/api/login', $this->credentials)
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json->whereType('token', 'string'));

    $newToken = $response->json('token');
    expect($newToken)->not->toBe($oldToken->plainTextToken);
    expect($this->nora->tokens()->count())->toBe(1);
    $this->assertModelMissing($oldToken->accessToken);
    $this->assertModelExists($otherToken->accessToken);

    $this->getJson('/api/user', ['Authorization' => 'Bearer '.$oldToken->plainTextToken])
        ->assertUnauthorized();
    $this->getJson('/api/user', ['Authorization' => 'Bearer '.$newToken])
        ->assertOk()
        ->assertJsonPath('id', $this->nora->id);
});
