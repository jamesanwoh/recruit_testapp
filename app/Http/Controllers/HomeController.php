<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Job;

class HomeController extends Controller
{
    public function index()
    {
        $jobs = Job::all();
        return view('home', compact('jobs'));
    }

    public function register()
    {
        return view('register');
    }

    public function register2(){
        return view('register2');
    }




    public function login(Request $request)
    {
        return view('login');
    }
    
      public function login2(Request $request)
    {
        return view('login2');
    }

        public function create(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'phone'           => 'required|digits:11',
            'email'           => 'required|email|max:255|unique:users,email',
            'password'        => 'required|string|min:5',
            'address'         => 'required|string|max:255',
            // 'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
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

        $data = User::create([
            'uuid' => strtoupper(Str::random(8)),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'subject' => $request->subject,
            'address' => $request->address,
            'message' => $request->message,
            'profile_picture' => $imageName,
            'role' => 'user',
            'status' => 'active',
        ]);

        if ($data) {
            return redirect()->back()->with('success', 'Submitted successfully.');
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }

            public function create2(Request $request)
    {

        $validator = Validator::make($request->all(), [
            //'first_name'      => 'required|string|max:255',
            'company_name'       => 'required|string|max:255',
            'phone'           => 'required|digits:11',
            'email'           => 'required|email|max:255|unique:users,email',
            'password'        => 'required|string|min:5',
            'address'         => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Upload Image

        $data = User::create([
            'uuid' => strtoupper(Str::random(8)),
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'subject' => $request->subject,
            'address' => $request->address,
            'message' => $request->message,
            'role' => 'recruiter',
            'status' => 'active',
        ]);

        if ($data) {
            return redirect()->back()->with('success', 'Submitted successfully.');
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }

            public function loginProcess(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

       if ($validator->fails()) { return redirect()->back()->withErrors($validator)->withInput();
       }

        $user = User::where('email', $request->email)->first();

       if (!Auth::attempt($request->only('email', 'password'))) {
            $validator->errors()->add('email', 'Invalid credentials');
            return redirect()->back()->withErrors($validator)->withInput();
       }
        
        if ($user->status !== 'active') {
             $validator->errors()->add('email', 'Account is inactive'); 
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Auth::login($user);
        return redirect()->intended('user/dashboard');
    }

            public function loginProcess2(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

       if ($validator->fails()) { return redirect()->back()->withErrors($validator)->withInput();
       }

        $user = User::where('email', $request->email)->first();

       if (!Auth::attempt($request->only('email', 'password'))) {
            $validator->errors()->add('email', 'Invalid credentials');
            return redirect()->back()->withErrors($validator)->withInput();
       }
        
        if ($user->status !== 'active') {
             $validator->errors()->add('email', 'Account is inactive'); 
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Auth::login($user);
        return redirect()->intended('recruiter/dashboard');
    }





    public function about()
    {
        return view('about');
    }
    public function features()
    {
        return view('features');
    }
    public function services()
    {
        return view('services');
    }
    public function contact()
    {
        return view('contact');
    }
}
