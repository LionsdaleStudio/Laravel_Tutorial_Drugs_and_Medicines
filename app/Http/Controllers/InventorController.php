<?php

namespace App\Http\Controllers;

use App\Models\Inventor;
use App\Http\Requests\StoreInventorRequest;
use App\Http\Requests\UpdateInventorRequest;

class InventorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Kapcsolati Teszt jelleggel
        $inventors = Inventor::all(); //Tömböt ad vissza
        //dd($inventors[10]?->medicines); //0-tól indexel szóval a 10. index a 11 IDval rendelkező Inventor
        return view("inventors.index", ["inventors" => $inventors]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInventorRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventor $inventor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inventor $inventor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInventorRequest $request, Inventor $inventor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inventor $inventor)
    {
        //
    }
}
