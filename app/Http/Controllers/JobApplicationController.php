<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index()
    {
        $applications = JobApplication::all();
        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        return view('applications.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'age' => 'required|integer',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('uploads', 'public');
        }

        JobApplication::create($data);
        return redirect()->route('applications.index');
    }

    public function show(JobApplication $application)
    {
        return view('applications.show', compact('application'));
    }

    public function edit(JobApplication $application)
    {
        return view('applications.edit', compact('application'));
    }

    public function update(Request $request, JobApplication $application)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'age' => 'required|integer',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('uploads', 'public');
        }

        $application->update($data);
        return redirect()->route('applications.index');
    }

    public function destroy(JobApplication $application)
    {
        $deletedData = $application->toArray();
        $application->delete();

        // Store deleted record in localStorage via Blade + JavaScript in view
        session()->flash('deleted', $deletedData);

        return redirect()->route('applications.index');
    }
}
