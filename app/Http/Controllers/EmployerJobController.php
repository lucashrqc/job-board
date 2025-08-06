<?php

namespace App\Http\Controllers;

use App\Models\WorkJob;
use Illuminate\Http\Request;

class EmployerJobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('employer_job.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employer_job.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary' => 'required|numeric|min:5000',
            'description' => 'required|string',
            'experience' => 'required|in:' . implode(',', WorkJob::$experience),
            'category' => 'required|in:' . implode(',', WorkJob::$category),
        ]);

        $request->user()->employer()->work_jobs()->create($validated);
        return redirect()->route('employer-jobs.index')->with('Success', 'Job created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
