<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PageBanner;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\ReviewService;

class ProductDetail extends Controller
{
    public function productDetail($id)
    {
        $bannerpage = PageBanner::where("id", 5)->first();
        $product = Product::with('reviews')->findOrFail($id);

        return view('Frontend.productdetailpage', compact('product', 'bannerpage'));
    }

    // ✅ Add this method to handle review submission
    public function submitReview(Request $request, $product_id, ReviewService $reviewService)
    {
        $reviewService->storeReview($request, $product_id);
        return redirect()->back()->with('success', 'Review submitted successfully!');
    }
}
