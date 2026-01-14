<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PoliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Poli::create(['name' => 'Poli Umum']);
        \App\Models\Poli::create(['name' => 'Poli Gigi']);
        \App\Models\Poli::create(['name' => 'Poli Anak']);
    }
}
