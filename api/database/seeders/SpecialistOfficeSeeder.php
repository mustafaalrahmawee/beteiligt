<?php

namespace Database\Seeders;

use App\Models\SpecialistOffice;
use Illuminate\Database\Seeder;

class SpecialistOfficeSeeder extends Seeder
{
    /**
     * Die vorgegebenen Fachstellen der Behörde.
     */
    public function run(): void
    {
        foreach (['Brandschutz', 'Standsicherheit', 'Naturschutz'] as $name) {
            SpecialistOffice::firstOrCreate(['name' => $name]);
        }
    }
}
