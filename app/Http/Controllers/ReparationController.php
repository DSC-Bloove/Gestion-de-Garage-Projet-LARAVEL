<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Vehicule;
use App\Models\Technicien;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
    public function index()
    {
        $reparations = Reparation::with('vehicule','techniciens')->get();
        return view('reparations.index', compact('reparations'));
    }

    public function create()
    {
        $vehicules = Vehicule::all();
        $techniciens = Technicien::all();
        return view('reparations.create', compact('vehicules','techniciens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicule_id'=>'required|exists:vehicules,id',
            'date'=>'required|date',
            'duree_main_oeuvre'=>'required|max:50',
            'objet_reparation'=>'required',
            'techniciens'=>'required|array'
        ]);

        $reparation = Reparation::create($request->only('vehicule_id','date','duree_main_oeuvre','objet_reparation'));
        $reparation->techniciens()->sync($request->techniciens);

        return redirect()->route('reparations.index')->with('success','Réparation ajoutée !');
    }

    public function edit(Reparation $reparation)
    {
        $vehicules = Vehicule::all();
        $techniciens = Technicien::all();
        return view('reparations.edit', compact('reparation','vehicules','techniciens'));
    }

    public function update(Request $request, Reparation $reparation)
    {
        $request->validate([
            'vehicule_id'=>'required|exists:vehicules,id',
            'date'=>'required|date',
            'duree_main_oeuvre'=>'required|max:50',
            'objet_reparation'=>'required',
            'techniciens'=>'required|array'
        ]);

        $reparation->update($request->only('vehicule_id','date','duree_main_oeuvre','objet_reparation'));
        $reparation->techniciens()->sync($request->techniciens);

        return redirect()->route('reparations.index')->with('success','Réparation modifiée !');
    }

    public function destroy(Reparation $reparation)
    {
        $reparation->delete();
        return redirect()->route('reparations.index')->with('success','Réparation supprimée !');
    }
}