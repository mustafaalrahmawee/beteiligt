<?php

namespace Tests\Feature\Uc01;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\PersonalAccessToken;

use function Pest\Laravel\postJson;

beforeEach(function () {
    $this->freezeSecond();
});

function loginState(): array
{
    return [
        DB::table('users')->orderBy('id')->get()->all(),
        DB::table('personal_access_tokens')->orderBy('id')->get()->all(),
    ];
}

function userWithActiveLogin(string $email = 'rene@example.com'): User
{
    $user = User::factory()->create(['email' => $email]);
    $user->createToken('laufende Anmeldung', expiresAt: now()->addHour());
    test()->travel(1)->minute();

    return $user;
}

function successfulLogin(User $user, string $email, int $minutes = 600): void
{
    [$users, $tokens] = loginState();
    $end = now()->addMinutes($minutes);

    $response = postJson('/api/login', ['email' => $email, 'password' => 'password'])
        ->assertOk()
        ->assertExactJsonStructure(['data' => ['name', 'role', 'token', 'expires_at']])
        ->assertJsonPath('data.name', $user->name)
        ->assertJsonPath('data.role', $user->role->value);

    $expiresAt = $response->json('data.expires_at');
    expect($expiresAt)->toBeString();
    expect(date_parse($expiresAt))->toHaveKey('zone_type');
    expect(Carbon::parse($expiresAt)->equalTo($end))->toBeTrue();

    $token = $response->json('data.token');
    expect($token)->toBeString()->not->toBeEmpty();
    $login = PersonalAccessToken::findToken($token);
    expect($login)->not->toBeNull();
    expect($login->tokenable->is($user))->toBeTrue()
        ->and($login->created_at->equalTo(now()))->toBeTrue()
        ->and($login->expires_at->equalTo($end))->toBeTrue();

    [$currentUsers, $currentTokens] = loginState();
    expect(array_pop($currentTokens)->id)->toBe($login->id);
    expect($currentUsers)->toEqual($users)
        ->and($currentTokens)->toEqual($tokens);
}

function rejectedLogin(array $input, int $status, int $minimumMs = 0): TestResponse
{
    $before = loginState();
    $start = hrtime(true);
    $response = postJson('/api/login', $input);
    $elapsedMs = (hrtime(true) - $start) / 1_000_000;

    $response->assertStatus($status)
        ->assertExactJsonStructure($status === 422 ? ['message', 'errors'] : ['message']);
    expect($response->json('message'))->toBeString()->not->toBeEmpty();
    expect(loginState())->toEqual($before);
    if ($minimumMs > 0) {
        expect($elapsedMs)->toBeGreaterThanOrEqual($minimumMs);
    }

    return $response;
}

foreach (['Sachbearbeiter', 'Teamleiter', 'Abteilungsleiter', 'Fachstelle', 'Entwurfsverfasser', 'Administration'] as $role) {
    $group = $role === 'Fachstelle' ? 'Fachstellen' : $role;

    test("S1: Anmeldung für $group liefert Namen, Rolle, Zugangsschlüssel und Ende", function () use ($role) {
        $this->seed();
        $this->assertDatabaseCount('users', 6);
        $user = User::where('role', $role)->sole();
        expect($user->role->value)->toBe($role);

        $this->travel(1)->minute();
        successfulLogin($user, $user->email);

        $this->travel(1)->hour();
        config(['auth.login.lifetime' => 90]);
        successfulLogin($user, strtoupper($user->email), 90);
    });
}

test('S1 / 1a: Nach falschem Passwort gelingt die Anmeldung sofort mit dem richtigen', function () {
    $user = userWithActiveLogin();
    $response = rejectedLogin(['email' => $user->email, 'password' => 'falsch'], 401);

    expect($response->json('message'))
        ->toMatch('/nicht angemeldet/iu')
        ->toMatch('/E-Mail.*oder.*Passwort|Passwort.*oder.*E-Mail/iu')
        ->toMatch('/nicht stimmt|falsch|ungültig/iu')
        ->toContain('administration@example.com');

    successfulLogin($user, 'RENÉ@example.com');
});

test('S1 / 1d: Eingabefehler zählen nicht und haben Vorrang vor der Sperre', function () {
    $user = userWithActiveLogin();
    config(['auth.login.max_attempts' => 1]);
    $invalid = [
        [[], ['email' => '/fehl|erforderlich/iu', 'password' => '/fehl|erforderlich/iu']],
        [['email' => $user->email], ['password' => '/fehl|erforderlich/iu']],
        [['password' => 'password'], ['email' => '/fehl|erforderlich/iu']],
        [['email' => 'keine-adresse', 'password' => 'password'], ['email' => '/Form|gültig/iu']],
        [['email' => 42, 'password' => 'password'], ['email' => '/Zeichenkette|Text/iu']],
        [['email' => [$user->email], 'password' => 'password'], ['email' => '/Zeichenkette|Text/iu']],
        [['email' => $user->email, 'password' => 42], ['password' => '/Zeichenkette|Text/iu']],
        [['email' => $user->email, 'password' => ['password']], ['password' => '/Zeichenkette|Text/iu']],
    ];

    foreach ($invalid as [$input, $errors]) {
        $response = rejectedLogin($input, 422)
            ->assertJsonCount(count($errors), 'errors')
            ->assertJsonValidationErrors(array_keys($errors));
        foreach ($errors as $field => $reason) {
            expect($response->json("errors.$field.0"))->toMatch($reason);
        }
    }

    $wrong = ['email' => $user->email, 'password' => 'falsch'];
    rejectedLogin($wrong, 401);
    rejectedLogin($wrong, 429);
    rejectedLogin(['email' => $user->email], 422)->assertJsonValidationErrors('password');
    rejectedLogin(['email' => $user->email, 'password' => 42], 422)->assertJsonValidationErrors('password');
    rejectedLogin($wrong, 429);
});

