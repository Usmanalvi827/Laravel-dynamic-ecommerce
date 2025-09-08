<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Controllers\Controller;
use App\Models\PageBanner;
use App\Models\Content;
use App\Models\Product;



class Products extends Controller
{
    public function products()
    {
        $bannerpage = PageBanner::where(['id' => 2])->first();
        $products_content = Content::where(['id' => 7])->first();
        $product = Product::where('status', 1)->get();

        return view("Frontend.products", compact("bannerpage", "products_content", "product"));
    }
}
