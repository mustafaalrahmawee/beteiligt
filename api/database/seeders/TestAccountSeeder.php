<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\SpecialistOffice;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestAccountSeeder extends Seeder
{
    public const PASSWORD = 'beteiligt-test';

    /**
     * Die Testkonten; im echten Betrieb werden sie nie angelegt.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $accounts = [
            ['Test Bauaufsicht', 'bauaufsicht@test.example', Role::Bauaufsicht, null],
            ['Test Entwurfsverfasser Eins', 'entwurfsverfasser1@test.example', Role::Entwurfsverfasser, null],
            ['Test Entwurfsverfasser Zwei', 'entwurfsverfasser2@test.example', Role::Entwurfsverfasser, null],
            ['Test Administration', 'administration@test.example', Role::Administration, null],
            ['Test Brandschutz', 'brandschutz@test.example', Role::Fachstelle, 'Brandschutz'],
            ['Test Standsicherheit', 'standsicherheit@test.example', Role::Fachstelle, 'Standsicherheit'],
            ['Test Naturschutz', 'naturschutz@test.example', Role::Fachstelle, 'Naturschutz'],
        ];

        foreach ($accounts as [$name, $email, $role, $office]) {
            User::firstOrNew(['email' => $email])->forceFill([
                'name' => $name,
                'password' => self::PASSWORD,
                'role' => $role,
                'specialist_office_id' => $office === null
                    ? null
                    : SpecialistOffice::where('name', $office)->firstOrFail()->id,
                'is_locked' => false,
            ])->save();
        }
    }
}
