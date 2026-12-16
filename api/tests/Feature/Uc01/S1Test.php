<?php

namespace Tests\Feature\Uc01;

use App\Enums\Role;
use App\Models\SpecialistOffice;
use App\Models\User;
use Database\Seeders\TestAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\PersonalAccessToken;

use function Pest\Laravel\post;
use function Pest\Laravel\postJson;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->freezeSecond();
});

function loginRows(string $table): array
{
    return DB::table($table)->orderBy('id')->get()->map(fn ($row) => (array) $row)->all();
}

function successfulLogin(User $user, string $password, ?string $email = null, array $extra = []): string
{
    $accounts = loginRows('users');
    $offices = loginRows('specialist_offices');
    $office = $user->role === Role::Fachstelle ? $user->specialistOffice->name : null;

    $response = postJson('/api/logins', [
        'email' => $email ?? $user->email,
        'password' => $password,
        ...$extra,
    ])->assertCreated();
    $token = $response->json('data.token');
    expect($token)->toBeString()->not->toBeEmpty();

    $response->assertExactJson(['data' => [
        'token' => $token,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->role->value,
        'specialist_office' => $office,
        'valid_hours_without_use' => 12,
    ]]);

    $login = PersonalAccessToken::findToken($token);
    expect($login)->not->toBeNull()
        ->and($login->tokenable->is($user))->toBeTrue()
        ->and($login->created_at->equalTo(now()))->toBeTrue()
        ->and(loginRows('users'))->toBe($accounts)
        ->and(loginRows('specialist_offices'))->toBe($offices);

    return $token;
}

function rejectedLogin(array $input, int $status, string $code, array $details = []): TestResponse
{
    $accounts = loginRows('users');
    $offices = loginRows('specialist_offices');
    $logins = loginRows('personal_access_tokens');

    // Auch ohne Accept-Header muss die Ablehnung als JSON kommen.
    $response = post('/api/logins', $input)->assertStatus($status)->assertHeader('Content-Type', 'application/json');
    $message = $response->json('message');
    expect($message)->toBeString()->not->toBeEmpty();
    if ($code === 'invalid_input') {
        $details['errors'] = $response->json('errors');
    }
    $response->assertExactJson(['message' => $message, 'code' => $code, ...$details]);

    expect(loginRows('users'))->toBe($accounts)
        ->and(loginRows('specialist_offices'))->toBe($offices)
        ->and(loginRows('personal_access_tokens'))->toBe($logins);

    return $response;
}

function expectContacts(string $message): void
{
    expect($message)->toContain('Mitarbeiter', 'Administration', 'administration@landratsamt.example',
        'Entwurfsverfasser', 'Bauaufsicht', 'bauaufsicht@landratsamt.example');
}

function wrongPassword(string $email, string $password = 'falsche-eingabe'): array
{
    $response = rejectedLogin(compact('email', 'password'), 401, 'invalid_credentials');
    $message = $response->json('message');
    expect($message)->toContain('E-Mail', 'Passwort', 'Beteiligt', 'eigene')
        ->toMatch('/nicht|falsch|ungültig/iu')
        ->not->toContain($password);
    expectContacts($message);

    return $response->json();
}

function waitForLogin(string $email, string $password, int $seconds): array
{
    $response = rejectedLogin(compact('email', 'password'), 429, 'too_many_attempts', [
        'retry_after_seconds' => $seconds,
    ]);
    expect($response->json('message'))->toMatch('/zu viele/iu')->toMatch('/richtig\w* Passwort/iu')->toMatch('/nicht/iu');

    return $response->json();
}

test('S1: Bauaufsicht erhält die Rolle ihres Kontos', function () {
    $this->seed();
    $this->assertDatabaseCount('users', 7);
    expect(User::where('is_locked', true)->count())->toBe(0);
    foreach (User::all() as $account) {
        expect($account->email)->toEndWith('.example');
        if ($account->role !== Role::Fachstelle) {
            expect($account->specialist_office_id)->toBeNull();
        }
    }

    $user = User::where('role', 'Bauaufsicht')->sole();
    successfulLogin($user, TestAccountSeeder::PASSWORD, extra: [
        'role' => 'Fachstelle',
        'specialist_office' => 'Brandschutz',
    ]);
    $this->assertDatabaseCount('personal_access_tokens', 1);
});

