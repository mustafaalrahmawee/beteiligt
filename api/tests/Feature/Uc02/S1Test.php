<?php

namespace Tests\Feature\Uc02;

use App\Models\User;
use Fiber;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Mockery;
use PDOException;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\Email;

use function Pest\Laravel\postJson;

const NEW_USER = ['name' => 'René Weiß', 'email' => 'rene@example.com', 'role' => 'Sachbearbeiter'];

beforeEach(function () {
    $this->freezeSecond();
    $this->seed();
    $this->admin = User::where('role', 'Administration')->sole();
    $this->token = loginForCreation($this->admin);
    $this->travel(1)->minute();
});

function loginForCreation(User $user): string
{
    Auth::forgetGuards();
    Auth::shouldUse('web');

    return postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
        ->assertOk()->json('data.token');
}

function requestCreation(?string $token, array $input): TestResponse
{
    Auth::forgetGuards();
    $headers = $token === null ? [] : ['Authorization' => "Bearer $token"];

    return postJson('/api/users', $input, $headers);
}

function creationState(): array
{
    return [
        'users' => DB::table('users')->get()->keyBy('email')->all(),
        'invitations' => DB::table('password_reset_tokens')->get()->keyBy('email')->all(),
        'logins' => DB::table('personal_access_tokens')->orderBy('id')->get()->all(),
        'sent' => Mail::getSymfonyTransport()->messages()->count(),
    ];
}

function rejectedCreation(?string $token, array $input, int $status): TestResponse
{
    $before = creationState();
    $response = requestCreation($token, $input)
        ->assertStatus($status)
        ->assertExactJsonStructure($status === 422 ? ['message', 'errors'] : ['message']);
    expect($response->json('message'))->toBeString()->not->toBeEmpty();
    expect(creationState())->toEqual($before);

    return $response;
}

function expectDuplicateAddress(TestResponse $response): void
{
    $response->assertUnprocessable()
        ->assertExactJsonStructure(['message', 'errors' => ['email']])
        ->assertJsonValidationErrors('email');
    foreach ([$response->json('message'), $response->json('errors.email.0')] as $message) {
        expect($message)->toMatch('/schon|bereits/iu')
            ->toMatch('/kein (zweites|weiteres|neues).*angelegt/iu')
            ->toMatch('/(kein|ohne).*Passwort/iu')
            ->toMatch('/neue Einladung|erneut einladen/iu');
    }
}

function invitationKey(Email $mail, string $hash): string
{
    // E4: Der Schlüssel muss sich als ganze Zeile aus der zugestellten Nachricht kopieren lassen.
    $lines = preg_split('/\R/u', $mail->getTextBody());
    $keys = array_filter($lines, fn ($line) => preg_match('/^\S+$/u', $line) && Hash::check($line, $hash));
    expect($keys)->not->toBeEmpty();

    return reset($keys);
}

