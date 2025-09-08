<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;



class AuthController extends Controller
{
    //
    public function loginPage()
    {
        return view('Backend.Auth.login');
    }

    public function signin()
    {
        return view('Backend.Auth.signin');
    }

    // For SignIn
    public function postRegistration(Request $request)
    {
        $user = new AuthService();
        $user->postRegistration($request);
        return redirect()->route('admin.login')->with('success', 'Registered successfully! Please login.');
    }

    //For Login
public function postLogin(Request $request)
    {
        $user = new AuthService();
        return $user->postLogin($request);
    }




}
