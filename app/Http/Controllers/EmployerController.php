<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use App\Models\WorkJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class EmployerController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Employer::class);
        return view('employer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'company_name' => 'required|min:3|unique:employers,company_name|max:255',
        ]);

        $request->user()->employer->create($validatedData);
        return redirect()->route('jobs.index')
            ->with('success', 'Employer account created successfully!');
    }
}
