<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function logoutWebsite()
    {
        Auth::logout();
        return redirect('/');
    }
    public function redirect()
    {
        return redirect()->route('/');
    }
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }
    public function saveProfile(Request $request)
    {
        $user = User::find(auth()->user()->id);
        $user->name = $request['name'];
        $user->email = $request['email'];
        $user->phone = $request['phone'];
        $user->address = $request['address'];

        if ($request->file('selfie')) {
            if ($user['selfie'] != null) {
                $image_path = public_path($user['selfie']);
                unlink($image_path);
            }
            $filename = date('YmdHi') . $request->file('selfie')->getClientOriginalName();
            $request->file('selfie')->move(public_path('profile'), $filename);
            $user['selfie'] =  'profile/' . $filename;
        }

        $user->save();
        return redirect()->back()->with('message', 'تم التعديل بنجاح');

    }
}
