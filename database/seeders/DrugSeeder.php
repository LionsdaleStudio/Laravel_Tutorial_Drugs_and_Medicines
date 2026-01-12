<?php

namespace Database\Seeders;

use App\Models\Drug;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DrugSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Csinálok egy saját, specifikus drogot és visszaadom a példányt (elmenthető változóba)

        Drug::create([
            "name" => "LSD",
            "quantity" => 10,
            "price" => 9999.99,
            "synthetic" => true,
            "discovered" => "1938-01-05"
        ]);


        //Teljesen random, a factoryn alapuló adatokkal rendelkező Drug létrehozása
        Drug::factory(10)->create();

        //Random adatok, félig megadott specifikus adatokkal
        Drug::factory(10)->create([
            "synthetic" => true
        ]);

        //Több adat létrehozása egyszerre specifikusan (nem kezeli a created_at és updated_at mezőket, neket kell megírni)
        Drug::insert([
            [
                "name" => "Kokain",
                "quantity" => 100,
                "price" => 99.9,
                "synthetic" => false,
                "discovered" => "1886-01-05",
                "created_at" => now(),
            ],
            [
                "name" => "Heroin",
                "quantity" => 23,
                "price" => 1234.12,
                "synthetic" => true,
                "discovered" => "1945-01-05",
                "created_at" => now(),
            ]
        ]);


        //Létrehozás mentés nélkül, majd később mentés.

       /*  $sajatDrug = new Drug();
        $sajatDrug->name = "Meth";
        ...
        $sajatDrug->save(); 
        //Specifikusan a save() parancs ment az adatbázisba
        */

    }
}
