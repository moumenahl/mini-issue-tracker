<?php

namespace Database\Seeders;

use App\Models\Label;
use Illuminate\Database\Seeder;

class LabelSeeder extends Seeder
{
    public function run(): void
    {
        Label::insert([
            ['name' => 'Bug', 'color' => '#e74c3c'],
            ['name' => 'Feature', 'color' => '#2ecc71'],
            ['name' => 'Improvement', 'color' => '#3498db'],
            ['name' => 'Critical', 'color' => '#c0392b'],
        ]);
    }
}
