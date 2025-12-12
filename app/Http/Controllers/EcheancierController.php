<?php

namespace App\Http\Controllers;

use App\Models\Echeancier;
use App\Models\Beneficiaire;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RappelMail;
use Carbon\Carbon;



class EcheancierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $echeanciers = Echeancier::all();
        return view('echeanciers.index', compact('echeanciers'));

    }

    public function mails()
    {

        $echeanciers = Echeancier::where('date_notif',Carbon::today())->get();
     
       foreach($contrats as $contrat)
       {
           Mail::to('romaric.ndrk@gmail.com')->send(new RappelMail($contrat->id,$contrat->designation, $contrat->date_fin));
       }

      //  Mail::to("romaric.ndrk@gmail.com")->send(new RappelMail($id_contrat,$designation,$date_fin));

    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $beneficiaires = Beneficiaire::all();
        $services = Service::all();
        
        return view('echeanciers.create',(compact('beneficiaires','services')));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 00:00:00
      // dd($request->all());

       // $heure = $request->date_notif . ' 00:00:00';
      // dd($heure);

         
        $request->validate([
            
            'beneficiaire_id' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'date_notif' => 'required|date',
           // 'etat' => 'required|string|max:30',
            'montant' => 'nullable|string|max:60',
            'observation' => 'nullable|string|max:255',
            'doc' => 'sometimes|max:102400',
            'service_id' => 'required|string|max:255',
            //'user_id' => 'required|string|max:255',
        ]);

        Echeancier::create([
            'beneficiaire_id' => $request->beneficiaire_id,
            'designation' => $request->designation,
            'date_debut' => $request->date_debut.' 00:00:00',
            'date_fin' => $request->date_fin.' 00:00:00',
            'date_notif' => $request->date_notif.' 00:00:00',
            'etat' => $request->etat,
            'montant' => $request->montant,
            'observation' => $request->observation,
            'doc' => $this->storeDoc(),
            'service_id' => $request->service_id,
            'user_id' =>auth()->user()->id,        // auth()->user()->id,
            
            ]);
            
      
      return redirect()->route('echeanciers.index')->with('success', 'échéancier crée');

    }

    /**
     * Display the specified resource.
     */
    public function show(Echeancier $echeancier)
    {
        //
        return view('echeanciers.show', compact('echeancier'));

        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Echeancier $echeancier)
    {
        //
        $services = Service::all();
        $beneficiaires = Beneficiaire::all();

        return view('echeanciers.edit', compact('echeancier', 'services','beneficiaires'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Echeancier $echeancier)
    {
        //
       
        $echeancier->update([
            'beneficiaire_id' => $request->beneficiaire_id,
            'designation' => $request->designation,
            'date_debut' => $request->date_debut.' 00:00:00',
            'date_fin' => $request->date_fin.' 00:00:00',
            'date_notif' => $request->date_notif.' 00:00:00',
          //  'etat' => $request->etat,
            'montant' => $request->montant,
            'observation' => $request->observation,
            'doc' => $this->storeDoc(),
            'service_id' => $request->service_id,
            'user_id' =>auth()->user()->id,        // auth()->user()->id
            ]);

         return redirect()->route('echeanciers.index')->with('success', 'échéancier mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Echeancier $echeancier)
    {
        //
       $echeancier->delete();
       return redirect()->route('echeanciers.index')->with('success', 'Rappel supprimé');

    }
    
     public function encours()
    {
        //
    //  dd('ok');
       $echeanciers= Echeancier::where('date_notif','>=',Carbon::today())->get();
        
     //  dd($contrats);
        return view('echeanciers.encours',compact('echeanciers'));

    }
    

     public function payer()
    {
       
       //
        // dd('ok');
        $echeanciers= Echeancier::where('date_notif','<',Carbon::today())->get();
        
        return view('echeanciers.payer',compact('echeanciers'));

    }
    

    private function storeDoc(){
        if(request('doc'))
        {
          return request()->file('doc')->store('contrats', 'public'); // $request->file('doc')->store('contrats', 'public')
        }
        return null;

    }
}
