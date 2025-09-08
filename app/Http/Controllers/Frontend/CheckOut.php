<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PageBanner;


class CheckOut extends Controller
{
    public function checkout()
    {
        $bannerpage = PageBanner::where(['id' => 3])->first();
        return view("Frontend.checkout", compact("bannerpage"));
    }
}
