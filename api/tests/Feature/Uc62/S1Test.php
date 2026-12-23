<?php

namespace Tests\Feature\Uc62;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\PersonalAccessToken;
use RuntimeException;

use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;

beforeEach(function () {
    $this->freezeSecond();
});

function loginForLogout(User $user): string
{
    Auth::forgetGuards();
    // Nach einem geschützten Aufruf ist sonst noch Sanctum als Standard gesetzt.
    Auth::shouldUse('web');

    return postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
        ->assertOk()
        ->json('data.token');
}

function logoutState(?int $endedId = null): array
{
    $logins = DB::table('personal_access_tokens')->orderBy('id')->get()->keyBy('id')->all();
    if ($endedId !== null) {
        unset($logins[$endedId]->updated_at);
    }

    return [
        'users' => DB::table('users')->orderBy('id')->get()->all(),
        'logins' => $logins,
    ];
}

function bearerHeaders(?string $token): array
{
    Auth::forgetGuards();

    return $token === null ? [] : ['Authorization' => "Bearer $token"];
}

function successfulLogout(string $token): string
{
    $id = PersonalAccessToken::findToken($token)->id;
    $expected = logoutState($id);
    $expected['logins'][$id]->expires_at = now()->toDateTimeString();

    $response = postJson('/api/logout', [], bearerHeaders($token))
        ->assertOk()
        ->assertExactJsonStructure(['message']);

    expect(logoutState($id))->toEqual($expected);
    $message = $response->json('message');
    expect($message)->toBeString()
        ->toMatch('/hier|dies(?:em|es) Gerät|dieser? (?:Sitzung|Anmeldung)/iu')
        ->toMatch('/abgemeldet|(?:Sitzung|Anmeldung).*beendet/iu')
        ->toMatch('/weiterarbeit|fortsetzen/iu')
        ->toMatch('/(neu|erneut|wieder) anmelden|melden .* (neu|erneut|wieder) an/iu')
        ->not->toMatch('/überall|allen Geräten|alle (?:Sitzungen|Anmeldungen)/iu')
        ->not->toContain($token);

    return $message;
}

function expectLoginRequired(TestResponse $response): void
{
    $response->assertUnauthorized()->assertExactJsonStructure(['message']);
    expect($response->json('message'))->toBeString()
        ->toMatch('/nicht angemeldet|keine gültige Anmeldung/iu')
        ->toMatch('/nicht (ausgeführt|durchgeführt|verarbeitet)/iu')
        ->toMatch('/(neu|erneut|wieder) anmelden|melden .* (neu|erneut|wieder) an/iu');
}

function rejectedLogout(?string $token): void
{
    $before = logoutState();
    expectLoginRequired(postJson('/api/logout', [], bearerHeaders($token)));
    expect(logoutState())->toEqual($before);
}

function expectActiveLogin(User $user, string $token): void
{
    getJson('/api/user', bearerHeaders($token))
        ->assertOk()
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.name', $user->name)
        ->assertJsonPath('data.role', $user->role->value);
}

foreach (['Sachbearbeiter', 'Teamleiter', 'Abteilungsleiter', 'Fachstelle', 'Entwurfsverfasser', 'Administration'] as $role) {
    $group = $role === 'Fachstelle' ? 'Fachstellen' : $role;

    test("S1: Abmeldung für $group beendet die Anmeldung und lässt sie gespeichert", function () use ($role) {
        $this->seed();
        $user = User::where('role', $role)->sole();
        $token = loginForLogout($user);

        $this->travel(1)->hour();
        successfulLogout($token);
        // Genau zum gespeicherten Ende gilt der Schlüssel noch.
        $this->travel(1)->second();
        expectLoginRequired(getJson('/api/user', bearerHeaders($token)));

        $newToken = loginForLogout($user);
        expectActiveLogin($user, $newToken);
        expectLoginRequired(getJson('/api/user', bearerHeaders($token)));
    });
}

test('S1 / 2a: Bei abgelaufener oder schon beendeter Anmeldung bleibt das Ende erhalten', function () {
    $user = User::factory()->create();
    $expired = loginForLogout($user);
    $this->travel(1)->day();
    $ended = loginForLogout($user);
    $active = loginForLogout($user);
    successfulLogout($ended);

    $this->travel(1)->second();
    rejectedLogout($expired);
    rejectedLogout($ended);
    expectActiveLogin($user, $active);
});

