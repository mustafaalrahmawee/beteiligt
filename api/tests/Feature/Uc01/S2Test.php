<?php

namespace Tests\Feature\Uc01;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;

use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;

beforeEach(function () {
    $this->freezeSecond();
});

function loginForAccountRequest(User $user): array
{
    return postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
        ->assertOk()
        ->json('data');
}

function requestAccount(?string $token): TestResponse
{
    $users = DB::table('users')->orderBy('id')->get();
    $logins = DB::table('personal_access_tokens')->orderBy('id')->get();

    // Bei mehreren Aufrufen im selben Test muss Sanctum den Schlüssel jedes Mal neu prüfen.
    Auth::forgetGuards();
    $headers = $token === null ? [] : ['Authorization' => "Bearer $token"];
    $response = getJson('/api/user', $headers);

    expect(DB::table('users')->orderBy('id')->get())->toEqual($users)
        ->and(DB::table('personal_access_tokens')->orderBy('id')->get())->toEqual($logins)
        ->and($logins->pluck('last_used_at')->filter())->toBeEmpty();

    return $response;
}

function expectOwnAccount(User $user, string $token): void
{
    requestAccount($token)->assertOk()->assertExactJson([
        'data' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at?->toJSON(),
            'role' => $user->role->value,
            'created_at' => $user->created_at->toJSON(),
            'updated_at' => $user->updated_at->toJSON(),
        ],
    ]);
}

function expectLoginRequired(?string $token): void
{
    $response = requestAccount($token)
        ->assertUnauthorized()
        ->assertExactJsonStructure(['message']);

    expect($response->json('message'))->toBeString()
        ->toMatch('/nicht angemeldet|keine gültige Anmeldung/iu')
        ->toMatch('/nicht (ausgeführt|durchgeführt|verarbeitet)/iu')
        ->toMatch('/(neu|erneut|wieder) anmelden|melden .* (neu|erneut|wieder) an/iu')
        ->not->toMatch('/abgelaufen|ablauf|expired/iu');
}

foreach (['Sachbearbeiter', 'Teamleiter', 'Abteilungsleiter', 'Fachstelle', 'Entwurfsverfasser', 'Administration'] as $role) {
    $group = $role === 'Fachstelle' ? 'Fachstellen' : $role;

    test("S2: Eigenes Konto für $group mit Rolle und ohne Passwort", function () use ($role) {
        $this->seed();
        $user = User::where('role', $role)->sole();
        $login = loginForAccountRequest($user);

        $this->travel(8)->hours();
        expectOwnAccount($user, $login['token']);
    });
}

test('S2 / 4b: Der Schlüssel gilt bis einschließlich des beim Anmelden genannten Endes', function () {
    $user = User::factory()->create();
    $first = loginForAccountRequest($user);
    $end = Carbon::parse($first['expires_at']);

    config(['auth.login.lifetime' => 60]);
    $second = loginForAccountRequest($user);
    $this->travelTo(Carbon::parse($second['expires_at'])->addSecond());
    expectLoginRequired($second['token']);
    expectOwnAccount($user, $first['token']);

    $this->travelTo($end);
    expectOwnAccount($user, $first['token']);
    $this->travel(1)->second();
    expectLoginRequired($first['token']);
});

test('S2 / 4c: Der nächste Aufruf mit demselben Schlüssel zeigt nur die neue Rolle', function () {
    $user = User::factory()->unverified()->create(['role' => Role::Sachbearbeiter]);
    $login = loginForAccountRequest($user);
    expectOwnAccount($user, $login['token']);

    $this->travel(1)->hour();
    $user->role = Role::Teamleiter;
    $user->save();

    expectOwnAccount($user, $login['token']);
});

test('S2 / 4d: Endet die Anmeldung während der Arbeit, bleibt der nächste Aufruf ohne Wirkung', function () {
    $user = User::factory()->create();
    $login = loginForAccountRequest($user);
    $this->travelTo(Carbon::parse($login['expires_at'])->subSecond());
    expectOwnAccount($user, $login['token']);

    $this->travel(2)->seconds();
    expectLoginRequired($login['token']);
});

test('S2 / 4e: Am nächsten Morgen fordert die Antwort zur Anmeldung auf und verschweigt den Ablauf', function () {
    $login = loginForAccountRequest(User::factory()->create());

    $this->travel(1)->day();
    expectLoginRequired($login['token']);
});

test('S2 / 4f: Ohne gültigen Schlüssel ist der Zugriff trotz laufender Anmeldung gesperrt', function () {
    $user = User::factory()->create();
    $login = loginForAccountRequest($user);
    expectOwnAccount($user, $login['token']);

    expectLoginRequired(null);
    expectLoginRequired('ungueltig');
    expectLoginRequired($login['token'].'x');
});