function expectCreatedAccount(TestResponse $response, array $input, array $before, ?Carbon $startedAt = null): Email
{
    $startedAt ??= now();
    $name = trim($input['name']);
    $email = trim($input['email']);
    $role = $input['role'];
    $response->assertCreated()
        ->assertExactJsonStructure(['data' => ['name', 'email', 'role', 'invitation_expires_at'], 'message'])
        ->assertJsonPath('data.name', $name)
        ->assertJsonPath('data.email', $email)
        ->assertJsonPath('data.role', $role);

    $after = creationState();
    $user = $after['users'][$email];
    $invitation = $after['invitations'][$email];
    unset($after['users'][$email], $after['invitations'][$email]);
    $before['sent']++;
    expect($after)->toEqual($before);
    expect($user->name)->toBe($name)
        ->and($user->role)->toBe($role)
        ->and($user->created_by)->toBe(test()->admin->id)
        ->and($user->created_at)->toBe(now()->toDateTimeString())
        ->and($user->first_password_set_at)->toBeNull()
        ->and($user->last_invited_by)->toBe(test()->admin->id)
        ->and(Hash::isHashed($user->password))->toBeTrue()
        ->and(Hash::check('password', $user->password))->toBeFalse();

    $sent = Mail::getSymfonyTransport()->messages()->last();
    $mail = $sent->getOriginalMessage();
    expect($sent->getEnvelope()->getRecipients())->toHaveCount(1)
        ->and($mail->getTo()[0]->getAddress())->toBe($email);
    $key = invitationKey($mail, $invitation->token);
    $secrets = [$key, $invitation->token, $user->password, $input['password'] ?? null, $input['token'] ?? null];
    foreach (array_filter($secrets) as $secret) {
        expect($response->json('message'))->not->toContain($secret);
        expect($response->json('data.invitation_expires_at'))->not->toContain($secret);
    }

    $actualEnd = Carbon::parse($invitation->created_at)->addMinutes(config('auth.passwords.invitations.expire'));
    $expires = $response->json('data.invitation_expires_at');
    expect(date_parse($expires))->toHaveKey('zone_type');
    $announcedEnd = Carbon::parse($expires);
    // O9: Das genannte Ende darf höchstens um die Dauer dieses Aufrufs früher liegen.
    expect($announcedEnd->diffInSeconds($actualEnd, absolute: false))->toBeBetween(0, $startedAt->diffInSeconds(now()))
        ->and($user->last_invited_at)->not->toBeNull()
        ->and(Carbon::parse($user->last_invited_at))->toBeBetween($startedAt, now());
    $local = $announcedEnd->setTimezone('Europe/Berlin');
    $minimum = config('auth.password_min_length');
    foreach ([$response->json('message'), $mail->getTextBody()] as $text) {
        expect($text)->toContain($email, $local->format('d.m.Y'), $local->format('H:i'))
            ->toMatch('/bis/iu')
            ->toMatch("/mindestens $minimum Zeichen/iu");
    }
    expect($response->json('message'))->toContain($name, $role)
        ->toMatch('/Einladung.*(verschickt|versandt|gesendet)/iu')
        ->not->toMatch('/angekommen|zugestellt|erhalten/iu')
        ->toMatch('/erst.*anmelden.*Passwort|erst.*Passwort.*anmelden/iu');

    return $mail;
}

function createAccount(array $input): Email
{
    $before = creationState();
    $startedAt = now();
    $response = requestCreation(test()->token, $input);

    return expectCreatedAccount($response, $input, $before, $startedAt);
}

test('S1: Die Administration legt ein Konto an und verschickt die erste Einladung', function () {
    $this->assertDatabaseCount('users', 6);
    foreach (User::all() as $example) {
        expect($example->created_by)->toBeNull()
            ->and($example->first_password_set_at)->not->toBeNull()
            ->and($example->last_invited_at)->toBeNull()
            ->and($example->last_invited_by)->toBeNull();
    }

    createAccount(NEW_USER);
    $this->assertDatabaseCount('users', 7);
    $this->assertDatabaseCount('password_reset_tokens', 1);
    expect(Carbon::parse(DB::table('password_reset_tokens')->sole()->created_at)->equalTo(now()))->toBeTrue();
});

test('S1 / 1b: Alle anderen Rollen werden vor der Eingabeprüfung abgewiesen', function () {
    foreach (User::where('role', '!=', 'Administration')->get() as $user) {
        $token = loginForCreation($user);
        foreach ([['role' => 'Administration'] + NEW_USER, [], ['email' => $user->email]] as $input) {
            $response = rejectedCreation($token, $input, 403);
            expect($response->json('message'))->toMatch('/Rolle/iu')
                ->toMatch('/nicht (ausführen|erlaubt)|dürfen .*nicht/iu')
                ->toMatch('/nichts geändert|keine Änderung/iu');
        }
    }
});

test('S1 / 1e: Eine vergebene Adresse bleibt auch mit anderer Schreibung und Akzent belegt', function () {
    createAccount(NEW_USER);
    $this->travel(2)->minutes();
    foreach (['rene@example.com', 'RENE@example.com', 'rené@example.com', $this->admin->email] as $email) {
        expectDuplicateAddress(rejectedCreation($this->token, ['email' => $email] + NEW_USER, 422));
    }
});

test('S1 / 1j: Fehler zu jeder Angabe werden erklärt und Randabstände entfernt', function () {
    $missing = '/fehl|erforderlich/iu';
    $string = '/Zeichenkette|Text/iu';
    $length = '/255.*Zeichen/iu';
    $long = str_repeat('ä', 256);
    $domain = str_repeat(str_repeat('a', 57).'.', 4).'example.com';
    $invalid = [
        [[], ['name' => $missing, 'email' => $missing, 'role' => $missing]],
        [['name' => '   ', 'email' => 'keine-adresse', 'role' => 'Gast'],
            ['name' => $missing, 'email' => '/Form|gültig/iu', 'role' => '/erlaubt|gültig/iu']],
        [['name' => 42, 'email' => true, 'role' => ['Administration']],
            ['name' => $string, 'email' => $string, 'role' => $string]],
        [['name' => $long, 'email' => 'einladung012@'.$domain, 'role' => $long],
            ['name' => $length, 'email' => $length, 'role' => $length]],
    ];

    foreach ($invalid as [$input, $errors]) {
        $response = rejectedCreation($this->token, $input, 422)
            ->assertJsonCount(count($errors), 'errors')
            ->assertJsonValidationErrors(array_keys($errors));
        foreach ($errors as $field => $reason) {
            expect($response->json("errors.$field.0"))->toMatch($reason);
        }
    }

    createAccount(['name' => '  '.str_repeat('ä', 255).' ', 'email' => "  einladung0@$domain  "] + NEW_USER);
});

