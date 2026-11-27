<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function store(Request $request){
        $product = Product::create([
             'name' => $request->name,
             'description' => $request->description,
             'price' => $request->price
        ]);

        return response()->json ([
            'message' => 'Product created successfully',
            'data' => $product
        ]);
    }

    public function index(){
        $products = Product::all();

        return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $products
        ]);
    }

    public function show($id){
        $products = Product::find($id);

        return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $products
        ]);
    }
    public function update(Request $request, $id){
        $product = Product::findOrFail($id);
        //  $product::update([
        //      'name' => $request->name,
        //      'description' => $request->description,
        //      'price' => $request->price
        //  ]);

        // prend en charge la mise à jour des champs du produit avec les nouvelles valeurs fournies dans la requête.
        // $product->update($request->all());
        
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->update();

         return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $product
         ]);
    }

    public function destroy($id){
        $product = Product::find($id);
        $product::destroy($id);

         return response()->json([
              'message' => 'Products deleted successfully',
            'data' => null
         ]);
      
    
}
}
