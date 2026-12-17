<?php

namespace Tests\Feature\Uc01;

use App\Models\User;
use Database\Seeders\TestAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\PersonalAccessToken;

use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->freezeSecond();
    $this->seed();
});

function loginForLogout(User $user): string
{
    return postJson('/api/logins', [
        'email' => $user->email,
        'password' => TestAccountSeeder::PASSWORD,
    ])->assertCreated()->json('data.token');
}

function logoutState(): array
{
    $state = [];
    foreach (['users', 'specialist_offices', 'personal_access_tokens'] as $table) {
        $state[$table] = DB::table($table)->orderBy('id')->get()->keyBy('id')
            ->map(fn ($row) => (array) $row)->all();
    }

    return $state;
}

function successfulLogout(string $token): void
{
    $expected = logoutState();
    $id = PersonalAccessToken::findToken($token)->id;
    unset($expected['personal_access_tokens'][$id]);

    Auth::forgetGuards();
    $response = delete('/api/logins/current', [], ['Authorization' => 'Bearer '.$token])
        ->assertOk()
        ->assertHeader('Content-Type', 'application/json');

    $message = $response->json('message');
    $response->assertExactJson(['message' => $message]);
    expect($message)->toMatch('/abgemeldet|beendet/iu')
        ->toMatch('/(andere|weitere|übrige)n? Anmeldungen/iu')
        ->toMatch('/\bweiter(hin)?\b|bleiben (gültig|aktiv|bestehen)/iu')
        ->not->toContain($token, TestAccountSeeder::PASSWORD);
    expect(logoutState())->toBe($expected);
}

function missingTokenMessage(): string
{
    Auth::forgetGuards();
    $response = get('/api/user')->assertUnauthorized();
    $message = $response->json('message');
    $response->assertExactJson(['message' => $message, 'code' => 'unauthenticated']);
    expect($message)->toMatch('/^[^.!?]*nicht angemeldet/iu')
        ->toMatch('/nicht ausgeführt/iu')
        ->toMatch('/nichts gespeichert/iu')
        ->toMatch('/\b(neu|erneut) an(melden|zumelden)?\b/iu');

    return $message;
}

function expectEndedLogin(TestResponse $response, string $message, array $before): void
{
    $response->assertUnauthorized()
        ->assertHeader('Content-Type', 'application/json')
        ->assertExactJson(['message' => $message, 'code' => 'unauthenticated']);
    expect(logoutState())->toBe($before);
}

test('S3 / BR-016: Bauaufsicht meldet sich ab', function () {
    successfulLogout(loginForLogout(User::where('role', 'Bauaufsicht')->sole()));
});

test('S3 / BR-016: Entwurfsverfasser melden sich ab', function () {
    $users = User::where('role', 'Entwurfsverfasser')->get();
    expect($users)->toHaveCount(2);
    foreach ($users as $user) {
        successfulLogout(loginForLogout($user));
    }
});

test('S3 / BR-016: Fachstelle meldet sich ab', function () {
    $users = User::where('role', 'Fachstelle')->get();
    expect($users)->toHaveCount(3);
    foreach ($users as $user) {
        successfulLogout(loginForLogout($user));
    }
});

test('S3 / BR-016: Administration meldet sich ab', function () {
    successfulLogout(loginForLogout(User::where('role', 'Administration')->sole()));
});

test('S3 / BR-016 / 6b: Der Nachweis ist unmittelbar nach dem Abmelden ungültig', function () {
    $user = User::where('role', 'Bauaufsicht')->sole();
    $token = loginForLogout($user);
    loginForLogout($user);
    successfulLogout($token);

    $message = missingTokenMessage();
    $before = logoutState();
    Auth::forgetGuards();
    $response = get('/api/user', ['Authorization' => 'Bearer '.$token]);
    expectEndedLogin($response, $message, $before);
});

test('S3 / BR-001 / 7b: Eine gelöschte oder abgelaufene Anmeldung lässt sich nicht erneut beenden', function () {
    $user = User::where('role', 'Administration')->sole();
    $expired = loginForLogout($user);
    $this->travel(1)->hour();
    $deleted = loginForLogout($user);
    loginForLogout($user);
    successfulLogout($deleted);
    $message = missingTokenMessage();

    $this->travel(11)->hours();
    foreach ([$deleted, $expired] as $token) {
        $before = logoutState();
        Auth::forgetGuards();
        $response = delete('/api/logins/current', [], ['Authorization' => 'Bearer '.$token]);
        expectEndedLogin($response, $message, $before);
    }
});

test('S3 / BR-015 / 8a: Alle anderen Anmeldungen bleiben gültig', function () {
    $user = User::where('role', 'Bauaufsicht')->sole();
    $other = User::where('role', 'Administration')->sole();
    $first = loginForLogout($user);
    $current = loginForLogout($user);
    $last = loginForLogout($user);
    $foreign = loginForLogout($other);
    $this->travel(1)->minute();

    successfulLogout($current);

    foreach ([[$first, $user], [$last, $user], [$foreign, $other]] as [$token, $account]) {
        Auth::forgetGuards();
        get('/api/user', ['Authorization' => 'Bearer '.$token])
            ->assertOk()
            ->assertJsonPath('data.email', $account->email);
    }
});
