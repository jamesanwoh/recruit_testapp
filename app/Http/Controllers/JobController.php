<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class JobController extends Controller
{
    public function createJob(Request $request)
    {
    $validator = Validator::make($request->all(), [
        'job_title' => 'required|string|max:255',
        'job_description' => 'required|string|max:255',
    ]);

    if ($validator->fails()) { return redirect()->back()->withErrors($validator)->withInput();
    }

    $data = Job::create([
        'recruiter_id' => Auth::user()->id,
        'uuid' => strtoupper(Str::random(8)),
        'job_title' => $request->job_title,
        'job_description' => $request->job_description,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'created_at' => $request->created_at,
        'updated_at' => $request->updated_at,
    ]);

    if ($data) {
        return redirect()->back()->with('success', 'Submitted successfully.');
    }

    return redirect()->back()->with('error', 'Something went wrong.');
}
    public function update(int $id)
    {
    $edit = Job::findOrFail($id);
    return view('recruiter/editJob', compact('edit'));
    }


    public function updateEdit(Request $request){

     $validator = Validator::make($request->all(), [
        'job_title' => 'required|string|max:255',
        'job_description' => 'required|string|max:255',
        'start_date' => 'required|datedate_format:Y-m-d',
        'end_date' => 'required|datedate_format:Y-m-d',
        'created_at' => 'required|date_format:Y-m-d H:i:s|max:255',
        'updated_at' => 'required|date_format:Y-m-d H:i:s|max:255',
    ]);

    if ($validator->fails()) { return redirect()->back()->withErrors($validator)->withInput();
    }

    $job = Job::findOrFail($request->id);

    $job->update([
        'uuid'=>strtoupper(Str::random(8)),
        'job_title' => $request->job_title,
        'job_description' => $request->job_description,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'created_at' => $request->created_at,
        'updated_at' => $request->updated_at,
    ]);
    return redirect()->route('view')
                     ->with('success', 'Record updated successfully.');
    }
    public function delete($id)
    {
        $job = Job::findOrFail($id);

        $job->delete();

        return redirect()->back()->with('success', 'Deleted successfully.');
    }
       
    
    
    public function dashboard()
    {
        return view('recruiter/dashboard', [
            'jobs' => Job::where('recruiter_id', Auth::user()->id)->get(),
        ]);
    }
 public function logout()
    {
        Auth::logout();
        return redirect()->intended('/login_company');
    }
    }
