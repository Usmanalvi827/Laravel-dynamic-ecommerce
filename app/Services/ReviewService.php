<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewService
{
    public function storeReview(Request $request, $product_id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'review' => 'required|string',
        ]);

        return Review::create([
            'product_id' => $product_id,
            'name' => $request->name,
            'review' => $request->review,
        ]);
    }
}
