<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Admin, User, Service};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Rules\MatchAdminOldPassword;
use Illuminate\Support\Facades\Hash;
use App\Traits\{ImageTrait};



class ProfileController extends Controller
{
    use ImageTrait;

    public function dashboard()
    {
        $user = User::count();
        $service = Service::count();

        return view('admin.dashboard', compact('user', 'service'));
    }

    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile.profile', compact('admin'));
    }

    public function updateInfo(Request $request)
    {
        $id = Auth::guard('admin')->user()->id;
        $admin = Admin::findOrFail($id);

        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'image' => 'nullable|image|max:2048',
            'phone' => 'nullable',
            'address' => 'nullable|string|max:255',
        ]);

        // Handle image update
        $imageName = $admin->image; // Keep existing image
        if ($file = $request->file('image')) {
            $imageName = $this->updateImage($file, $admin->image, 'admin/profile/');
        }

        // Update admin details
        $admin->update([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'image' => $imageName,
            'address' => $request->address,
            'phone' => $request->phone
        ]);

        return back()->with('success', 'Profile Updated Successfully!');
    }


    public function verifyPassword(Request $request)
    {
        $currentPassword = $request->input('current_password');
        if (Hash::check($currentPassword, auth()->guard('admin')->user()->password)) {
            return response()->json(['valid' => true]);
        } else {
            return response()->json(['valid' => false]);
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchAdminOldPassword],
            'password' => 'required|same:confirm_password',
            'confirm_password' => 'required_with:password|same:password|min:6'
        ]);
        #Update the new Password        
        Admin::find(auth()->guard('admin')->user()->id)->update(['password' => Hash::make($request->password)]);

        return back()->with('success', "Password Changed!");
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        $user = Auth::guard('admin')->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        // Delete the admin's image if it exists
        if ($user->image) {
            $this->removeImage($user->image, 'admin/profile/');
        }
        // Delete the admin account
        $user->delete();

        // Log out the admin
        Auth::guard('admin')->logout();

        return to_route('admin.login')->with('success', 'Account Deleted!');
    }

    public function notifications()
    {
        $admin = Auth::guard('admin')->user();
        $notifications = $admin->notifications()->latest()->get();
        $unreadCount = $admin->unreadNotifications->count();
        return view('admin.profile.notifications', compact('notifications', 'unreadCount'));
    }

    public function markAsRead(Request $request)
    {
        $notification = Auth::guard('admin')->user()->notifications()->find($request->id);
        if ($notification) {
            $notification->markAsRead();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'Notification not found.']);
    }

    public function markAllAsRead()
    {
        Auth::guard('admin')->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    public function deleteNotification($id)
    {
        $notification = Auth::guard('admin')->user()->notifications()->find($id);
        if (!$notification) {
            return back()->with('error', 'Notification Not Found.');
        }
        $notification->delete();
        return back()->with('success', 'Notification deleted successfully.');
    }

    public function deleteAllNotifications()
    {
        Auth::guard('admin')->user()->notifications()->delete();
        return back()->with('success', 'All notifications deleted successfully.');
    }
}
