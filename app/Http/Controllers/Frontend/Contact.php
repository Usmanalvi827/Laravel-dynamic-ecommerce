<?php

namespace App\Http\Controllers\Frontend;
use App\Models\Content;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PageBanner;

class Contact extends Controller
{
    public function contact()
    {
$bannerpage=PageBanner::where(['id'=>4])->first();

$content_contact = Content::where(['id' => 6])->first();
        return view("Frontend.contact",compact("content_contact","bannerpage"));
    }
}
