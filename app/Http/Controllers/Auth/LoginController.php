<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // Redirect after login
    protected function redirectTo()
    {
        if (auth()->user()->type == 'doctor') {
            return '/doctor/dashboard';
        }

        return '/admin/dashboard';
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username()
    {
        return 'email';
    }

    public function showLogin()
    {
        return view('auth.login');
    }
    // Custom failed message
    protected function sendFailedLoginResponse(Request $request)
    {
        return back()->with('error', 'Invalid Email or Password');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        return redirect('/login')->with('logout', 'Logged out successfully');
    }
}
