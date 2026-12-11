<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function store(Request $request) {
         $commande = Commande::create([
            'id_commande' => $request->id_commande,
            'prix_unitaire' => $request->prix_unitaire,
            'quantite' => $request->quantite,
        ]);

        return response()->json ([
            'message' => 'Clients created successfully',
            'data' => $commande
        ]);
    }

    public function index(){
        $commande = Commande::all();

        return response()->json([
            'message' => 'Commande retrieved successfully',
            'data' => $commande
        ]);
    }

    public function show($id){
        $commande = Commande::find($id);

         return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $commande
         ]);
    }
    public function update(Request $request, $id){
        $commande = Commande::class::findOrFail($id);

        $commande->id_commande = $request->id_commande;
        $commande->prix_unitaire = $request->prix_unitaire;
        $commande->quantite = $request->quantite;
        

        $commande->save();

        return response()->json([
            'message' => 'Commande updated successfully',
            'data' => $commande
        ]);
    }

    public function destroy($id){
        $commande = Commande::find($id);
        $commande::destroy($id);

        return response()->json([
             'message' => 'Clients deleted successfully',
            'data' => null
        ]);

    }
}

  