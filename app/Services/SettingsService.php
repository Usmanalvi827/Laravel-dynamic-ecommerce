<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;

class SettingsService
{
    //Data-Insert
    public function DataInsert(Request $request)
    {
        // @dd($request);
        // Validate
        $request->validate([
            "top_notice"     => "required",
            "ft_text_1"      => "required",
            "ft_text_2"      => "required",
            "logo"           => "required|image|mimes:jpg,png,jpeg|max:2048",
            "email_logo"     => "required|image|mimes:jpg,png,jpeg|max:2048",
            "website_name"   => "required",
            "email"          => "required|email",
            "phone"          => "required",
            "footer_text"    => "required",
            "card_images"    => "nullable",
            "facebook"       => "required",
            "instagram"      => "required",
            "twitter"        => "required",
            "linkedin"       => "required",
 'address' => "required",
        ]);

        $file = $request->file('logo');
        $path_logo = $file->store('uploads', 'public');

        $file = $request->file('email_logo');
        $path_email = $file->store('uploads', 'public');

        // Save record
        $setting = new GeneralSetting();
        $setting->top_notice    = $request->top_notice;
        $setting->ft_text_1 = $request->ft_text_1;
        $setting->ft_text_2 = $request->ft_text_2;
        $setting->logo          = $path_logo;
        $setting->email_logo = $path_email;
        $setting->website_name  = $request->website_name;
        $setting->email         = $request->email;
        $setting->phone         = $request->phone;
        $setting->footer_text   = $request->footer_text;
        $setting->card_images    = $request->card_images;
        $setting->facebook  = $request->facebook;
        $setting->instagram  = $request->instagram;
        $setting->linkedin  = $request->linkedin;
        $setting->twitter  = $request->twitter;
        $setting->address = $request->address;
        $setting->save();
    }

    //Data-Show-In-Listing
    public function getAllSettings()
    {
        return DB::table('general_settings')->get();
    }


//Show-Filds-Banner
public function EditMethod($id){
    return DB::table('general_settings')->where('id', $id)->first();
}

public function UpdateMethod(Request $request, $id)
{
    $rules = [
        "top_notice"     => "required",
        "ft_text_1"      => "required",
        "ft_text_2"      => "required",
        "website_name"   => "required",
        "email"          => "required|email",
        "phone"          => "required",
        "footer_text"    => "required",
        "card_images"    => "nullable|image|mimes:jpg,png,jpeg|max:2048",
        "facebook"       => "required",
        "instagram"      => "required",
        "twitter"        => "required",
        "linkedin"       => "required",
        "address"        => "required",
    ];

    if ($request->hasFile('logo')) {
        $rules['logo'] = 'image|mimes:jpg,png,jpeg|max:2048';
    }

    if ($request->hasFile('email_logo')) {
        $rules['email_logo'] = 'image|mimes:jpg,png,jpeg|max:2048';
    }

    $request->validate($rules);

    $setting = GeneralSetting::findOrFail($id);

    if ($request->hasFile('logo')) {
        $setting->logo = $request->file('logo')->store('uploads', 'public');
    }

    if ($request->hasFile('email_logo')) {
        $setting->email_logo = $request->file('email_logo')->store('uploads', 'public');
    }

    if ($request->hasFile('card_images')) {
        $setting->card_images = $request->file('card_images')->store('uploads', 'public');
    }

    $setting->top_notice    = $request->top_notice;
    $setting->ft_text_1     = $request->ft_text_1;
    $setting->ft_text_2     = $request->ft_text_2;
    $setting->website_name  = $request->website_name;
    $setting->email         = $request->email;
    $setting->phone         = $request->phone;
    $setting->footer_text   = $request->footer_text;
    $setting->facebook      = $request->facebook;
    $setting->instagram     = $request->instagram;
    $setting->linkedin      = $request->linkedin;
    $setting->twitter       = $request->twitter;
    $setting->address       = $request->address;

    $setting->save();
}



}