test('S1 / 1k: Mitgeschickte Systemangaben und ein fremd gesetztes Passwort fallen weg', function () {
    $other = User::where('role', 'Teamleiter')->sole();
    $past = now()->subYear()->toDateTimeString();
    $extras = [
        'created_by' => $other->id, 'created_at' => $past, 'first_password_set_at' => $past,
        'last_invited_by' => $other->id, 'last_invited_at' => $past,
        'password' => 'Fremdes Passwort', 'token' => 'Fremder Schlüssel',
    ];
    $mail = createAccount(NEW_USER + $extras);
    expect(Hash::check($extras['password'], User::where('email', NEW_USER['email'])->sole()->password))->toBeFalse();
    expect($mail->getTextBody())->not->toContain($extras['password'])->not->toContain($extras['token']);
});

test('S1 / 2a: Bei zwei gleichzeitigen Aufrufen entstehen nur ein Konto und eine Einladung', function () {
    $before = creationState();

    // Beide Aufrufe bestehen die Eingabeprüfung, bevor der erste in MySQL schreibt.
    User::creating(fn () => Fiber::suspend());
    $first = new Fiber(fn () => requestCreation($this->token, NEW_USER));
    $second = new Fiber(fn () => requestCreation($this->token, NEW_USER));
    $first->start();
    $second->start();
    expect($first->isSuspended() && $second->isSuspended())->toBeTrue();
    $first->resume();
    $saved = creationState();
    $second->resume();

    expectCreatedAccount($first->getReturn(), NEW_USER, $before);
    expectDuplicateAddress($second->getReturn());
    expect(creationState())->toEqual($saved);
});

function expectCreationError(TestResponse $response, string $log, string $type, array $private): void
{
    $response->assertInternalServerError()->assertExactJsonStructure(['message']);
    expect($response->json('message'))->toMatch('/Fehler|Störung/iu')
        ->toMatch('/nicht sicher|unklar|ungewiss/iu')
        ->not->toMatch('/nichts gespeichert|nichts geändert/iu');
    $id = test()->admin->id;
    expect($log)->toMatch('/\d{4}-\d\d-\d\d \d\d:\d\d:\d\d/')
        ->toMatch($type)
        ->toMatch('/\.php:\d+/')
        ->toMatch('/(?:user_?id|Benutzer(?:nummer)?)"?\s*[:=]\s*'.$id.'\b/iu');

    foreach ([$response->json('message'), $log] as $text) {
        foreach ([test()->admin->name, test()->admin->email, NEW_USER['name'], ...$private] as $value) {
            expect($text)->not->toContain($value);
        }
    }
}

