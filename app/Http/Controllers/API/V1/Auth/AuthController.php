<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Models\User;
use App\Models\Admin;
use App\Traits\ImageTrait;
use Illuminate\Http\Request;
use App\Jobs\PicDropNotifications;
use App\Http\Controllers\Controller;
use App\Notifications\PicDropNotification;
use Illuminate\Support\Facades\{Hash, DB};
use App\Http\Requests\{CheckUserRequest, SignUpRequest, SignInRequest};

class AuthController extends Controller
{
    use ImageTrait;

    // public function checkUser(CheckUserRequest $request)
    // {
    //     $user = User::where(['phone' => $request->phone, 'phone_code' => $$request->phone_code])->first();

    //     if (!$user) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'User not found.'
    //         ], 404);
    //     }
    //     return response()->json([
    //         'status' => true,
    //         'message' => 'User found.',
    //         'data' => $user
    //     ], 200);
    // }

    public function signUp(SignUpRequest $request)
    {
        DB::beginTransaction();

        try {
            $imageName = null;
            if ($file = $request->file('image')) {
                $imageName = $this->saveImage($file, 'user/');
            }

            $user = User::create([
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'image' => $imageName,
                'password' => Hash::make($request->firstname),
                'phone_code' => $request->phone_code,
                'phone' => $request->phone,
                'device_token' => $request->device_token ?? null,
            ]);

            // $url = route('admin.users');
            // dispatch(new PicDropNotifications($user,'New User Signed Up', 'user_signup', $url));

            //Send Welcome Email
            $user->notify(new PicDropNotification($user, 'user'));

            //Save For Admin
            $admin = Admin::first();
            if ($admin) {
                $url = route('admin.users');
                $admin->notify(new PicDropNotification($user, 'admin', 'New User Signed Up', 'user_signup', $url));
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'User Signed Up Successfully',
                'data' => $user
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'status' => false,
                'message' => 'Sign Up failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function signIn(SignInRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::where(['phone' => $request->phone, 'phone_code' => $request->phone_code])->first();

            if (!$user) {
                return response()->json(['status' => false, 'message' => 'User not found.'], 404);
            }

            //Update device token if provided
            if ($request->device_token && $request->device_token !== $user->device_token) {
                $user->device_token = $request->device_token;
                $user->save();
            }

            // Create a new token for the user
            $token = $user->createToken('user-token')->plainTextToken;

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Sign In successful.',
                'token' => $token,
                'user' => $user
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'status' => false,
                'message' => 'Sign In failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
