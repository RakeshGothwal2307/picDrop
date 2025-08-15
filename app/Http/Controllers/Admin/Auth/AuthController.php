<?php

namespace App\Http\Controllers\Admin\Auth;

use Carbon\Carbon;
use App\Models\Admin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PasswordReset;
use App\Mail\PicDropMailer;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;


class AuthController extends Controller
{
    public function Signup(Request $request)
    {
        // Validate request
        $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);

        // Create admin user
        $admin = Admin::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Automatically log in the user
        Auth::guard('admin')->login($admin);

        return redirect()->route('admin.dashboard')->with('success', 'Account Created Successfully!');
    }
    public function Signin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        //Admin
        if (Auth::guard('admin')->attempt($credentials)) {
            if ($request->has('remember')) {
                Cookie::queue('admin_email', $request->email, 1440);
                Cookie::queue('admin_pwd', $request->password, 1440);
                return redirect()->route('admin.dashboard')->with('welcome', 'Welcome to Admin Dashboard!');
            }
            return redirect()->route('admin.dashboard')->with('welcome', 'Welcome to Admin Dashboard!');
        }
        return redirect()->route('admin.signin')->with('error', 'Oppes! You have entered invalid credentials');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins',
        ]);

        $exist = PasswordReset::where(['email' => $request->email])->first();

        if ($exist) {
            return back()->with('error', 'You have already been sent an email. Please check your email!');
        }

        $token = Str::random(64);

        PasswordReset::create([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
        // Send reset password email
        Mail::to($request->email)->send(new PicDropMailer('email.password_reset', ['token' => $token], 'Reset Password'));

        return back()->with('success', 'We have emailed you the password reset link!');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);

        $updatePassword = PasswordReset::where(['email' => $request->email, 'token' => $request->token])->first();
        if (!$updatePassword) {
            return back()->with('error', 'Invalid token!');
        }

        $admin = Admin::where('email', $request->email)->first();

        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        PasswordReset::where(['email' => $request->email])->delete();

        return redirect()->route('admin.signin')->with('success', 'Password has been changed successfully! You can now log in with your new password.');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.signin')->with('success', 'You Are Signed Out.');
    }
}
