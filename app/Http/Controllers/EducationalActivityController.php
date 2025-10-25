<?php

namespace App\Http\Controllers;

use App\Models\EducationalActivity;
use Illuminate\Http\Request;

class EducationalActivityController extends Controller
{
    /**
     * Display a listing of the resource for PUBLIC view.
     */
    public function publicIndex()
    {
        $activities = EducationalActivity::where('is_active', true)
            ->orderBy('date_time')
            ->get();

        // Calculate statistics
        $totalParticipants = EducationalActivity::sum('max_participants');
        $upcomingActivities = EducationalActivity::where('date_time', '>', now())->count();
        $completedActivities = EducationalActivity::where('date_time', '<', now())->count();
        
        // Get unique instructors count
        $totalInstructors = EducationalActivity::distinct('instructor')->count('instructor');

        return view('education.index', compact(
            'activities', 
            'totalParticipants', 
            'upcomingActivities', 
            'completedActivities',
            'totalInstructors'
        ));
    }

    /**
     * Display a listing of the resource for ADMIN.
     */
    public function index()
    {
        $activities = EducationalActivity::orderBy('date_time', 'desc')->get();
        return view('admin.educational-activities.index', compact('activities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.educational-activities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'type' => 'required|string|max:255',
        'description' => 'required|string',
        'date_time' => 'required|date',
        'duration' => 'required|string|max:255',
        'instructor' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'max_participants' => 'required|integer|min:1',
        'is_active' => 'boolean',
    ]);

    // Handle checkbox
    $validated['is_active'] = $request->has('is_active');

    EducationalActivity::create($validated);

    return redirect()->route('admin.educational-activities.index')
        ->with('success', 'Educational activity added successfully!');
}

    /**
     * Display the specified resource for PUBLIC view.
     */
    public function show(EducationalActivity $educationalActivity)
    {
        return view('education.show', compact('educationalActivity'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EducationalActivity $educationalActivity)
    {
        return view('admin.educational-activities.edit', compact('educationalActivity'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, EducationalActivity $educationalActivity)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'type' => 'required|string|max:255',
        'description' => 'required|string',
        'date_time' => 'required|date',
        'duration' => 'required|string|max:255',
        'instructor' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'max_participants' => 'required|integer|min:1',
        'is_active' => 'boolean',
    ]);

    // Handle checkbox
    $validated['is_active'] = $request->has('is_active');

    $educationalActivity->update($validated);

    return redirect()->route('admin.educational-activities.index')
        ->with('success', 'Educational activity updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EducationalActivity $educationalActivity)
    {
        $educationalActivity->delete();

        return redirect()->route('admin.educational-activities.index')
            ->with('success', 'Educational activity deleted successfully!');
    }
}