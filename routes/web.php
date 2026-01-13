<?php

//Használt osztályok
use App\Http\Controllers\DrugController;
use App\Http\Controllers\InventorController;
use App\Http\Controllers\MedicineController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Direkt funkcióhívás paraméter átadás nélkül
/* Route::get('/medicines', function() {
    return view('medicines.index');
})->name("medicines.index"); */

//Kontroller meghívás Itt az adott url-en a megadott kontroller osztály megnevezett funkcióját hívom meg.
/* Route::get('/medicines', [MedicineController::class, "index"])->name("medicines.index");
Route::get('/medicines/create', [MedicineController::class, "create"])->name("medicines.create"); */

/* Saját paraméteres url létrehozása
Route::get('/medicines/mutasd/{parameter}', [MedicineController::class, "mutasd"])->name("mutasd"); 
Route::get('/medicines/mutasd2/{param}', function ($param) {
    echo $param;
})->name("mutasd2"); 
*/



//Resource controller resource funkcióinak (index, create, store, edit, update, show, destroy) útvonallal történő  ellátása egyben

Route::get("/medicineusers/{medicine}", [MedicineController::class, "medicineusers"])->name("medicines.users"); //Saját funkció
Route::resource("/medicines", MedicineController::class);

Route::resource("/drugs", DrugController::class);
Route::resource("/inventors", InventorController::class);
