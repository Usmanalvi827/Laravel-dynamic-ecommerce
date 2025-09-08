<?php

namespace App\Services;

use App\Models\Content;
use Illuminate\Http\Request;

class ContentService
{
    public function getalldata()
    {
        return Content::all();
    }

    public function editData($id)
    {
        return Content::findOrFail($id);
    }

   public function updateMethod(Request $request, $id)
{
    $request->validate([
        "pagename"    => "nullable|string|max:255",
        "heading"     => "nullable|string|max:255",
        "text"        => "nullable|string",
        "description" => "nullable|string",
        "image"       => "nullable|image|mimes:jpg,png,jpeg|max:2048",
        "status"      => "required",
    ]);

    // Find the Content
    $content = Content::findOrFail($id);

    // ✅ Update image if uploaded
    if ($request->hasFile('image')) {
        $content->image = $request->file('image')->store('uploads', 'public');
    }

    // ✅ Always update other fields
    $content->pagename =  $request->pagename;
    $content->heading =  $request->heading;
    $content->text =  $request->text;
 $content->description = $request->description ?? '';
    $content->status =  $request->status;

    $content->save();
}

}
