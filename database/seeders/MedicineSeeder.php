<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Medicine;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Medicine::create([
            'name' => 'Aspirin',
            'year' => 1899,
            'prescription' => false,
            'effect' => 'Fájdalomcsillapító, lázcsillapító és gyulladáscsökkentő hatású gyógyszer.',
            'image' => 'aspirin.png',
        ]);

        Medicine::create([
            'name' => 'Paracetamol',
            'year' => 1955,
            'prescription' => false,
            'effect' => 'Enyhe és közepes fájdalom és láz csillapítására.',
            'image' => 'paracetamol.png',
        ]);

        Medicine::create([
            'name' => 'Ibuprofen',
            'year' => 1969,
            'prescription' => false,
            'effect' => 'Nem szteroid gyulladáscsökkentő gyógyszer.',
            'image' => 'ibuprofen.png',
        ]);

        Medicine::create([
            'name' => 'Amoxicillin',
            'year' => 1972,
            'prescription' => true,
            'effect' => 'Antibiotikum bakteriális fertőzések kezelésére.',
            'image' => 'amoxicillin.png',
        ]);

        Medicine::create([
            'name' => 'Metformin',
            'year' => 1957,
            'prescription' => true,
            'effect' => '2-es típusú cukorbetegség kezelésére.',
            'image' => 'metformin.png',
        ]);

        Medicine::factory(100)->create();
    }
}
