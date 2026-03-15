<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sectors = [
            'Teknoloji', 'Finans', 'Sağlık', 'Enerji', 'Üretim',
            'Otomotiv', 'Perakende', 'Eğitim', 'Gayrimenkul', 'Medya',
        ];

        foreach ($sectors as $name) {
            \App\Models\Sector::create([
                'name' => $name,
                'slug' => \Illuminate\Support\Str::slug($name),
            ]);
        }
    }
}