test('S1 / 2e: Fehler beim Speichern und Versenden ergeben 500 und ein Protokoll ohne Kontodaten', function () {
    $file = tmpfile();
    $path = stream_get_meta_data($file)['uri'];
    config([
        'logging.default' => 'test',
        'logging.channels.test' => ['driver' => 'single', 'path' => $path],
    ]);
    $readLog = function () use ($path) {
        static $offset = 0;
        $entries = file_get_contents($path, offset: $offset);
        $offset += strlen($entries);

        return $entries;
    };
    $before = creationState();
    $password = 'Vertrauliches Passwort';
    User::creating(function (User $user) use (&$hash) {
        $hash = $user->password;
    });

    // Die Datenbank fällt erst beim Speichern der Einladung aus.
    DB::connection()->beforeExecuting(function ($sql, $bindings) use ($password, &$hash) {
        if (str_starts_with($sql, 'insert') && str_contains($sql, 'password_reset_tokens')
            && in_array(NEW_USER['email'], $bindings, true)) {
            throw new PDOException(NEW_USER['name'].' '.NEW_USER['email']." $password $hash");
        }
    });
    $database = requestCreation($this->token, NEW_USER);
    expectCreationError($database, $readLog(), '/PDOException|QueryException/', [NEW_USER['email'], $password, $hash]);
    $this->assertDatabaseCount('password_reset_tokens', 0);
    expect(creationState()['sent'])->toBe(0);

    // Der Mailserver nennt den Inhalt der fertigen Einladung in seinem Fehlertext.
    $email = 'versand@example.com';
    $transport = Mail::getSymfonyTransport();
    $server = Mockery::mock(TransportInterface::class);
    $server->shouldReceive('send')->once()->andReturnUsing(function (Email $mail) use (&$key, $email) {
        $invitation = DB::table('password_reset_tokens')->where('email', $email)->sole();
        $key = invitationKey($mail, $invitation->token);
        throw new TransportException($mail->getTextBody());
    });
    Mail::setSymfonyTransport($server);
    try {
        $mail = requestCreation($this->token, ['email' => $email] + NEW_USER);
        expectCreationError($mail, $readLog(), '/TransportException|Mailserver/', [$email, $hash, $key]);
        $mail->assertExactJson($database->json());
    } finally {
        Mail::setSymfonyTransport($transport);
    }
    expect(creationState()['logins'])->toEqual($before['logins']);
});

test('S1 / 3b: Die persönliche Einladung und die Bestätigung nennen das richtige Ende in deutscher Zeit', function () {
    config([
        'auth.admin_email' => 'hilfe@example.com',
        'auth.password_min_length' => 15,
        'auth.passwords.invitations.expire' => 1440,
        'mail.from.address' => 'einladung@example.com',
    ]);
    $this->travelTo(Carbon::parse('2026-07-14 21:59:59 UTC'));
    $this->token = loginForCreation($this->admin);
    $mail = createAccount(NEW_USER);
    expect($mail->getFrom()[0]->getAddress())->toBe('einladung@example.com');
    expect($mail->getSubject())->toMatch('/Konto|Einladung|Passwort/iu');
    expect($mail->getTextBody())->toMatch('/Guten Tag|Hallo|Sehr geehrt/iu')
        ->toMatch('/Administration.*(Konto|eingeladen)/iu')
        ->toMatch('/Bauantrag|Bauaufsicht/iu')
        ->toMatch('/Passwort.*setzen|setzen.*Passwort/iu')
        ->toMatch('/anmelden|melden .*an/iu')
        ->toMatch('/nur für Sie|persönlich/iu')
        ->toMatch('/wenden|Fragen|Kontakt/iu')
        ->toContain('hilfe@example.com')
        ->toMatch('/Grüße|Grüßen/iu')
        ->not->toMatch('/https?:\/\/|zurücksetzen|password reset|regards/iu');

    // Der Aufruf dauert eine Sekunde und überschreitet in deutscher Zeit Mitternacht.
    User::creating(function () {
        test()->travel(1)->second();
    });
    createAccount(['email' => 'zweite@example.com'] + NEW_USER);
});

test('S1 / 3c: Nur bei der Rolle Fachstelle erscheint der Hinweis auf die fehlende Zuordnung', function () {
    foreach (['Sachbearbeiter', 'Teamleiter', 'Abteilungsleiter', 'Fachstelle', 'Entwurfsverfasser', 'Administration'] as $role) {
        $input = ['role' => $role, 'email' => "neu-$role@example.com"] + NEW_USER;
        $before = creationState();
        $response = requestCreation($this->token, $input);
        expectCreatedAccount($response, $input, $before);
        $message = $response->json('message');
        if ($role === 'Fachstelle') {
            expect($message)->toMatch('/Fachstelle.*(fehlt|nicht (zugeordnet|eingetragen))/iu')
                ->toMatch('/(solange|bis).*keine Verfahren/iu');
        } else {
            expect($message)->not->toMatch('/Fachstelle|keine Verfahren/iu');
        }
    }
});

test('S1 / Vorgabe: Ohne gültige Anmeldung wird kein Konto angelegt', function () {
    foreach ([null, 'ungueltig', $this->token.'x'] as $token) {
        $response = rejectedCreation($token, NEW_USER, 401);
        expect($response->json('message'))->toMatch('/nicht angemeldet|keine gültige Anmeldung/iu')
            ->toMatch('/nicht (ausgeführt|durchgeführt|verarbeitet)/iu')
            ->toMatch('/(neu|erneut|wieder) anmelden|melden .* (neu|erneut|wieder) an/iu');
    }
});
