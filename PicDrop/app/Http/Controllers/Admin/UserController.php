<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Traits\{ImageTrait};
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;


class UserController extends Controller
{
    use ImageTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($file = $request->file('image')) {
            $imageName = $this->saveImage($file, 'user/');
        }

        $user = User::create([
            "firstname" => $request->firstname,
            "lastname" => $request->lastname,
            "email" => $request->email,
            "image" => $imageName ?? '',
            "status" => $request->status,
        ]);


        return $user
            ? back()->with('success', 'User Created Successfully!')
            : back()->with('error', 'Oops! Something went wrong.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $id = $request->user_id;
        $user = User::findOrFail($id);

        if ($file = $request->file('image')) {
            $imageName = $this->updateImage($file, $user->image, 'user/');
        } else {
            $imageName = $user->image; // Keep the existing image if not updated
        }
        $user->update([
            "firstname" => $request->firstname,
            "lastname" => $request->lastname,
            "email" => $request->email,
            "image" => $imageName ?? '',
            "status" => $request->status,
        ]);

        return back()->with('success', 'User Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if ($user->image) {
            $this->removeImage($user->image, 'user/');
        }

        if ($user) {
            $user->delete();
            return back()->with('success', 'User Deleted Successfully!');
        } else {
            return back()->with('error', 'Oops! Something Went Wrong.');
        }
    }

    public function check_email(Request $request)
    {
        if ($request->type === 'email') {
            $exists = User::where('email', $request->useremail)->exists();
            return response()->json(!$exists);
        }
    }

    public function sendMail(Request $request)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ];

        // Mail::to('recipient@example.com')->send(new ContactUs($data));

        return response()->json(['message' => 'Email Sent Successfully']);
    }
}
