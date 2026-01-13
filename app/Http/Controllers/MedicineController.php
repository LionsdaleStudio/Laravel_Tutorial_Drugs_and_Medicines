<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Http\Requests\StoreMedicineRequest;
use App\Http\Requests\UpdateMedicineRequest;
use DB;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicines = Medicine::all();
        //Adjon vissza a views mappából egy nézetet, ezen a néven ezt a paramétert a kontrollerből adja át a frontend oldalnak
        return view('medicines.index', ["medicines" => $medicines]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("medicines.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMedicineRequest $request)
    {
        echo "Elkezdtem a tárolást";
        //A kérés összes input adata alapján, csinál egy Insert Into medicines... sql kódot és futtatja a db-ben.
        //Ha azonnal lehet csinálni az új sort, akkor:
        Medicine::create($request->all());

        //Ha bele kell nyúlnod az adatokba tárolás előtt
        /* $newMed = new Medicine($request->all()); //Nem tárolja sehol, de megcsinálja newMed néven az új objektumot az elérhető adatok alapján
        $newMed->year = 400;
        $newMed->image = "tarolokep.png";
        $newMed->save(); //Nem ellenőrzi, hogy a fillable változó a modellben enged-e Mass Assignmentet hiszen a szerveren készül a modell és lesz tárolásra küldve
        dd($newMed); */

        //Visszairányítás oda, ahonnan jöttél
        //return back()->with("message", "Sikeres feltöltés");

        //Átirányítás más útvonalra
        return redirect()->route("medicines.index")->with("msg", "$request->name added successfuly");
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        return view("medicines.show", ["medicine" => $medicine]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        return view("medicines.edit", ["medicine" => $medicine]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMedicineRequest $request, Medicine $medicine)
    {
        $oldname = $medicine->name; //Régi név megtartása a válasz üzenethez, mivel a return résznél már a modell is frissül ha változik a név
        $medicine->update($request->all());
        return redirect()->route("medicines.index")->with("msg", "$oldname was updated successfuly");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route("medicines.index")->with("msg", "$medicine->name was deleted successfuly");

    }

    public function medicineusers(Medicine $medicine)
    {
        $medicine_users = $medicine->users;
        return view("medicines.users", ["medicine" => $medicine, "medicine_users" => $medicine_users]);
    }
}
