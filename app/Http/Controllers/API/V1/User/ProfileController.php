<?php

namespace App\Http\Controllers\API\V1\User;

use App\Models\{User, Page};
use App\Traits\ImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\{UpdateProfileRequest, AddressRequest};

class ProfileController extends Controller
{
    use ImageTrait;

    public function profile(Request $request)
    {
        $user = User::findOrFail($request->user()->id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'message' => 'User retrieved successfully.',
            'data' => $user
        ], 200);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::findOrFail($request->user()->id);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            if ($file = $request->file('image')) {
                $imageName = $this->updateImage($file, $user->image, 'user/');
            } else {
                $imageName = $user->image;
            }

            // Update user profile
            $user->update([
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'image' => $imageName ?? '',
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Profile updated successfully.',
                'data' => $user
            ], 200);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'status' => false,
                'message' => 'Profile update failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function addAddress(AddressRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::findOrFail($request->user()->id);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            $user->addresses()->create([
                'address' => $request->address,
                'house_detail' => $request->house_detail,
                'pincode' => $request->pincode,
                'name' => $request->name,
                'phone_code' => $request->phone_code,
                'phone' => $request->phone,
                'use_my_number' => $request->use_my_number ?? 0,
                'label' => $request->label ?? 'home',
                'latitude' => $request->latitude,
                'longitude' => $request->longitude
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Address added successfully.',
                'data' => $user->addresses
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'Address addition failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateAddress(AddressRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($request->user()->id);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            if (!$request->id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Address ID is required.'
                ], 400);
            }

            $address = $request->user()->addresses()->findOrFail($request->id);

            $address->update([
                'address' => $request->address,
                'house_detail' => $request->house_detail,
                'pincode' => $request->pincode,
                'name' => $request->name,
                'phone_code' => $request->phone_code,
                'phone' => $request->phone,
                'use_my_number' => $request->use_my_number ?? 0,
                'label' => $request->label ?? 'home',
                'latitude' => $request->latitude,
                'longitude' => $request->longitude
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Address updated successfully.',
                'data' => $address
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => 'Address update failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function removeAddress(Request $request)
    {
        $address = $request->user()->addresses()->findOrFail($request->id);

        $address->delete();

        return response()->json([
            'status' => true,
            'message' => 'Address removed successfully.'
        ], 200);
    }

    public function toggleNotification(Request $request)
    {
        $user = User::findOrFail($request->user()->id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $user->update([
            'notification' => $user->notification ? 0 : 1
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Notification preference updated successfully.',
            'notification' => $user->notification
        ], 200);
    }


    public function termsConditions()
    {
        $termsConditions = Page::where('name', 'Terms_Conditions')->first();

        if (!$termsConditions) {
            return response()->json([
                'status' => false,
                'message' => 'Terms and Conditions not found.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Terms and Conditions retrieved successfully.',
            'data' => $termsConditions
        ], 200);
    }

    public function privacyPolicy()
    {
        $privacyPolicy = Page::where('name', 'Privacy_Policy')->first();

        if (!$privacyPolicy) {
            return response()->json([
                'status' => false,
                'message' => 'Privacy Policy not found.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Privacy Policy retrieved successfully.',
            'data' => $privacyPolicy
        ], 200);
    }

    public function faqs()
    {
        $faqs = Page::where('name', 'FAQs')->first();

        if (!$faqs) {
            return response()->json([
                'status' => false,
                'message' => 'FAQs page found.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'FAQs retrieved successfully.',
            'data' => $faqs
        ], 200);
    }

    public function signOut(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Signed out successfully.',
        ], 200);
    }
}
