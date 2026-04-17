<?php

namespace App\Http\Controllers;

use App\Models\Kategoria;
use App\Http\Requests\StoreKategoriaRequest;
use App\Http\Requests\UpdateKategoriaRequest;
use App\Models\Recept;

class KategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Kategoria::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKategoriaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategoria $kategoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKategoriaRequest $request, Kategoria $kategoria)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategoria $kategoria)
    {
        //
    }


}
