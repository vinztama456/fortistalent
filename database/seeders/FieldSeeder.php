<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Field\Models\Field;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Backend Developer',
            'Frontend Developer',
            'Data Analyst',
        ] as $name) {
            Field::firstOrCreate(['name' => $name]);
        }
    }
}
