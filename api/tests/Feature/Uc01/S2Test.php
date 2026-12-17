<?php

namespace Tests\Feature\Uc01;

use App\Enums\Role;
use App\Models\SpecialistOffice;
use App\Models\User;
use Database\Seeders\TestAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->freezeSecond();
    $this->seed();
});

function accountToken(User $user): string
{
    return postJson('/api/logins', [
        'email' => $user->email,
        'password' => TestAccountSeeder::PASSWORD,
    ])->assertCreated()->json('data.token');
}

function accountState(?int $usedLogin = null): array
{
    $state = [];
    foreach (['users', 'specialist_offices', 'personal_access_tokens'] as $table) {
        $state[$table] = DB::table($table)->orderBy('id')->get()->keyBy('id')
            ->map(fn ($row) => (array) $row)->all();
    }

    if ($usedLogin !== null) {
        unset($state['personal_access_tokens'][$usedLogin]['updated_at']);
    }

    return $state;
}

function checkAccount(User $user, string $token, ?string $office = null, int $hours = 12): void
{
    $id = PersonalAccessToken::findToken($token)->id;
    $expected = accountState($id);
    $expected['personal_access_tokens'][$id]['last_used_at'] = now()->toDateTimeString();

    // Jeder HTTP-Aufruf muss das Konto neu aus dem Nachweis ermitteln.
    Auth::forgetGuards();
    get('/api/user', ['Authorization' => 'Bearer '.$token])
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json')
        ->assertExactJson(['data' => [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'specialist_office' => $office,
            'valid_hours_without_use' => $hours,
        ]]);

    expect(accountState($id))->toBe($expected);
}

function rejectedAccount(?string $token = null): string
{
    $before = accountState();
    Auth::forgetGuards();
    $headers = $token === null ? [] : ['Authorization' => 'Bearer '.$token];
    $response = get('/api/user', $headers)
        ->assertUnauthorized()
        ->assertHeader('Content-Type', 'application/json');

    $message = $response->json('message');
    $response->assertExactJson(['message' => $message, 'code' => 'unauthenticated']);
    expect($message)->toMatch('/nicht angemeldet/iu')
        ->toMatch('/nicht ausgeführt/iu')
        ->toMatch('/nichts gespeichert/iu')
        ->toMatch('/\b(neu|erneut) an(melden|zumelden)?\b/iu')
        ->not->toContain(TestAccountSeeder::PASSWORD);
    if ($token !== null) {
        expect($message)->not->toContain($token);
    }
    expect(accountState())->toBe($before);

    return $message;
}

test('S2 / BR-001: Bauaufsicht sieht ihr Konto ohne Nachweis in der Antwort', function () {
    $user = User::where('role', 'Bauaufsicht')->sole();
    $token = accountToken($user);
    $this->travel(1)->minute();
    checkAccount($user, $token);
});

test('S2 / BR-001: Entwurfsverfasser sehen jeweils nur ihr eigenes Konto', function () {
    $users = User::where('role', 'Entwurfsverfasser')->get();
    expect($users)->toHaveCount(2);
    $tokens = $users->map(fn (User $user) => accountToken($user));
    foreach ($users as $index => $user) {
        $this->travel(1)->minute();
        checkAccount($user, $tokens[$index]);
    }
});

test('S2 / BR-008: Fachstelle sieht ihre eigene Fachstelle', function () {
    foreach (['Brandschutz', 'Standsicherheit', 'Naturschutz'] as $office) {
        $user = User::where('role', 'Fachstelle')->whereRelation('specialistOffice', 'name', $office)->sole();
        checkAccount($user, accountToken($user), $office);
    }
});

test('S2 / BR-012: Administration sieht die eingestellte Dauer ohne Nutzung', function () {
    config(['beteiligt.login.idle_hours' => 3]);
    $user = User::where('role', 'Administration')->sole();
    checkAccount($user, accountToken($user), hours: 3);
});

test('S2 / BR-001 / 5a: Ohne Nachweis wird der Aufruf abgelehnt', function () {
    accountToken(User::where('role', 'Bauaufsicht')->sole());
    rejectedAccount();
});

test('S2 / BR-001 / 6a: Ein unbekannter Nachweis führt zur gleichen Ablehnung wie ein fehlender', function () {
    $token = accountToken(User::where('role', 'Bauaufsicht')->sole());
    $expected = rejectedAccount();
    expect(rejectedAccount($token.'x'))->toBe($expected)
        ->and(rejectedAccount('unbekannt'))->toBe($expected);
});

test('S2 / BR-012 / 6c: Genau zwölf Stunden nach Anmeldung oder letzter Nutzung endet die Anmeldung', function () {
    $user = User::where('role', 'Bauaufsicht')->sole();
    $unused = accountToken($user);
    $used = accountToken($user);
    $expected = rejectedAccount();

    $this->travel(12 * 3600 - 1)->seconds();
    checkAccount($user, $used);
    $this->travel(1)->second();
    expect(rejectedAccount($unused))->toBe($expected);
    checkAccount($user, $used);
    $this->travel(12)->hours();
    expect(rejectedAccount($used))->toBe($expected);

    config(['beteiligt.login.idle_hours' => 3]);
    $token = accountToken($user);
    $this->travel(3)->hours();
    expect(rejectedAccount($token))->toBe($expected);
});

test('S2 / BR-009 / 6d: Eine Kontosperre greift schon beim nächsten Aufruf', function () {
    $user = User::where('role', 'Administration')->sole();
    $token = accountToken($user);
    $expected = rejectedAccount();
    checkAccount($user, $token);
    $user->is_locked = true;
    $user->save();
    $this->travel(1)->second();
    expect(rejectedAccount($token))->toBe($expected);
});

test('S2 / BR-008 / 6e: Rollen- und Fachstellenwechsel sind ohne erneute Anmeldung sichtbar', function () {
    $user = User::where('role', 'Bauaufsicht')->sole();
    $token = accountToken($user);
    checkAccount($user, $token);

    $user->role = Role::Fachstelle;
    foreach (['Brandschutz', 'Naturschutz'] as $office) {
        $user->specialistOffice()->associate(SpecialistOffice::where('name', $office)->sole());
        $user->save();
        $this->travel(1)->second();
        checkAccount($user, $token, $office);
    }
});
