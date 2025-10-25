<?php

namespace App\Http\Controllers;

use App\Models\ScientificApparatus;
use Illuminate\Http\Request;

class ScientificApparatusController extends Controller
{
/**
 * Display a listing of the resource for PUBLIC view.
 */
public function publicIndex()
{
    $apparatus = ScientificApparatus::where('is_available', true)
        ->orderBy('name')
        ->get();

    return view('scientific-apparatus.index', compact('apparatus'));
}

/**
 * Display a listing of the resource for ADMIN.
 */
public function index()
{
    $apparatus = ScientificApparatus::orderBy('id', 'desc')->get();
    return view('admin.scientific-apparatus.index', compact('apparatus'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.scientific-apparatus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'description' => 'required|string',
        'specifications' => 'required|string',
        'price' => 'required|numeric|min:0',
        'stock_quantity' => 'required|integer|min:0',
        'image' => 'nullable|string|max:500',
        'is_available' => 'boolean',
    ]);

    // Handle checkbox
    $validated['is_available'] = $request->has('is_available');

    ScientificApparatus::create($validated);

    return redirect()->route('admin.scientific-apparatus.index')
        ->with('success', 'Scientific apparatus added successfully!');
}

    /**
     * Display the specified resource for PUBLIC view.
     */
    public function show(ScientificApparatus $scientificApparatus)
    {
        return view('scientific-apparatus.show', compact('scientificApparatus'));
    }

  /**
 * Show the form for editing the specified resource.
 */
public function edit(ScientificApparatus $scientificApparatus)
{
    return view('admin.scientific-apparatus.edit', compact('scientificApparatus'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ScientificApparatus $scientificApparatus)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'specifications' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255',
            'is_available' => 'boolean',
        ]);

        $scientificApparatus->update($validated);

        return redirect()->route('admin.scientific-apparatus.index')
            ->with('success', 'Scientific apparatus updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ScientificApparatus $scientificApparatus)
    {
        $scientificApparatus->delete();

        return redirect()->route('admin.scientific-apparatus.index')
            ->with('success', 'Scientific apparatus deleted successfully!');
    }
}