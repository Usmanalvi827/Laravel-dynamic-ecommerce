<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //
    public function productForm()
    {
        return view("Backend.admin-pages.productform");
    }

    // public function productTable()
    //     {
    //         return view("Backend.admin-pages.productlisting");
    //     }

    public function dataInsert(Request $request)
    {
        $product = new ProductService();
        $product->dataInsert($request);
        return redirect()->back()->with('message', 'Product saved successfully!');
    }


    public function productTable()
    {
        $product = new ProductService();
        $product_data = $product->getallData();
        return view("Backend.admin-pages.productlisting", compact('product_data'));
    }

    public function EditMethod(string $id)
    {
        $product = new ProductService();
        $product_data = $product->EditMethod($id);
        return view("Backend.admin-pages.productsupdate", compact('product_data'));
    }


    public function updateMethod(Request $request, string $id)
    {
        $productService = new ProductService();
        $productService->updateMethod($request, $id);

        return redirect()->route('producttable')->with('message', 'Product updated successfully!');
    }

    public function deleteMehtod(string $id)
    {
        $productService = new ProductService();
        $productService->deleteMehtod($id);
        return redirect()->route('producttable')->with('message', 'Product deleted successfully!');
    }

    public function activeInactive($id)
    {
        $product = Product::findOrFail($id);
        if ($product->is_best == 1) {
            $product->is_best = 0;
            $product->save();
            // dd('here');
        } else {
            $product->is_best = 1;
            $product->save();
            // dd('no');
        }
        return redirect()->back();
    }

    public function productsStatusactive($id)
    {
        $product = Product::findOrFail($id);
// dd($product);
        if ($product->status == 1) {
//Execution--->>>
            $product->status = 0;
            // dd('here');
            $product->save();
        } else {
            $product->status = 1;
// dd('no');
            $product->save();
        }
        return redirect()->back();
    }
}
