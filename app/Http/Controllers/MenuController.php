<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function store(Request $request) {
        $menu = Menu::create([
            'id_menu' => $request->id_menu,
            'nom_menu' => $request->nom_menu,
            'description' => $request->description,
            'prix' => $request->prix
        ]);

          return response()->json ([
            'message' => 'Menu created successfully',
            'data' => $menu
        ]);
    }

    public function index(){
        $menu = Menu::all();

        return response()->json([
            'message' => 'Menu retrieved successfully',
            'data' => $menu
        ]);
    }

    public function show($id){
        $menu = Menu::find($id);

         return response()->json([
            'message' => 'Menu retrieved successfully',
            'data' => $menu
         ]);
    }
    public function update(Request $request, $id){
        $menu = Menu::class::findOrFail($id);

        $menu->id_menu = $request->id_menu;
        $menu->nom_menu = $request->nom_menu;
        $menu->description = $request->description;
        $menu->prix = $request->prix;

        $menu->save();

        return response()->json([
            'message' => 'Menu updated successfully',
            'data' => $menu
        ]);
    }

    public function destroy($id){
        $menu = Menu::find($id);
        $menu::destroy($id);

        return response()->json([
             'message' => 'Paiement deleted successfully',
            'data' => null
        ]);

    }
}

