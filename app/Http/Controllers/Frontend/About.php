<?php

namespace App\Http\Controllers\Frontend;
use App\Models\Content;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PageBanner;

class About extends Controller
{
   public function about()
    {
$bannerpage=PageBanner::where(['id'=>1])->first();
$content_about = Content::where(['id' => 5])->first();
        return view("Frontend.about",compact("content_about" ,"bannerpage"));
    }
}
