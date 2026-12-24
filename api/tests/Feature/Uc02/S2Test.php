<?php

namespace Tests\Feature\Uc02;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Testing\TestResponse;
use PDOException;

use function Pest\Laravel\postJson;

beforeEach(function () {
    $this->freezeSecond();
    $this->seed();
    $admin = User::where('role', 'Administration')->sole();
    $this->adminToken = postJson('/api/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertOk()->json('data.token');
});

function passwordInput(string $email = 'neu@example.com', string $password = 'Mein erstes Passwort'): array
{
    Auth::forgetGuards();
    postJson('/api/users', ['name' => 'René Weiß', 'email' => $email, 'role' => 'Sachbearbeiter'], [
        'Authorization' => 'Bearer '.test()->adminToken,
    ])->assertCreated();

    // Ab hier ruft der eingeladene Benutzer die API ohne die Anmeldung der Administration auf.
    Auth::forgetGuards();
    Auth::shouldUse('web');
    $mail = Mail::getSymfonyTransport()->messages()->last()->getOriginalMessage();
    expect($mail->getTo()[0]->getAddress())->toBe($email);
    $hash = DB::table('password_reset_tokens')->where('email', $email)->sole()->token;
    $lines = preg_split('/\R/u', $mail->getTextBody());
    $keys = array_filter($lines, fn ($line) => preg_match('/^\S+$/u', $line) && Hash::check($line, $hash));
    expect($keys)->not->toBeEmpty();

    return ['email' => $email, 'token' => reset($keys), 'password' => $password];
}

function passwordState(): array
{
    return [
        'users' => DB::table('users')->get()->keyBy('email')->all(),
        'invitations' => DB::table('password_reset_tokens')->get()->keyBy('email')->all(),
        'logins' => DB::table('personal_access_tokens')->orderBy('id')->get()->all(),
        'sent' => Mail::getSymfonyTransport()->messages()->count(),
    ];
}

function expectPasswordSaved(array $input, array $before, array $after): void
{
    $email = $input['email'];
    $user = $after['users'][$email];
    expect(Hash::check($input['password'], $user->password))->toBeTrue()
        ->and($user->first_password_set_at)->toBe(now()->toDateTimeString());

    foreach ([$before['users'][$email], $user] as $account) {
        unset($account->password, $account->first_password_set_at, $account->updated_at);
    }
    expect($after)->toEqual($before);
}

function successfulPassword(array $input): void
{
    $before = passwordState();
    $response = postJson('/api/password', $input)->assertOk()->assertExactJsonStructure(['message']);
    expect($response->json('message'))->toContain($input['email'])
        ->toMatch('/Passwort.*(gilt|gültig|gesetzt)/iu')
        ->toMatch('/nicht angemeldet/iu')
        ->toMatch('/anmelden|melden .*an/iu')
        ->not->toContain($input['token'])->not->toContain($input['password']);

    unset($before['invitations'][$input['email']]);
    expectPasswordSaved($input, $before, passwordState());
}

function rejectedPassword(array $input, int $minimumMicros = 0): TestResponse
{
    $before = passwordState();
    $start = hrtime(true);
    $response = postJson('/api/password', $input);
    $elapsedMicros = (hrtime(true) - $start) / 1000;
    $response->assertUnprocessable();
    expect(passwordState())->toEqual($before);
    if ($minimumMicros > 0) {
        expect($elapsedMicros)->toBeGreaterThanOrEqual($minimumMicros);
    }

    return $response;
}

function invalidInvitation(array $input, int $minimumMicros = 0): array
{
    $response = rejectedPassword($input, $minimumMicros)->assertExactJsonStructure(['message']);
    expect($response->json('message'))->toContain(config('auth.admin_email'))
        ->toMatch('/kein Passwort|Passwort.*nicht setzen/iu')
        ->toMatch('/abgelaufen/iu')->toMatch('/ersetzt/iu')->toMatch('/benutzt|verbraucht/iu')
        ->toMatch('/(un|nicht )vollständig/iu')->toMatch('/E-Mail-Adresse.*(passt nicht|nicht stimmt)/iu')
        ->toMatch('/Passwort.*gesetzt.*(anmelden|melden .*an)/iu')
        ->toMatch('/Administration.*neue Einladung|neue Einladung.*Administration/iu')
        ->toMatch('/(anderes|anderer|fremd).*Passwort.*sofort/iu');

    return $response->json();
}

function expectPasswordError(array $input, string $reason, int $minimum = 12): void
{
    $response = rejectedPassword($input)
        ->assertExactJsonStructure(['message', 'errors' => ['password']])
        ->assertJsonValidationErrors('password');
    foreach ([$response->json('message'), $response->json('errors.password.0')] as $message) {
        expect($message)->toMatch($reason)
            ->toMatch("/mindestens $minimum Zeichen/iu")
            ->toMatch('/Einladung.*(nicht verbraucht|weiter.*gültig|gilt weiter)/iu');
        if (isset($input['token'])) {
            expect($message)->not->toContain($input['token']);
        }
    }
}

test('S2: Das erste Passwort gilt unverändert und die Einladung endet ohne Anmeldung', function () {
    // Genau zwölf Zeichen einschließlich der Leerzeichen an beiden Rändern.
    $input = passwordInput(password: ' äöüß🌻ABCDE ');
    $this->travel(3)->minutes();
    successfulPassword($input);
    postJson('/api/login', ['email' => $input['email'], 'password' => $input['password']])
        ->assertOk()->assertJsonPath('data.role', 'Sachbearbeiter');
});

test('S2 / 2e: Ein Datenbankfehler ergibt 500 und ein Protokoll ohne Kontodaten oder Schlüssel', function () {
    $input = passwordInput();
    $file = tmpfile();
    $path = stream_get_meta_data($file)['uri'];
    config([
        'logging.default' => 'test',
        'logging.channels.test' => ['driver' => 'single', 'path' => $path],
    ]);
    $before = passwordState();
    $user = $before['users'][$input['email']];
    $private = [$user->name, $user->email, $user->password, $input['password'], $input['token']];
    User::updating(function (User $user) use (&$hash) {
        $hash = $user->password;
    });
    DB::connection()->beforeExecuting(function ($sql) use (&$failure, &$hash, $private) {
        if (($failure === 'update' && str_starts_with($sql, 'update') && str_contains($sql, 'users'))
            || ($failure === 'delete' && str_starts_with($sql, 'delete') && str_contains($sql, 'password_reset_tokens'))) {
            throw new PDOException(implode(' ', [...$private, $hash]));
        }
    });

    $offset = 0;
    foreach (['update', 'delete'] as $failure) {
        $response = postJson('/api/password', $input)
            ->assertInternalServerError()->assertExactJsonStructure(['message']);
        $log = file_get_contents($path, offset: $offset);
        $offset += strlen($log);
        expect($response->json('message'))->toMatch('/Fehler|Störung/iu')
            ->toMatch('/nicht sicher|unklar|ungewiss/iu')
            ->not->toMatch('/nichts gespeichert|nichts geändert/iu');
        expect($log)->toMatch('/\d{4}-\d\d-\d\d \d\d:\d\d:\d\d/')
            ->toMatch('/PDOException|QueryException/')->toMatch('/\.php:\d+/');
        expect($hash)->toBeString()->not->toBeEmpty();
        foreach ([...$private, $hash] as $value) {
            expect($log)->not->toContain($value);
            expect($response->json('message'))->not->toContain($value);
        }

        // O10: Scheitert erst das Löschen, kann das Passwort schon gelten.
        $after = passwordState();
        if ($failure === 'delete' && $after['users'][$user->email]->password !== $user->password) {
            expectPasswordSaved($input, $before, $after);
        } else {
            expect($after)->toEqual($before);
        }
    }

    $failure = null;
    $this->travel(1)->minute();
    successfulPassword(['password' => 'Noch ein Versuch'] + $input);
});

test('S2 / 4a: Die Einladung gilt bis zum Ende, nach Ablauf oder Ersatz kommt dieselbe Ablehnung', function () {
    config(['auth.admin_email' => 'hilfe@example.com']);
    $onTime = passwordInput();
    $late = passwordInput('spaet@example.com');
    $replaced = passwordInput('ersetzt@example.com');
    $this->travel(1)->hour();
    $shortened = passwordInput('kuerzer@example.com');

    // S3 ist noch offen. Für die Ausgangslage wird nur der alte Schlüssel ersetzt.
    Password::broker('invitations')->createToken(User::where('email', $replaced['email'])->sole());
    $invalid = invalidInvitation($replaced);
    $end = Carbon::parse(DB::table('password_reset_tokens')->where('email', $onTime['email'])->sole()->created_at)
        ->addDays(7);
    $this->travelTo($end);
    successfulPassword($onTime);
    $this->travel(1)->second();
    expect(invalidInvitation($late))->toBe($invalid);

    // Die eine Stunde später versandte Einladung wäre mit sieben Tagen noch gültig.
    config(['auth.passwords.invitations.expire' => 1440]);
    Password::clearResolvedInstance('auth.password');
    app()->forgetInstance('auth.password');
    expect(invalidInvitation($shortened))->toBe($invalid);
});

test('S2 / 4b: Die eingestellte Mindestlänge wird vor der Einladung geprüft', function () {
    $input = passwordInput(password: str_repeat('ä', 11));
    expectPasswordError($input, '/kurz|mindestens/iu');
    config(['auth.password_min_length' => 15]);
    $input['password'] = str_repeat('ä', 14);
    expectPasswordError($input, '/kurz|mindestens/iu', 15);
    expectPasswordError(['token' => 'falsch'] + $input, '/kurz|mindestens/iu', 15);
    $input['password'] .= 'ä';
    successfulPassword($input);
});

test('S2 / 4c: Die Ziffernfolge 12345678 scheitert nur an der Länge', function () {
    $input = passwordInput(password: '12345678');
    expectPasswordError($input, '/kurz|mindestens/iu');
    config(['auth.password_min_length' => 8]);
    successfulPassword($input);
});

test('S2 / 4f: Mit und ohne Konto gelten dieselbe Ablehnung und dieselbe Mindestdauer', function () {
    $input = passwordInput();
    $minimum = config('auth.timebox_duration');
    $wrong = ['token' => passwordInput('andere@example.com')['token']] + $input;
    $invalid = invalidInvitation($wrong, $minimum);
    foreach (['unbekannt@example.com', 'teamleiter@example.com'] as $email) {
        expect(invalidInvitation(['email' => $email] + $wrong, $minimum))->toBe($invalid);
    }
    expect($invalid['message'])->not->toContain($input['email'])->not->toContain($wrong['token'])
        ->not->toContain($input['password']);
});

test('S2 / 4h: Fehlende oder falsche Angaben verbrauchen die Einladung nicht, das Passwort geht vor', function () {
    $input = passwordInput();
    $invalid = invalidInvitation(['token' => 'falsch'] + $input);
    foreach (['email', 'token'] as $field) {
        $missing = $input;
        unset($missing[$field]);
        expect(invalidInvitation($missing))->toBe($invalid);
        foreach ([null, '', 42, [$input[$field]]] as $value) {
            expect(invalidInvitation([$field => $value] + $input))->toBe($invalid);
        }
    }
    $missing = '/fehl|erforderlich/iu';
    $string = '/Zeichenkette|Text/iu';
    expectPasswordError([], $missing);
    expectPasswordError(['email' => $input['email'], 'token' => $input['token']], $missing);
    expectPasswordError(['password' => 42], $string);
    expectPasswordError(['password' => ['Text']] + $input, $string);
    foreach ([null, '', str_repeat(' ', 12)] as $blank) {
        expectPasswordError(['password' => $blank] + $input, $missing);
    }
    successfulPassword($input);

    // Zwölf geschützte Leerzeichen bilden ebenfalls ein Passwort nur aus Leerzeichen.
    expectPasswordError(passwordInput('leer@example.com', str_repeat("\u{00a0}", 12)), $missing);
});

test('S2 / 5a: Beim zweiten Versuch mit derselben Einladung gilt das erste Passwort weiter', function () {
    $input = passwordInput();
    $invalid = invalidInvitation(['token' => 'falsch'] + $input);
    successfulPassword($input);
    $this->travel(1)->minute();
    expect(invalidInvitation(['password' => 'Ein anderes Passwort'] + $input))->toBe($invalid);
    postJson('/api/login', ['email' => $input['email'], 'password' => $input['password']])->assertOk();
});
