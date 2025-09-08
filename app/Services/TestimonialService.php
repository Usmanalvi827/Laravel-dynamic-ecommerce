<?php

namespace App\Services;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialService
{
    public function dataInsert(Request $request)
    {
        // @dd($request->all());
        $request->validate([
            "name" => "required",
            "designation" => "required",
            "image" => "required|image|mimes:jpg,png,jpeg|max:2048",
            "rating" => "required",
            "message" => "required",
            "status" => "required",
        ]);

        $file = $request->file('image');
        $path_logo = $file->store('uploads', 'public');

        $testi = new Testimonial();
        $testi->name = $request->name;
        $testi->designation = $request->designation;
        $testi->image = $path_logo;
        $testi->rating = $request->rating;
        $testi->message = $request->message;
        $testi->status = $request->status;
        $testi->save();
    }

    public function getalldata()
    {
        return Testimonial::all();
    }

    public function editData($id)
    {
        return Testimonial::findOrFail($id); // Eloquent way
    }

    public function updateMethod(Request $request, $id)
    {
        $request->validate([
            "name" => "required",
            "designation" => "required",
           "image" => "nullable|image|mimes:jpg,png,jpeg|max:2048",
            "rating" => "required",
            "message" => "required",
            "status" => "required",
        ]);

        // Find the Testimonial By Using ID
        $testi = Testimonial::findOrFail($id);

        // Update image if uploaded
        if ($request->hasFile('image')) {
    $testi->image = $request->file('image')->store('uploads', 'public');
}

        // Update other fields
        $testi->name = $request->name;
        $testi->designation = $request->designation;
        $testi->rating = $request->rating;
        $testi->message = $request->message;
        $testi->status = $request->status;
        $testi->save();
    }
}
