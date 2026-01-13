<?php

namespace Database\Seeders;

use App\Models\User;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        DB::table("cities")->insert([
            [
                "name" => "Budapest"
            ]
        ]);

        $this->call([
            UserSeeder::class,
            InventorSeeder::class,
            DrugSeeder::class,
            MedicineSeeder::class
        ]);

        //Pivot tábla feltöltése, modell osztály használta nélkül
        //A DB osztályt használjuk, ha nincs modellünk
        DB::table("medicine_user")->insert([
            [
                "user_id" => 1,
                "medicine_id" => 1,
                "created_at" => now()
            ],
            [
                "user_id" => 1,
                "medicine_id" => 2,
                "created_at" => now()
            ],
            [
                "user_id" => 1,
                "medicine_id" => 3,
                "created_at" => now()
            ],
            [
                "user_id" => 2,
                "medicine_id" => 2,
                "created_at" => now()
            ],
            [
                "user_id" => 2,
                "medicine_id" => 3,
                "created_at" => now()
            ],
        ]);
    }
}