test('S1: Beide Testkonten der Entwurfsverfasser erhalten eigene Anmeldungen', function () {
    $this->seed();
    $users = User::where('role', 'Entwurfsverfasser')->get();
    expect($users)->toHaveCount(2);
    foreach ($users as $user) {
        successfulLogin($user, TestAccountSeeder::PASSWORD);
    }
    $this->assertDatabaseCount('personal_access_tokens', 2);
});

test('S1 / BR-004: Fachstelle erhält die eigene Fachstelle', function () {
    $this->seed();
    $offices = ['Brandschutz', 'Naturschutz', 'Standsicherheit'];
    expect(SpecialistOffice::orderBy('name')->pluck('name')->all())->toBe($offices);
    foreach ($offices as $name) {
        $user = User::where('role', 'Fachstelle')->whereRelation('specialistOffice', 'name', $name)->sole();
        successfulLogin($user, TestAccountSeeder::PASSWORD);
    }
    $this->assertDatabaseCount('personal_access_tokens', 3);
});

test('S1 / BR-017: Administration verliert nur eigene abgelaufene Anmeldungen', function () {
    $this->seed();
    $user = User::where('role', 'Administration')->sole();
    $other = User::where('role', 'Bauaufsicht')->sole();
    $this->travel(-13)->hours();
    $foreign = $other->createToken('alt')->accessToken;
    $used = $user->createToken('benutzt')->accessToken;
    $used->last_used_at = now()->addHour();
    $used->save();
    $active = $user->createToken('aktiv')->accessToken;
    $active->last_used_at = now()->addHour()->addSecond();
    $active->save();
    $this->travel(1)->hours();
    $unused = $user->createToken('unbenutzt')->accessToken;
    $this->travel(12)->hours();

    successfulLogin($user, TestAccountSeeder::PASSWORD);
    $this->assertModelMissing($used);
    $this->assertModelMissing($unused);
    $this->assertModelExists($foreign);
    $this->assertModelExists($active);
    $this->assertDatabaseCount('personal_access_tokens', 3);
});

test('S1 / 1a: Alle fehlenden oder ungültigen Angaben erscheinen zusammen', function () {
    $user = User::factory()->create();
    $user->createToken('bestehend');
    for ($i = 0; $i < 4; $i++) {
        wrongPassword($user->email);
    }
    foreach ([
        [[], ['email', 'password']],
        [['email' => '  ', 'password' => ''], ['email', 'password']],
        [['email' => 'keine-adresse'], ['email', 'password']],
        [['email' => $user->email, 'password' => ''], ['password']],
        [['email' => 'keine-adresse', 'password' => 'vertraulich'], ['email']],
    ] as [$input, $fields]) {
        $response = rejectedLogin($input, 422, 'invalid_input');
        $errors = $response->json('errors');
        expect(array_keys($errors))->toEqualCanonicalizing($fields)
            ->and($response->getContent())->not->toContain('vertraulich');
        foreach ($fields as $field) {
            $text = implode(' ', (array) $errors[$field]);
            expect($text)->toContain($field === 'email' ? 'E-Mail' : 'Passwort')
                ->toMatch(($input[$field] ?? '') === 'keine-adresse' ? '/gültig|Form|korrekt/iu' : '/fehl|erforderlich|angeben/iu');
        }
    }
    wrongPassword($user->email);
    rejectedLogin(['email' => $user->email], 422, 'invalid_input')->assertJsonValidationErrors('password');
});

test('S1 / BR-007 / 1b: Leerzeichen und Großschreibung ändern die E-Mail-Adresse nicht', function () {
    $user = User::factory()->create(['email' => 'name@test.example', 'password' => ' mit Rand ']);
    successfulLogin($user, ' mit Rand ', '  NAME@Test.Example  ');
    $this->assertDatabaseCount('personal_access_tokens', 1);
});

test('S1 / BR-013 / 2a: Auch ohne Konto zählen falsche Versuche', function () {
    User::factory()->create()->createToken('bestehend');
    for ($i = 0; $i < 5; $i++) {
        wrongPassword('unbekannt@test.example');
    }
    waitForLogin('unbekannt@test.example', 'falsch', 900);
});

