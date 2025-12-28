<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    public function index()
    {
        $vehicules = Vehicule::all();
        return view('vehicules.index', compact('vehicules'));
    }

    public function create()
    {
        return view('vehicules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'immatriculation'=>'required|unique:vehicules|max:20',
            'marque'=>'required|max:50',
            'modele'=>'required|max:50',
            'couleur'=>'required|max:30',
            'annee'=>'required|integer',
            'kilometrage'=>'required|integer',
            'carosserie'=>'required|max:50',
            'energie'=>'required|max:20',
            'boite'=>'required|max:20',
        ]);

        Vehicule::create($request->all());
        return redirect()->route('vehicules.index')->with('success', 'Véhicule ajouté !');
    }

    public function edit(Vehicule $vehicule)
    {
        return view('vehicules.edit', compact('vehicule'));
    }

    public function update(Request $request, Vehicule $vehicule)
    {
        $request->validate([
            'immatriculation'=>"required|max:20|unique:vehicules,immatriculation,$vehicule->id",
            'marque'=>'required|max:50',
            'modele'=>'required|max:50',
            'couleur'=>'required|max:30',
            'annee'=>'required|integer',
            'kilometrage'=>'required|integer',
            'carosserie'=>'required|max:50',
            'energie'=>'required|max:20',
            'boite'=>'required|max:20',
        ]);

        $vehicule->update($request->all());
        return redirect()->route('vehicules.index')->with('success','Véhicule modifié !');
    }

    public function destroy(Vehicule $vehicule)
    {
        $vehicule->delete();
        return redirect()->route('vehicules.index')->with('success','Véhicule supprimé !');
    }
}