<?php

namespace Tests\Feature\Uc02;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Mockery;
use PDOException;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\Email;

use function Pest\Laravel\postJson;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-07-14 21:58:00 UTC'));
    $this->seed();
    $this->creatorToken = loginForInvitation(User::where('role', 'Administration')->sole());
    // Eine andere Person stellt die neue Einladung aus.
    $this->admin = User::factory()->create(['role' => Role::Administration, 'name' => 'Lea Berger']);
    $this->adminToken = loginForInvitation($this->admin);
});

function loginForInvitation(User $user, string $password = 'password'): string
{
    Auth::forgetGuards();
    Auth::shouldUse('web');

    return postJson('/api/login', ['email' => $user->email, 'password' => $password])
        ->assertOk()->assertJsonPath('data.role', $user->role->value)->json('data.token');
}

function mailedKey(Email $mail, string $email): string
{
    $hash = DB::table('password_reset_tokens')->where('email', $email)->sole()->token;
    $lines = preg_split('/\R/u', $mail->getTextBody());
    $keys = array_filter($lines, fn ($line) => preg_match('/^\S+$/u', $line) && Hash::check($line, $hash));
    expect($keys)->toHaveCount(1);

    return reset($keys);
}

function firstInvitation(string $email, string $role = 'Sachbearbeiter'): string
{
    Auth::forgetGuards();
    postJson('/api/users', ['name' => 'Rene Weiss', 'email' => $email, 'role' => $role], [
        'Authorization' => 'Bearer '.test()->creatorToken,
    ])->assertCreated();

    return mailedKey(Mail::getSymfonyTransport()->messages()->last()->getOriginalMessage(), $email);
}

function requestInvitation(?string $token, array $input): TestResponse
{
    Auth::forgetGuards();
    $headers = $token === null ? [] : ['Authorization' => "Bearer $token"];

    return postJson('/api/invitations', $input, $headers);
}

function invitationState(): array
{
    return [
        'users' => DB::table('users')->get()->keyBy('email')->all(),
        'invitations' => DB::table('password_reset_tokens')->get()->keyBy('email')->all(),
        'logins' => DB::table('personal_access_tokens')->orderBy('id')->get()->all(),
        'sent' => Mail::getSymfonyTransport()->messages()->count(),
    ];
}

function rejectedInvitation(?string $token, array $input, int $status): TestResponse
{
    $before = invitationState();
    $response = requestInvitation($token, $input)->assertStatus($status);
    if ($status === 422) {
        $response->assertExactJsonStructure(['message', 'errors' => ['email']])
            ->assertJsonValidationErrors('email');
    } else {
        $response->assertExactJsonStructure(['message']);
    }
    expect(invitationState())->toEqual($before);

    return $response;
}

function issueInvitation(string $email, array $input = []): array
{
    $before = invitationState();
    $user = $before['users'][$email];
    $response = requestInvitation(test()->adminToken, $input + ['email' => $email])
        ->assertOk()
        ->assertExactJsonStructure(['data' => ['name', 'email', 'role', 'invitation_expires_at'], 'message'])
        ->assertJsonPath('data.name', $user->name)
        ->assertJsonPath('data.email', $email)
        ->assertJsonPath('data.role', $user->role);

    $after = invitationState();
    $invitation = $after['invitations'][$email];
    expect($invitation->created_at)->toBe(now()->toDateTimeString());
    $user->last_invited_by = test()->admin->id;
    $user->last_invited_at = now()->toDateTimeString();
    $before['sent']++;
    unset($user->updated_at, $after['users'][$email]->updated_at);
    unset($before['invitations'][$email], $after['invitations'][$email]);
    expect($after)->toEqual($before);

    $sent = Mail::getSymfonyTransport()->messages()->last();
    $mail = $sent->getOriginalMessage();
    expect($sent->getEnvelope()->getRecipients())->toHaveCount(1)
        ->and($mail->getTo()[0]->getAddress())->toBe($email);
    $key = mailedKey($mail, $email);
    $message = $response->json('message');
    $expires = $response->json('data.invitation_expires_at');
    foreach ([$key, $invitation->token, $user->password, $input['password'] ?? null, $input['token'] ?? null] as $secret) {
        if ($secret !== null) {
            expect($message)->not->toContain($secret);
            expect($expires)->not->toContain($secret);
        }
    }

    // Bei stehender Uhr fallen das genannte und das tatsächliche Ende zusammen.
    $end = now()->addMinutes(config('auth.passwords.invitations.expire'));
    expect(date_parse($expires))->toHaveKey('zone_type')
        ->and(Carbon::parse($expires)->equalTo($end))->toBeTrue();
    $local = $end->setTimezone('Europe/Berlin');
    $minimum = config('auth.password_min_length');
    foreach ([$message, $mail->getTextBody()] as $text) {
        expect($text)->toContain($email, $local->format('d.m.Y'), $local->format('H:i'))
            ->toMatch('/bis/iu')->toMatch("/mindestens $minimum Zeichen/iu");
    }
    expect($message)->toContain($user->name, $user->role)
        ->toMatch('/Einladung.*(verschickt|versandt|gesendet)/iu')
        ->not->toMatch('/angekommen|zugestellt|erhalten/iu')
        ->toMatch('/(frühere|alte|vorige).*Einladung.*(nicht mehr|ungültig)/iu')
        ->toMatch('/erst.*anmelden.*Passwort|erst.*Passwort.*anmelden/iu');

    return [$response, $mail, $key];
}

