<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;


class AuthController extends Controller
{
    public function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        //User
        if (Auth::guard('user')->attempt($credentials)) {
            if ($request->has('remember')) {
                Cookie::queue('usr_email', $request->email, 1440);
                Cookie::queue('usr_pwd', $request->password, 1440);
                return redirect()->route('user.dashboard')->with('success', 'You are logged in!');
            }
            return redirect()->route('user.dashboard')->with('success', 'You are logged in!');
        }
        return redirect("user/login")->with('error', 'Oppes! You have entered invalid credentials');
    }

    public function logout()
    {
        Auth::guard('user')->logout();
        return redirect()->route('user.login')->with('success', 'You Are LogOut!');
    }
}
