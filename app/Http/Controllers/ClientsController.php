<?php

namespace App\Http\Controllers;

use App\Models\Clients;
use Illuminate\Http\Request;

class ClientsController extends Controller
{
    public function store(Request $request){
        $clients = Clients::create([
            'firstname' => $request->firstname,
            'latname' => $request->lastname,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' =>  $request->address
        ]);

        return response()->json ([
            'message' => 'Clients created successfully',
            'data' => $clients
        ]);
    }

    public function index(){
        $clients = Clients::all();

        return response()->json([
            'message' => 'Clients retrieved successfully',
            'data' => $clients
        ]);
    }

    public function show($id){
        $clients = Clients::find($id);

         return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $clients
         ]);
    }
    public function update(Request $request, $id){
        $clients = Clients::class::findOrFail($id);

        $clients->firstname = $request->firstname;
        $clients->lastname = $request->lastname;
        $clients->email = $request->email;
        $clients->phone = $request->phone;
        $clients->address = $request->address;

        $clients->save();

        return response()->json([
            'message' => 'Clients updated successfully',
            'data' => $clients
        ]);
    }

    public function destroy($id){
        $clients = Clients::find($id);
        $clients::destroy($id);

        return response()->json([
             'message' => 'Clients deleted successfully',
            'data' => null
        ]);

    }
}