test('S3: Die Administration lädt einen eingelesenen Entwurfsverfasser ohne bisherige Einladung ein', function () {
    $user = User::factory()->create([
        'role' => Role::Entwurfsverfasser, 'first_password_set_at' => null, 'password' => Str::random(40),
    ]);
    $this->travel(2)->minutes();
    issueInvitation($user->email);
});

test('S3 / 1a: Nur die neue Einladung an die gespeicherte Adresse führt zum ersten Passwort', function () {
    $email = 'rene@example.com';
    $oldKey = firstInvitation($email);
    $this->travel(2)->minutes();
    [$response, , $key] = issueInvitation($email, ['email' => 'RENÉ@example.com']);
    expect($key)->not->toBe($oldKey);
    expect($response->json('message'))->not->toContain($oldKey);

    Auth::forgetGuards();
    Auth::shouldUse('web');
    $before = invitationState();
    $input = ['email' => $email, 'password' => 'Mein erstes Passwort'];
    postJson('/api/password', ['token' => $oldKey] + $input)->assertUnprocessable();
    expect(invitationState())->toEqual($before);
    postJson('/api/password', ['token' => $key] + $input)->assertOk();
    $this->assertDatabaseMissing('password_reset_tokens', ['email' => $email]);
    $user = User::where('email', $email)->sole();
    expect($user->first_password_set_at->equalTo(now()))->toBeTrue()
        ->and(invitationState()['logins'])->toEqual($before['logins']);
    loginForInvitation($user, $input['password']);
});

test('S3 / 1j: Die E-Mail-Adresse wird geprüft und Leerzeichen am Rand fallen weg', function () {
    $domain = str_repeat(str_repeat('a', 57).'.', 4).'example.com';
    $email = "einladung0@$domain";
    firstInvitation($email);
    $this->travel(2)->minutes();
    foreach ([
        [[], '/fehl|erforderlich/iu'],
        [['email' => '   '], '/fehl|erforderlich/iu'],
        [['email' => 42], '/Zeichenkette|Text/iu'],
        [['email' => [$email]], '/Zeichenkette|Text/iu'],
        [['email' => 'keine-adresse'], '/Form|gültig/iu'],
        [['email' => "einladung012@$domain"], '/255.*Zeichen/iu'],
    ] as [$input, $reason]) {
        $response = rejectedInvitation($this->adminToken, $input, 422);
        expect($response->json('message'))->toMatch($reason)
            ->and($response->json('errors.email.0'))->toMatch($reason);
    }
    issueInvitation($email, ['email' => "  $email  "]);
});

test('S3 / 1k: Zusätzliche Angaben ändern weder Kontodaten noch den Aussteller der neuen Einladung', function () {
    $email = 'einladung@example.com';
    firstInvitation($email);
    $this->travel(2)->minutes();
    $other = User::where('role', 'Teamleiter')->sole();
    $past = now()->subYear()->toDateTimeString();
    [, $mail] = issueInvitation($email, [
        'name' => $other->name, 'role' => 'Administration', 'password' => 'Fremdes Passwort', 'token' => 'Fremder Schlüssel',
        'created_by' => $other->id, 'created_at' => $past, 'first_password_set_at' => $past,
        'last_invited_by' => $other->id, 'last_invited_at' => $past,
    ]);
    expect($mail->getTextBody())->not->toContain('Fremdes Passwort')->not->toContain('Fremder Schlüssel');
});

