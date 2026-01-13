<?php

namespace Database\Seeders;

use App\Models\Inventor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Inventor::create([
            "name" => "Albert Hofmann",
            "birthdate" => "1906-01-11",
            "sex" => false,
            "age" => 102,
            "email" => "albert.hofmann@szandozva.ch",
            "city_id" => 1
        ]);

        Inventor::create([
            "name" => "Albert Niemann",
            "birthdate" => "1834-01-20",
            "sex" => false,
            "age" => 26,
            "email" => "a.niemann@chemie-historisch.de"
        ]);

        Inventor::create([
            "name" => "Felix Hoffmann",
            "birthdate" => "1868-01-21",
            "sex" => false,
            "age" => 78,
            "email" => "felix.hoffmann@bayer-lab.de"
        ]);

        Inventor::factory(10)->create();
    }
}
