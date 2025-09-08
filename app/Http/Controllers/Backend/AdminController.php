<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;


use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function dashboard()
    {

        // $bestSellersCount = Product::where('is_best_seller', true)->count();

        return view('Backend.admin-pages.dashboard');
    }
}






