<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    public function store(Request $request) {
        $utlisateurs = Utilisateur::class::create ([
            'id' => $request->id,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' =>  $request->password
        ]);

        return response()->json ([
            'message' => 'Utilisateur created successfully',
            'data' => $utilisateurs
        ]);
    }

    public function index(){
        $utilisateurs = Utilisateur::all();

        return response()->json([
            'message' => 'Utilisateur retrieved successfully',
            'data' => $utilisateurs
        ]);
    }

    public function show($id){
        $utilisateurs = Utilisateur::find($id);

         return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $utilisateurs
         ]);
    }
    public function update(Request $request, $id){
        $utilisateurs = Utilisateur::class::findOrFail($id);

        $utilisateurs->id = $request->id;
        $utilisateurs->nom = $request->nom;
        $utilisateurs->email = $request->email;
        $utilisateurs->telephone = $request->telephone;
        $utilisateurs->password = $request->password;

        $utilisateurs->save();

        return response()->json([
            'message' => 'Utilisateur updated successfully',
            'data' => $utilisateurs
        ]);
    }

    public function destroy($id){
        $utilisateurs = Utilisateur::find($id);
        $utilisateurs::destroy($id);

        return response()->json([
             'message' => 'Utilisateur deleted successfully',
            'data' => null
        ]);

    }
}

        