test('S3 / 1l: Ein eigenes Passwort schließt eine Einladung auch während der Wartezeit aus', function () {
    $email = 'fertig@example.com';
    $token = firstInvitation($email);
    $password = 'Mein erstes Passwort';
    Auth::forgetGuards();
    Auth::shouldUse('web');
    postJson('/api/password', compact('email', 'token', 'password'))->assertOk();

    // Nach einem Serverfehler kann zum gesetzten Passwort noch eine frische Einladung bestehen.
    $remaining = 'rest@example.com';
    firstInvitation($remaining);
    User::where('email', $remaining)->sole()->forceFill([
        'password' => $password, 'first_password_set_at' => now(),
    ])->save();
    $this->travel(10)->seconds();
    foreach ([$email, $remaining, $this->admin->email] as $address) {
        $response = rejectedInvitation($this->adminToken, ['email' => $address], 422);
        foreach ([$response->json('message'), $response->json('errors.email.0')] as $message) {
            expect($message)->toMatch('/keine Einladung|nicht .*eingeladen/iu')
                ->toMatch('/(schon|bereits).*Passwort/iu')
                ->toMatch('/(meldet|anmelden).*E-Mail-Adresse.*Passwort|E-Mail-Adresse.*Passwort.*anmelden/iu');
        }
    }
    loginForInvitation(User::where('email', $email)->sole(), $password);
});

test('S3 / 1n: Die Administration erfährt an beiden Stellen, dass das Konto fehlt', function () {
    firstInvitation('andere@example.com');
    $response = rejectedInvitation($this->adminToken, ['email' => 'unbekannt@example.com'], 422);
    foreach ([$response->json('message'), $response->json('errors.email.0')] as $message) {
        expect($message)->toMatch('/E-Mail-Adresse/iu')->toMatch('/kein (Benutzer)?konto|Konto.*nicht/iu');
    }
});

test('S3 / 1q: Die fünf anderen Rollen erhalten mit und ohne Konto dieselbe Ablehnung', function () {
    $users = User::where('role', '!=', 'Administration')->get();
    expect($users)->toHaveCount(5);
    $email = 'bekannt@example.com';
    firstInvitation($email);
    $this->travel(2)->minutes();
    $denied = null;
    foreach ($users as $user) {
        $token = loginForInvitation($user);
        foreach ([['email' => $email], ['email' => 'unbekannt@example.com'], ['email' => $user->email], []] as $input) {
            $response = rejectedInvitation($token, $input, 403);
            $denied ??= $response->json();
            expect($response->json())->toBe($denied);
        }
    }
    expect($denied['message'])->toMatch('/Rolle/iu')
        ->toMatch('/nicht (ausführen|erlaubt)|dürfen .*nicht/iu')
        ->toMatch('/nichts geändert|keine Änderung/iu');
});

test('S3 / 1s: Nach der ersten und jeder weiteren Einladung gilt die eingestellte Wartezeit', function () {
    $email = 'warten@example.com';
    firstInvitation($email);
    foreach ([60, 60, 90] as $seconds) {
        if ($seconds === 90) {
            config(['auth.passwords.invitations.throttle' => $seconds]);
            Password::clearResolvedInstance('auth.password');
            app()->forgetInstance('auth.password');
        }
        $this->travel($seconds - 1)->seconds();
        $response = rejectedInvitation($this->adminToken, ['email' => $email], 429);
        $wait = $seconds === 60 ? '/60 Sekunden|einer? Minute/iu' : '/90 Sekunden/iu';
        expect($response->json('message'))->toMatch('/keine (neue )?Einladung.*(versandt|verschickt|gesendet)/iu')
            ->toMatch($wait)->toMatch('/noch einmal|erneut|wieder/iu')
            ->not->toMatch('/angekommen|zugestellt|erhalten/iu');
        $this->travel(1)->second();
        issueInvitation($email);
    }
});

