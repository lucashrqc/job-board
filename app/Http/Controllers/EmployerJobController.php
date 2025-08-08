<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployerJobRequest;
use App\Models\WorkJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EmployerJobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAnyEmployerJob', WorkJob::class);

        return view('employer_job.index', [
            'jobs' => $request->user()
                ->employer
                ->work_jobs()
                ->with(['employer', 'jobApplications', 'jobApplications.user'])
                ->withTrashed()
                ->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', WorkJob::class);
        return view('employer_job.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployerJobRequest $request)
    {
        Gate::authorize('store', WorkJob::class);
        $request->user()->employer->work_jobs()->create($request->validated());
        return redirect()->route('employer-jobs.index')->with('Success', 'Job created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkJob $employerJob)
    {
        Gate::authorize('update', $employerJob);
        return view('employer_job.edit', ['job' => $employerJob]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployerJobRequest $request, WorkJob $employerJob)
    {
        $employerJob->update($request->validated());
        return redirect()->route('employer-jobs.index')->with('success', 'Job updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkJob $employerJob)
    {
        $employerJob->delete();
        return redirect()->route('employer-jobs.index')->with('success', 'Job deleted successfully.');
    }
}
