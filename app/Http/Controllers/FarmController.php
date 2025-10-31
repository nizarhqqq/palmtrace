<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use Illuminate\Http\Request;

class FarmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $farms = Farm::with('user')->latest()->paginate(10);
        
        return view('farms.index', compact('farms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('farms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'gps_coordinates' => 'required|string|max:255',
            'seed_type' => 'nullable|string|max:255',
            'certification' => 'required|in:ISPO,RSPO,Both,None',
            'planting_date' => 'nullable|date',
            'harvest_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        // Temporary: use user_id 2 for testing
        $validated['user_id'] = auth()->check() ? auth()->id() : 2;
        $validated['status'] = 'pending';

        Farm::create($validated);

        return redirect()->route('farms.index')
            ->with('success', 'Data kebun berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Farm $farm)
    {
        return view('farms.show', compact('farm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Farm $farm)
    {
        return view('farms.edit', compact('farm'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Farm $farm)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'gps_coordinates' => 'required|string|max:255',
            'seed_type' => 'nullable|string|max:255',
            'certification' => 'required|in:ISPO,RSPO,Both,None',
            'planting_date' => 'nullable|date',
            'harvest_date' => 'nullable|date',
            'status' => 'required|in:verified,pending,rejected',
            'notes' => 'nullable|string',
        ]);

        $farm->update($validated);

        return redirect()->route('farms.index')
            ->with('success', 'Data kebun berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Farm $farm)
    {
        $farm->delete();

        return redirect()->route('farms.index')
            ->with('success', 'Data kebun berhasil dihapus!');
    }
}
