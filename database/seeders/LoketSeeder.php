<?php

namespace Database\Seeders;

use App\Models\Loket;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LoketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        foreach (range(1, 4) as $i) {
            Loket::create([
                'nama' => 'Teller ' . $i,
                'kategori' => 'teller',
                'is_active' => true,
            ]);
        }

        foreach (range(1, 4) as $i) {
            Loket::create([
                'nama' => 'CS ' . $i,
                'kategori' => 'cs',
                'is_active' => true,
            ]);
        }
    }
}