<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\Auth\AuthController;
use App\Http\Controllers\API\V1\User\ProfileController;


// API routes for authentication
Route::middleware('guest:sanctum')->prefix('auth')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        // Route::post('check-user', 'checkUser');
        Route::post('sign-up', 'signUp');
        Route::post('sign-in', 'signIn');
    });
});


// User profile and sign-out routes        
Route::middleware('auth:sanctum')->prefix('user')->group(function () {

    // User profile routes
    Route::controller(ProfileController::class)->group(function () {
        Route::get('profile', 'profile');
        Route::put('update-profile', 'updateProfile');
        Route::post('add-address', 'addAddress');
        Route::post('update-address', 'updateAddress');
        Route::get('remove-address', 'removeAddress');
        Route::post('toggle-notification', 'toggleNotification');  
        
        Route::get('terms-conditions', 'termsConditions');
        Route::get('privacy-policy', 'privacyPolicy');
        Route::get('faqs', 'faqs');
    
        Route::post('sign-out', 'signOut');
    });
});

