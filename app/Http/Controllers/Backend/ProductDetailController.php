<?php

namespace App\Http\Controllers\Backend;
use App\Models\Review;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ReviewService;
// use App\Models\Review;
class ProductDetailController extends Controller
{
    //
public function submitReview(Request $request, $product_id, ReviewService $reviewService)
{
    $reviewService->storeReview($request, $product_id);
    return redirect()->back()->with('success', 'Review submitted successfully!');
}


public function index()
    {
        $reviews = Review::with('product')->latest()->get();
        return view('Backend.admin-pages.reviews', compact('reviews'));
    }

    // Delete review
    public function delete($id)
    {
        Review::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Review deleted successfully!');
    }


}
