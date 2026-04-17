<?php

namespace App\Http\Controllers;

use App\Models\Recept;
use App\Http\Requests\StoreReceptRequest;
use App\Http\Requests\UpdateReceptRequest;
use Carbon\Carbon;

class ReceptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Recept::with('kategoria')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReceptRequest $request)
    {
        $adatok = $request->validated();

        if (empty($adatok['datum'])) {
            $adatok['datum'] = Carbon::now()->format('Y-m-d');
        }

        return Recept::create($adatok);
    }

    /**
     * Display the specified resource.
     */
    public function show(Recept $recept)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReceptRequest $request, Recept $recept)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Recept::findOrFail($id)->delete();

        return response()->json(['message' => 'Törölve'
        ]);
    }

    public function byCategory($kat_id)
{
        return Recept::where('kat_id', $kat_id)
            ->with('kategoria')
            ->get();
}}