test('S3 / 2e: Bei Datenbank- und Mailfehlern bleiben Antwort und Protokoll frei von Kontodaten und Schlüsseln', function () {
    $email = 'fehler@example.com';
    $oldKey = firstInvitation($email);
    $this->travel(2)->minutes();
    $file = tmpfile();
    $path = stream_get_meta_data($file)['uri'];
    config([
        'logging.default' => 'test',
        'logging.channels.test' => ['driver' => 'single', 'path' => $path],
    ]);
    $before = invitationState();
    $user = $before['users'][$email];
    $private = [$user->name, $email, $user->password, $oldKey, $this->admin->name, $this->admin->email, 'Vertrauliches Passwort'];
    $input = ['email' => $email, 'password' => 'Vertrauliches Passwort'];
    $id = $this->admin->id;
    $checkFailure = function (TestResponse $response, string $type, array $secrets) use ($path, $id, $email, $before) {
        static $offset = 0;
        $response->assertInternalServerError()->assertExactJsonStructure(['message']);
        $message = $response->json('message');
        expect($message)->toMatch('/Fehler|Störung/iu')->toMatch('/nicht sicher|unklar|ungewiss/iu')
            ->not->toMatch('/nichts gespeichert|nichts geändert/iu');
        $log = file_get_contents($path, offset: $offset);
        $offset += strlen($log);
        expect($log)->toMatch('/\d{4}-\d\d-\d\d \d\d:\d\d:\d\d/')
            ->toMatch($type)->toMatch('/\.php:\d+/')
            ->toMatch('/(?:user_?id|Benutzer(?:nummer)?)"?\s*[:=]\s*'.$id.'\b/iu');
        foreach ($secrets as $value) {
            expect($message)->not->toContain($value);
            expect($log)->not->toContain($value);
        }

        // Bei 500 dürfen die Einladung und die Angaben zum letzten Einladen schon geändert sein.
        $after = invitationState();
        foreach ([$before['users'][$email], $after['users'][$email]] as $account) {
            unset($account->last_invited_at, $account->last_invited_by, $account->updated_at);
        }
        unset($before['invitations'][$email], $after['invitations'][$email]);
        expect($after)->toEqual($before);
    };

    $fail = true;
    DB::connection()->beforeExecuting(function ($sql) use (&$fail, $private) {
        if ($fail && str_starts_with($sql, 'insert') && str_contains($sql, 'password_reset_tokens')) {
            throw new PDOException(implode(' ', $private));
        }
    });
    $database = requestInvitation($this->adminToken, $input);
    $fail = false;
    $checkFailure($database, '/PDOException|QueryException/', $private);

    $this->travel(2)->minutes();
    $transport = Mail::getSymfonyTransport();
    $server = Mockery::mock(TransportInterface::class);
    $server->shouldReceive('send')->once()->andReturnUsing(function (Email $mail) use (&$key, $email) {
        $key = mailedKey($mail, $email);
        throw new TransportException($mail->getTextBody());
    });
    Mail::setSymfonyTransport($server);
    try {
        $mail = requestInvitation($this->adminToken, $input);
    } finally {
        Mail::setSymfonyTransport($transport);
    }
    $checkFailure($mail, '/TransportException|Mailserver/', [...$private, $key]);
    $mail->assertExactJson($database->json());
});

test('S3 / 3b: Die persönliche E-Mail und die Bestätigung nennen das Ende in deutscher Zeit', function () {
    config([
        'auth.admin_email' => 'hilfe@example.com',
        'auth.password_min_length' => 15,
        'auth.passwords.invitations.expire' => 1440,
        'mail.from.address' => 'einladung@example.com',
    ]);
    $email = 'persoenlich@example.com';
    firstInvitation($email);
    $this->travel(2)->minutes();
    [, $mail] = issueInvitation($email);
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
});

test('S3 / 3c: Nur bei der Rolle Fachstelle weist die neue Bestätigung auf die fehlende Zuordnung hin', function () {
    foreach (Role::cases() as $role) {
        $email = "neu-{$role->value}@example.com";
        firstInvitation($email, $role->value);
        $this->travel(2)->minutes();
        [$response] = issueInvitation($email);
        $message = $response->json('message');
        if ($role === Role::Fachstelle) {
            expect($message)->toMatch('/Fachstelle.*(fehlt|nicht (zugeordnet|eingetragen))/iu')
                ->toMatch('/(solange|bis).*keine Verfahren/iu');
        } else {
            expect($message)->not->toMatch('/Fachstelle|keine Verfahren/iu');
        }
    }
});

test('S3 / Vorgabe: Ohne gültige Anmeldung bleibt die bisherige Einladung unverändert', function () {
    $email = 'anmeldung@example.com';
    firstInvitation($email);
    $this->travel(2)->minutes();
    foreach ([null, 'ungueltig', $this->adminToken.'x'] as $token) {
        $response = rejectedInvitation($token, ['email' => $email], 401);
        expect($response->json('message'))->toMatch('/nicht angemeldet|keine gültige Anmeldung/iu')
            ->toMatch('/nicht (ausgeführt|durchgeführt|verarbeitet)/iu')
            ->toMatch('/(neu|erneut|wieder) anmelden|melden .* (neu|erneut|wieder) an/iu');
    }
});