test('S1 / BR-013 / 2b: Ein falsches Passwort führt unabhängig vom Kontostatus zur gleichen Ablehnung', function () {
    $expected = wrongPassword('unbekannt@test.example');
    foreach ([[], ['is_locked' => true], ['role' => null]] as $attributes) {
        $user = User::factory()->create($attributes);
        $user->createToken('bestehend');
        expect(wrongPassword($user->email, ' password'))->toBe($expected)
            ->and(wrongPassword($user->email, 'password '))->toBe($expected);
    }

    $password = str_repeat('a', 72);
    $user = User::factory()->create(['password' => $password]);
    expect(wrongPassword($user->email, $password.' '))->toBe($expected);
});

test('S1 / BR-009 / 2d: Sperre geht vor fehlender Rolle und richtige Passwörter setzen den Zähler zurück', function () {
    foreach ([Role::Bauaufsicht, null] as $role) {
        $user = User::factory()->create(['is_locked' => true, 'role' => $role]);
        $user->createToken('bestehend');
        for ($i = 0; $i < 4; $i++) {
            wrongPassword($user->email);
        }
        $response = rejectedLogin(['email' => $user->email, 'password' => 'password'], 403, 'account_locked');
        expect($response->json('message'))->toMatch('/gesperrt/iu');
        expectContacts($response->json('message'));
        wrongPassword($user->email);
        wrongPassword($user->email);
    }
});

test('S1 / BR-010 / 2e: Fünf Fehlversuche sperren nur diese Adresse ab dem sechsten Versuch', function () {
    $user = User::factory()->create();
    $user->createToken('bestehend');
    wrongPassword($user->email);
    $this->travel(15)->minutes();

    // BR-011: Die Pause seit dem letzten Fehlversuch entscheidet.
    for ($i = 0; $i < 5; $i++) {
        if ($i > 0) {
            $this->travel(5)->minutes();
        }
        wrongPassword($i % 2 ? ' '.strtoupper($user->email).' ' : $user->email);
    }
    waitForLogin($user->email, 'falsch', 900);
    wrongPassword('andere@test.example');
    $this->travel(899)->seconds();
    waitForLogin($user->email, 'falsch', 1);
    $this->travel(1)->second();
    wrongPassword($user->email);
});

test('S1 / BR-013 / 2f: Mit und ohne Konto ist die Ablehnung identisch', function () {
    $user = User::factory()->create();
    $user->createToken('bestehend');
    $known = wrongPassword($user->email);
    expect(wrongPassword('unbekannt@test.example'))->toBe($known);
});

test('S1 / BR-010 / 2h: Das richtige Passwort gilt erst nach genau 15 Minuten wieder', function () {
    $user = User::factory()->create();
    for ($i = 0; $i < 5; $i++) {
        wrongPassword($user->email);
    }
    $this->travel(899)->seconds();
    $expected = waitForLogin($user->email, 'falsch', 1);
    expect(waitForLogin($user->email, 'password', 1))->toBe($expected);
    $this->travel(1)->second();
    successfulLogin($user, 'password');
    $this->assertDatabaseCount('personal_access_tokens', 1);
});

test('S1 / BR-003 / 3a: Fehlende Rolle oder Fachstelle verhindert die Anmeldung und setzt den Zähler zurück', function () {
    foreach ([null, Role::Fachstelle] as $role) {
        $user = User::factory()->create(['role' => $role]);
        $user->createToken('bestehend');
        for ($i = 0; $i < 4; $i++) {
            wrongPassword($user->email);
        }
        $response = rejectedLogin(['email' => $user->email, 'password' => 'password'], 403, 'account_incomplete');
        expect($response->json('message'))->toMatch('/nicht vollständig|unvollständig/iu');
        expectContacts($response->json('message'));
        wrongPassword($user->email);
        wrongPassword($user->email);
    }
});

test('S1 / BR-014 / 4a: Eine weitere Anmeldung lässt die erste bestehen und setzt den Zähler zurück', function () {
    $user = User::factory()->create();
    $first = successfulLogin($user, 'password');
    for ($i = 0; $i < 4; $i++) {
        wrongPassword($user->email);
    }
    $second = successfulLogin($user, 'password');
    expect($second)->not->toBe($first)
        ->and(PersonalAccessToken::findToken($first)->tokenable->is($user))->toBeTrue();
    $this->assertDatabaseCount('personal_access_tokens', 2);
    wrongPassword($user->email);
    wrongPassword($user->email);
});
