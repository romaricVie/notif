<?php

namespace App\Http\Controllers;

use App\Models\Beneficiaire;
use Illuminate\Http\Request;

class BeneficiaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $beneficiaires = Beneficiaire::all();
        return view('beneficiaires.index', compact('beneficiaires'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('beneficiaires.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        //dd('hey!');
        $request->validate([
            'designation' => 'required',
            'observation' => 'required',
            ]);

            Beneficiaire::create($request->all());
            return redirect()->route('beneficiaire.index')->with('success', 'Bénéficiaire crée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Beneficiaires $beneficiaires)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Beneficiaires $beneficiaires)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Beneficiaires $type)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Beneficiaires $beneficiaires)
    {
        //
    }
}
