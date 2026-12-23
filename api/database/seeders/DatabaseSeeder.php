<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Das Passwort der Beispielkonten ist bekannt ("password"), deshalb gibt es sie nur lokal und im Test.
        if (! app()->environment('local', 'testing')) {
            return;
        }

        foreach (Role::cases() as $role) {
            User::factory()->create([
                'name' => "Beispiel {$role->value}",
                'email' => Str::lower($role->value).'@example.com',
                'role' => $role,
            ]);
        }
    }
}
