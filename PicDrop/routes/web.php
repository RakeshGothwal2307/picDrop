<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\Auth\AuthController as UserAuthController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\Admin\Auth\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\{SettingController, UserController, ServiceController, PageController};

//====================== Admin Login =====================//
Route::group(['middleware' => ['guest:admin'], 'prefix' => 'admin', 'as' => 'admin.'], function () {

    // ✅ Authentication Views
    Route::view('sign-up', 'admin.auth.signup')->name('signup');
    Route::view('sign-in', 'admin.auth.signin')->name('signin');
    Route::view('forgot-password', 'admin.auth.forgot-password')->name('forgot.password');
    Route::view('reset-password/{token}', 'admin.auth.reset-password')->name('reset.password');

    // ✅ Authentication Actions
    Route::controller(AdminAuthController::class)->group(function () {
        Route::post('sign-in', 'Signin')->name('signin.post');
        Route::post('sign-up', 'Signup')->name('signup.post');
        Route::post('forgot-password', 'forgotPassword')->name('forgot.password.post');
        Route::post('reset-password', 'resetPassword')->name('reset.password.post');
    });
});


//====================== Admin Other Routes =====================//
Route::group(['prefix' => 'admin', 'middleware' => 'admin', 'as' => 'admin.'], function () {

    // ✅ Admin Auth Routes
    Route::controller(AdminAuthController::class)->group(function () {
        Route::get('sign-out', 'logout')->name('sign.out');
    });

    // ✅ Profile Routes
    Route::controller(AdminProfileController::class)->group(function () {
        Route::get('dashboard', 'dashboard')->name('dashboard');
        Route::get('my-profile', 'profile')->name('edit.profile');
        Route::post('update/info', 'updateInfo')->name('update.info');
        Route::post('/verify-password', 'verifyPassword')->name('verify.password');
        Route::post('update/password', 'updatePassword')->name('update.password');
        Route::delete('/delete-account', 'deleteAccount')->name('delete.account');
        Route::get('notifications', 'notifications')->name('notifications');
        Route::post('notifications/mark-as-read', 'markAsRead')->name('notifications.mark.as.read');
        Route::get('notifications/mark-all-as-read', 'markAllAsRead')->name('notifications.mark.all.as.read');
        Route::get('notifications/delete/{id}', 'deleteNotification')->name('notifications.delete');
        Route::get('notifications/delete-all', 'deleteAllNotifications')->name('notifications.delete.all');
    });

    // ✅ Settings Routes
    Route::view('/setting', 'admin.settings.setting')->name('setting');
    Route::controller(SettingController::class)->group(function () {
        Route::post('/setting', 'setting')->name('setting.update');
        Route::get('/database/download', 'downloadDatabase')->name('database.download');
    });

    // ✅ Users Routes
    Route::controller(UserController::class)->group(function () {
        Route::get('users', 'index')->name('users');
        Route::post('user/store', 'store')->name('user.store');
        Route::get('user/destroy/{id}', 'destroy')->name('user.destroy');
        Route::post('user/update', 'update')->name('user.update');
        Route::post('user/check-email', 'check_email')->name('checkemail');
    });

    // ✅ Category Routes
    Route::controller(ServiceController::class)->group(function () {
        Route::get('service', 'index')->name('service');
        Route::post('service/store', 'store')->name('service.store');
        Route::get('service/destroy/{id}', 'destroy')->name('service.destroy');
        Route::post('service/update', 'update')->name('service.update');
        Route::post('service/check', 'checkService')->name('service.check');
    });    

    // ✅ Page Routes
    Route::controller(PageController::class)->group(function () {
        Route::get('pages', 'index')->name('pages');
        Route::post('pages/update', 'update')->name('pages.update');
    });
});


//====================== User Sign Up And Sign In  =====================//
Route::group(['middleware' => ['guest:user'], 'prefix' => 'user', 'as' => 'user.'], function () {

    // ✅ Authentication Views
    Route::view('sign-up', 'user.auth.signup')->name('signup');
    Route::view('sign-in', 'user.auth.signin')->name('signin');
    Route::view('forgot-password', 'user.auth.forgot-password')->name('forgot.password');
    Route::view('reset-password/{token}', 'user.auth.reset-password')->name('reset.password');

    // ✅ Authentication Actions
    Route::controller(UserAuthController::class)->group(function () {
        Route::post('sign-in', 'Signin')->name('signin.post');
        Route::post('sign-up', 'Signup')->name('signup.post');
        Route::post('forgot-password', 'forgotPassword')->name('forgot.password.post');
        Route::post('reset-password', 'resetPassword')->name('reset.password.post');
    });
});

//====================== User Other Routes =====================//
Route::group(['prefix' => 'user', 'middleware' => 'user', 'as' => 'user.'], function () {

    // ✅ User Auth Routes
    Route::controller(UserAuthController::class)->group(function () {
        Route::get('sign-out', 'logout')->name('sign.out');
    });

    // ✅ Profile Routes
    Route::controller(UserProfileController::class)->group(function () {
        Route::get('dashboard', 'dashboard')->name('dashboard');
        Route::get('my-profile', 'profile')->name('edit.profile');
        Route::post('update/info', 'updateInfo')->name('update.info');
        Route::post('/verify-password', 'verifyPassword')->name('verify.password');
        Route::post('update/password', 'updatePassword')->name('update.password');
        Route::delete('/delete-account', 'deleteAccount')->name('delete.account');
    });
});

//====================== Website Routes =====================//
Route::view('/', 'welcome')->name('home');
