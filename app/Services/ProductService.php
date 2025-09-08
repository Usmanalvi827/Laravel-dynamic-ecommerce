<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductService
{
    //Data Insert
    public function dataInsert(Request $request)
    {
        // @dd($request->all());
        $request->validate([
            "name" => "required",
            "price" => "required",
            "description" => "required",
  "longdescription" => "required",  // ✅ Add this
            "status" => "required",
            "best" => "required",
            "image" => "required|image|mimes:jpg,png,jpeg|max:2048",
        ]);
        $file = $request->file('image');
        $path_logo = $file->store('uploads', 'public');

        //Save Record
        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;
$product->longdescription = $request->longdescription;
        $product->status = $request->status;
        $product->is_best = $request->best;
        $product->image = $path_logo;
        $product->save();
    }
    //Data Show In Listing
    public function getallData()
    {
        return DB::table('products')->get();
    }

public function EditMethod($id)
{
    return Product::findOrFail($id); // Eloquent way
}
public function updateMethod(Request $request, $id)
{
    $request->validate([
        "name"        => "required",
        "price"       => "required",
        "description" => "required",
"longdescription" => "required",

        "status"      => "required",
        "best"        => "required",
        "image"       => "nullable|image|mimes:jpg,png,jpeg|max:2048",
    ]);

    // Find the product
    $product = Product::findOrFail($id);

    // Update image if uploaded
    if ($request->hasFile('image')) {
        $product->image = $request->file('image')->store('uploads', 'public');
    }

    // Update other fields
    $product->name        = $request->name;
    $product->price       = $request->price;
    $product->description = $request->description;
$product->longdescription = $request->longdescription;

    $product->status      = $request->status;
    $product->is_best     = $request->best;

    $product->save();
}

public function deleteMehtod($id)
{
 $product = Product::findOrFail($id);
$product->delete();
}



}
