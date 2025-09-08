<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Testimonial;
use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\HomeBanner;
use App\Models\Product;

class Index extends Controller
{
    public function index()
    {
        $banner = HomeBanner::where('status', 1)->get();
        $product = Product::where('status', 1)->limit(4)->get();
        $best = Product::where(['status' => 1, 'is_best' => 1])->get();
        $testimonail = Testimonial::where('status', 1)->get();

        $content = Content::where(['pagename' => 'Home Page'])->get();

// @dd($content->all());

        // $content[0]
        return view("Frontend.index", compact(
            "banner",
            'product',
            "best",
            "testimonail",
            "content"
        ));
    }
}
