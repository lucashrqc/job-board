<?php

namespace App\Http\Controllers;

use App\Models\WorkJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class WorkJobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', WorkJob::class);

        $filters = request()->only('search', 'min_salary', 'max_salary', 'experience', 'category');
        return view('job.index', ['jobs' => WorkJob::with('employer')->filter($filters)->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', WorkJob::class);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', WorkJob::class);
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkJob $job)
    {
        Gate::authorize('view', $job);
        return view('job.show', ['job' => $job->load('employer.work_jobs')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkJob $job)
    {
        Gate::authorize('update', $job);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkJob $job)
    {
        Gate::authorize('update', $job);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkJob $job)
    {
        Gate::authorize('delete', $job);
        $job->delete();

        return redirect()->route('my-jobs.index')
            ->with('success', 'Job deleted.');
    }
}
