<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Job;




class UserController extends Controller
{

    public function dashboard()
    {
        $user = Auth::user();
        $jobs = Job::all();
        return view('user/dashboard', compact('user','jobs'));
    }

    public function addpicture(Request $request){
            $validator = Validator::make($request->all(), [
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Upload Image
        $imageName = null;

        if ($request->hasFile('profile_picture')) {
            $image = $request->file('profile_picture');
            $imageName = time() . '_' . $image->getClientOriginalName();

            $image->move(public_path('uploads/profile_pictures'), $imageName);
        }
            

        $user = Auth::user();

        $data = $user->update([
            'profile_picture' => $imageName,
        ]);
 

        if ($data) {
            return redirect()->back()->with('success', 'Submitted successfully.');
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }


    

        public function logout()
    {
        Auth::logout();
        return redirect()->intended('/');
    }
}
