<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\PageBanner;

class CartController extends Controller
{


    public function showCart()
    {
        $bannerpage = PageBanner::where(['id' => 6])->first();
        return view('Frontend.cart', compact("bannerpage"));
    }

    public function removeItem($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product removed from cart.');
    }



    public function addToCart(Request $request, $id)
    {
        // 1. Get product
        $product = Product::findOrFail($id);
        // @dd($product);

        // 2. Get cart from session or create empty array
        $cart = session()->get('cart', []);
        // @dd($cart);


        // @dd(isset($cart[$id]));

        // 3. If product already in cart, update quantity
        if (isset($cart[$id])) {
            // @dd($cart[$id]['quantity'] += $request->quantity ?? 1);
            $cart[$id]['quantity'] += $request->quantity ?? 1;
        } else {
            // 4. If not in cart, add it
            // @dd( $cart[$id] = [
            //                 "name" => $product->name,
            //                 "price" => $product->price,
            //                 "image" => $product->image,
            //                 "quantity" => $request->quantity ?? 1
            // ]);
            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "image" => $product->image,
                "quantity" => $request->quantity ?? 1
            ];
        }

        // 5. Save back to session
        session()->put('cart', $cart);

        // 6. Redirect with success
        return redirect()->back()->with('success', 'Product added to cart!');
    }
}
