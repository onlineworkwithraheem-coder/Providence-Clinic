<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource for PUBLIC view.
     */
    public function publicIndex()
    {
        $medicines = Medicine::where('stock_quantity', '>', 0)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $categories = Medicine::distinct()->pluck('category')->toArray();

        return view('medicines.index', compact('medicines', 'categories'));
    }

    /**
     * Display a listing of the resource for ADMIN.
     */
    public function index()
    {
        $medicines = Medicine::orderBy('id', 'desc')->get();
        return view('admin.medicines.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.medicines.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'code' => 'required|string|unique:medicines',
        'name' => 'required|string|max:255',
        'type' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'stock_quantity' => 'required|integer|min:0',
        'expiry_date' => 'required|date',
        'manufacturer' => 'required|string|max:255',
        'image' => 'nullable|string|max:255',
        'requires_prescription' => 'boolean',
    ]);

    // Handle checkbox
    $validated['requires_prescription'] = $request->has('requires_prescription');

    Medicine::create($validated);

    return redirect()->route('admin.medicines.index')
        ->with('success', 'Medicine added successfully!');
}

    /**
     * Display the specified resource for PUBLIC view.
     */
    public function show(Medicine $medicine)
    {
        return view('medicines.show', compact('medicine'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        return view('admin.medicines.edit', compact('medicine'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:medicines,code,' . $medicine->id,
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'expiry_date' => 'required|date',
            'manufacturer' => 'required|string|max:255',
            'image' => 'nullable|string|max:255',
            'requires_prescription' => 'boolean',
        ]);

        $medicine->update($validated);

        return redirect()->route('admin.medicines.index')
            ->with('success', 'Medicine updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route('admin.medicines.index')
            ->with('success', 'Medicine deleted successfully!');
    }
}