test('S1 / 2b: Scheitert das Speichern, bleibt die Anmeldung gültig und die Bestätigung aus', function () {
    $user = User::factory()->create();
    $token = loginForLogout($user);

    // Das Speichern kann mit einer Ausnahme scheitern oder ohne Ausnahme abgebrochen werden.
    $throw = true;
    PersonalAccessToken::updating(function () use (&$throw) {
        if ($throw) {
            throw new RuntimeException('Das Ende konnte nicht gespeichert werden.');
        }

        return false;
    });

    foreach ([true, false] as $throw) {
        $before = logoutState();
        $response = postJson('/api/logout', [], bearerHeaders($token));
        expect(logoutState())->toEqual($before);
        $this->travel(1)->second();
        expectActiveLogin($user, $token);

        $failure = $throw ? 'Ausnahme' : 'Abbruch ohne Ausnahme';
        $this->assertSame(500, $response->status(), "$failure beim Speichern. Antwort: ".$response->getContent());
        $response->assertExactJsonStructure(['message']);
        expect($response->json('message'))->toBeString()
            ->toMatch('/Fehler|Störung/iu')
            ->toMatch('/nicht sicher|unklar|ungewiss/iu')
            ->toMatch('/ausgeführt|durchgeführt|verarbeitet/iu')
            ->toMatch('/später/iu')
            ->toMatch('/versuchen|wiederholen/iu')
            ->not->toContain($user->name, $user->email, $token)
            ->not->toMatch('/abgemeldet|Anmeldung.*beendet/iu');
    }
});

test('S1 / 2c: Nur der mitgeschickte Schlüssel verliert in allen Fenstern seine Gültigkeit', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $first = loginForLogout($user);
    $current = loginForLogout($user);
    $last = loginForLogout($user);
    $foreign = loginForLogout($other);
    $this->travel(1)->hour();

    expectActiveLogin($user, $current);
    successfulLogout($current);
    $this->travel(1)->second();
    expectLoginRequired(getJson('/api/user', bearerHeaders($current)));
    expectActiveLogin($user, $first);
    expectActiveLogin($user, $last);
    expectActiveLogin($other, $foreign);
});

test('S1 / 2g: Ein Angemeldet-bleiben-Cookie gewährt keinen Zugriff und verdrängt keinen Schlüssel', function () {
    $token = loginForLogout(User::factory()->create());
    $other = User::factory()->create();
    $foreign = loginForLogout($other);

    $web = Auth::guard('web');
    $web->login($other, remember: true);
    $cookie = Cookie::queued($web->getRecallerName());
    session()->flush();
    // Die API entschlüsselt keine Cookies. Der Guard muss den Originalwert erhalten.
    $this->withCredentials()->withUnencryptedCookie($cookie->getName(), $cookie->getValue());

    foreach ([null, 'ungueltig'] as $invalid) {
        expectLoginRequired(getJson('/api/user', bearerHeaders($invalid)));
        expect(request()->cookie($cookie->getName()))->toBe($cookie->getValue());
        rejectedLogout($invalid);
        expect(request()->cookie($cookie->getName()))->toBe($cookie->getValue());
    }

    successfulLogout($token);
    expect(request()->cookie($cookie->getName()))->toBe($cookie->getValue());
    $this->travel(1)->second();
    expectLoginRequired(getJson('/api/user', bearerHeaders($token)));
    expectActiveLogin($other, $foreign);
});

test('S1 / 3a: Nach verlorener Bestätigung ändert ein zweites Abmelden nichts', function () {
    $token = loginForLogout(User::factory()->create());
    successfulLogout($token);

    $this->travel(1)->second();
    rejectedLogout($token);
});

test('S1 / 3b: Die Bestätigung gilt nur für dieses Gerät und nennt weder Arbeit noch Schlüssel', function () {
    $user = User::factory()->create();
    $here = loginForLogout($user);
    $elsewhere = loginForLogout($user);

    $message = successfulLogout($here);
    expect($message)->not->toContain($elsewhere, $user->name, $user->email)
        ->not->toMatch('/gespeichert|abgegeben|eingereicht|Antrag|Stellungnahme/iu');
    $this->travel(1)->second();
    expectActiveLogin($user, $elsewhere);
});

test('S1 / Vorgabe: Ohne Schlüssel oder mit falschem Schlüssel bleibt die Anmeldung unverändert', function () {
    $user = User::factory()->create();
    $token = loginForLogout($user);

    rejectedLogout(null);
    rejectedLogout('ungueltig');
    rejectedLogout($token.'x');
    expectActiveLogin($user, $token);
});
