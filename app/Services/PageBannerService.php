<?php

namespace App\Services;

use App\Models\PageBanner;
use Illuminate\Http\Request;

class PageBannerService
{
public function getalldata()
{
 return PageBanner::all();
}

    public function editData($id)
    {
        return PageBanner::findOrFail($id); // Eloquent way
    }

public function updateMethod(Request $request, $id)
{
    $request->validate([
        'heading' => 'nullable|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required|in:0,1',
    ]);

$banner = PageBanner::findOrFail($id);

 $banner->heading = $request->heading;
    $banner->status = $request->status;

    if ($request->hasFile('image')) {
        $banner->image = $request->file('image')->store('uploads', 'public');
    }

    $banner->save();


}

}
