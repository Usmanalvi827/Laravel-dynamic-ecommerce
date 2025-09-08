<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\HomeBanner;
use Illuminate\Http\Request;

class BannerService
{
    public function DataInsert(Request $request)
    {
        // @dd($request->all());
        $request->validate([
            "name" => "required",
            "text" => "required",
            "logo"  => "required|image|mimes:jpg,png,jpeg|max:2048",
            "banner_image" => "required|image|mimes:jpg,png,jpeg|max:2048",
            "status" => "required",
        ]);

        $file = $request->file('logo');
        $path_logo = $file->store('uploads', 'public');

        $file = $request->file('banner_image');
        $path_banner = $file->store('uploads', 'public');


        $banner_save = new HomeBanner();
        $banner_save->pagename   = $request->name;
        $banner_save->bannerText   = $request->text;
        $banner_save->bannerlogo   = $path_logo;
        $banner_save->bannerimage   = $path_banner;
        $banner_save->status   = $request->status;
        $banner_save->save();
    }

    public function getData()
    {
        return DB::table('home_banners')->get();
    }

public function DeleteMethod($id){
  return DB::table('home_banners')->where('id', $id)->delete();
}

//Show-Filds-Banner
public function EditMethod($id){
    return DB::table('home_banners')->where('id', $id)->first();
}


public function UpdateMethod(Request $request, $id)
{
    $request->validate([
        "name" => "required",
        "text" => "required",
        "status" => "required",
        "logo" => "nullable|image|mimes:jpg,png,jpeg|max:2048",
        "banner_image" => "nullable|image|mimes:jpg,png,jpeg|max:2048",
    ]);

    $banner = HomeBanner::findOrFail($id); // Fetch existing record

    // Check and update logo if a new file is uploaded
    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $banner->bannerlogo = $file->store('uploads', 'public');
    }

    // Check and update banner image if a new file is uploaded
    if ($request->hasFile('banner_image')) {
        $file = $request->file('banner_image');
        $banner->bannerimage = $file->store('uploads', 'public');
    }

    // Update other fields
    $banner->pagename = $request->name;
    $banner->bannerText = $request->text;
    $banner->status = $request->status;

    $banner->save();
}


}