test('S1 / 2a: Unbekannte Adresse und falsches Passwort führen zur selben Ablehnung und Sperre', function () {
    $user = userWithActiveLogin();
    // Datenbank-Cache wie in .env.example, hier in der Testdatenbank.
    config(['cache.limiter' => 'database', 'auth.login.max_attempts' => 2]);
    $known = ['email' => $user->email, 'password' => 'falsch'];
    $unknown = ['email' => 'unbekannt@example.com', 'password' => 'falsch'];
    $long = ['email' => 'post@'.str_repeat(str_repeat('a', 57).'.', 4).'example.com', 'password' => 'falsch'];

    foreach ([401, 401, 429] as $status) {
        $response = rejectedLogin($known, $status);
        rejectedLogin($unknown, $status)->assertExactJson($response->json());
        rejectedLogin($long, $status)->assertExactJson($response->json());
    }
});

test('S1 / 2b: Sperre zählt je Adresse und Netzadresse, endet automatisch und Erfolg setzt die Zählung zurück', function () {
    $user = userWithActiveLogin();
    config(['cache.limiter' => 'database']);
    $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.1']);
    $correct = ['email' => $user->email, 'password' => 'password'];
    $wrong = ['email' => $user->email, 'password' => 'falsch'];

    rejectedLogin($wrong, 401);
    $this->travel(12)->seconds();
    foreach (['RENÉ@example.com', 'RENE@EXAMPLE.COM', 'rené@example.com', $user->email] as $email) {
        rejectedLogin(['email' => $email, 'password' => 'falsch'], 401);
    }

    $message = rejectedLogin($correct, 429)->json('message');
    expect($message)
        ->toMatch('/zu viele.*Versuch/iu')
        ->toMatch('/wieder|erneut|noch einmal/iu')
        ->toContain('Administration', 'administration@example.com');
    expect(preg_match('/\b(\d+)\s*Sek/iu', $message, $matches))->toBe(1);
    $seconds = (int) $matches[1];
    expect($seconds)->toBeBetween(1, 60 - 12);

    $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.2']);
    successfulLogin($user, $user->email);
    $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.1']);
    rejectedLogin($correct, 429);
    $this->travel($seconds)->seconds();
    successfulLogin($user, $user->email);

    for ($i = 0; $i < 4; $i++) {
        rejectedLogin($wrong, 401);
    }
    successfulLogin($user, 'rené@example.com');
    rejectedLogin($wrong, 401);
    successfulLogin($user, $user->email);

    // Derselbe Akzent kann Teil des Buchstabens sein oder direkt dahinter stehen.
    $other = userWithActiveLogin('фёдор@example.com');
    $variant = "фе\u{0308}дор@example.com";
    successfulLogin($other, $variant);
    foreach ([$other->email, $variant, $other->email, $variant, $other->email] as $email) {
        rejectedLogin(['email' => $email, 'password' => 'falsch'], 401);
    }
    rejectedLogin(['email' => $other->email, 'password' => 'password'], 429);
});

test('S1 / 2c: Beide Ablehnungen haben denselben Text und dauern mindestens eine halbe Sekunde', function () {
    $user = userWithActiveLogin();
    $response = rejectedLogin(['email' => $user->email, 'password' => 'falsch'], 401, 500);
    rejectedLogin(['email' => 'unbekannt@example.com', 'password' => 'falsch'], 401, 500)
        ->assertExactJson($response->json());
});

test('S1 / 2d: Die Ablehnung erklärt den nächsten Versuch und nennt die Administration', function () {
    $user = userWithActiveLogin();
    config(['auth.admin_email' => 'hilfe@example.com']);

    foreach ([$user->email, 'unbekannt@example.com'] as $email) {
        $response = rejectedLogin(['email' => $email, 'password' => 'falsch'], 401);
        expect($response->json('message'))
            ->toMatch('/E-Mail.*oder.*Passwort|Passwort.*oder.*E-Mail/iu')
            ->toMatch('/prüfen|kontrollieren/iu')
            ->toMatch('/noch einmal|erneut|wieder/iu')
            ->toContain('Administration', 'hilfe@example.com')
            ->not->toContain($email, $user->name);
    }
});
