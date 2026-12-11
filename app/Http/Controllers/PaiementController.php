<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function store(Request $request) {
        $paiement = Paiement::class::create([
            'id_paiement' => $request->id_paiement,
            'id_utilisateur' => $request->id_utlisateur,
            'id_commande' => $request->id_commande,
            'montant' => $request->montant
        ]);
        return response()->json ([
            'message' => 'Clients created successfully',
            'data' => $paiement
        ]);
    }

    public function index(){
        $paiement = Paiement::all();

        return response()->json([
            'message' => 'Commande retrieved successfully',
            'data' => $paiement
        ]);
    }

    public function show($id){
        $paiement = Paiement::find($id);

         return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $paiement
         ]);
    }
    public function update(Request $request, $id){
        $paiement = Paiement::class::findOrFail($id);

        $paiement->id_paiement = $request->id_paiement;
        $paiement->id_utilisateur = $request->id_utilisateur;
        $paiement->id_commande = $request->id_commande;
        $paiement->montant = $request->montant;

        $paiement->save();

        return response()->json([
            'message' => 'Paiement updated successfully',
            'data' => $paiement
        ]);
    }

    public function destroy($id){
        $paiement = Paiement::find($id);
        $paiement::destroy($id);

        return response()->json([
             'message' => 'Paiement deleted successfully',
            'data' => null
        ]);

    }
}