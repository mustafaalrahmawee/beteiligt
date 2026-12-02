<?php

namespace Tests\Feature\Uc02;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\AssertableJson;

uses(RefreshDatabase::class);

beforeEach(function () {
    $mira = User::factory()->withRole(Role::Administration)->create();
    $this->miraHeaders = ['Authorization' => 'Bearer '.$mira->createToken('login')->plainTextToken];
    $this->noraData = [
        'name' => 'Nora',
        'email' => 'nora@example.org',
        'password' => 'Noras Passwort',
        'role' => 'Bauaufsicht',
    ];
});

function accountDatabaseState(): array
{
    return [
        'users' => DB::table('users')->orderBy('id')->get()->all(),
        'tokens' => DB::table('personal_access_tokens')->orderBy('id')->get()->all(),
    ];
}

it('S1 / BR-003 / 2a: lehnt das Anlegen ohne Token ab', function () {
    $before = accountDatabaseState();

    $this->postJson('/api/users', $this->noraData)
        ->assertUnauthorized()
        ->assertJson(fn (AssertableJson $json) => $json->whereType('message', 'string'));

    expect(accountDatabaseState())->toEqual($before);
});

it('S1 / BR-003 / 2b: verweigert der Bauaufsicht das Anlegen', function () {
    $nora = User::factory()->withRole(Role::Bauaufsicht)->create(['email' => 'nora@example.org']);
    $headers = ['Authorization' => 'Bearer '.$nora->createToken('login')->plainTextToken];
    $before = accountDatabaseState();

    $this->postJson('/api/users', [
        'name' => 'Lea',
        'email' => 'lea@example.org',
        'password' => 'Leas Passwort',
        'role' => 'Fachstelle',
    ], $headers)
        ->assertForbidden()
        ->assertJson(fn (AssertableJson $json) => $json->whereType('message', 'string')->etc());

    expect(accountDatabaseState())->toEqual($before);
});

it('S1 / BR-004 / 3b: lehnt die Adresse eines deaktivierten Kontos ab', function () {
    User::factory()->inactive()->create(['email' => $this->noraData['email']]);
    $before = accountDatabaseState();

    $this->postJson('/api/users', $this->noraData, $this->miraHeaders)
        ->assertUnprocessable()
        ->assertJson(fn (AssertableJson $json) => $json
            ->whereType('message', 'string')
            ->whereType('errors.email.0', 'string'));

    expect(accountDatabaseState())->toEqual($before);
});

it('S1: legt ein aktives Konto mit der angegebenen Rolle an', function () {
    $response = $this->postJson('/api/users', $this->noraData, $this->miraHeaders)
        ->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json
            ->whereType('id', 'integer')
            ->where('name', $this->noraData['name'])
            ->where('email', $this->noraData['email'])
            ->where('role', $this->noraData['role'])
            ->where('is_active', true));

    $this->assertDatabaseCount('users', 2);
    $this->assertDatabaseHas('users', [
        'id' => $response->json('id'),
        'name' => $this->noraData['name'],
        'email' => $this->noraData['email'],
        'role' => $this->noraData['role'],
        'is_active' => true,
    ]);

    $passwordHash = DB::table('users')->where('id', $response->json('id'))->value('password');
    expect($passwordHash)->not->toBe($this->noraData['password']);
    expect(Hash::check($this->noraData['password'], $passwordHash))->toBeTrue();
});

it('S1 / 3a: meldet ein fehlendes Passwort als Eingabefehler', function () {
    $data = $this->noraData;
    unset($data['password']);
    $before = accountDatabaseState();

    $this->postJson('/api/users', $data, $this->miraHeaders)
        ->assertUnprocessable()
        ->assertJson(fn (AssertableJson $json) => $json
            ->whereType('message', 'string')
            ->whereType('errors.password.0', 'string'));

    expect(accountDatabaseState())->toEqual($before);
});

it('S1 / 3c: meldet die Rolle Bauherr als Eingabefehler', function () {
    $before = accountDatabaseState();

    $this->postJson('/api/users', [...$this->noraData, 'role' => 'Bauherr'], $this->miraHeaders)
        ->assertUnprocessable()
        ->assertJson(fn (AssertableJson $json) => $json
            ->whereType('message', 'string')
            ->whereType('errors.role.0', 'string'));

    expect(accountDatabaseState())->toEqual($before);
});
