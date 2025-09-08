<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;


class AuthService
{
    //For Registration
    public function postRegistration(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
    }

    //For Login
    public function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email is not registered.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Incorrect password.');
        }


        Auth::login($user);
        return redirect()->route('admin.dashboard')->with('success', 'Logged in successfully!');
    }



    public function dashboard()
    {
        if (Auth::check()) {
$products=Product::get()->count();
$testimonials=Testimonial::get()->count();
$best_seller=Product::where('is_best', 1)->get()->count();

// dd($best_seller);

// dd($products);
            return view('Backend.admin-pages.dashboard',compact('products'
            ,'testimonials',
'best_seller'
        ));
        }

        return redirect('/admin/login')->with('error', 'Oops! You do not have access.');
    }


    // Logout
    public function logout()
    {
        Session::flush();
        Auth::logout();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }
}
