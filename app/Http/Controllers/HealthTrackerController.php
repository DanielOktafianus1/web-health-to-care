<?php

namespace App\Http\Controllers;

use App\Models\HealthTracker;
use Illuminate\Http\Request;

class HealthTrackerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $healthTrackers = HealthTracker::get();
        return view('adminWeb.healthTracker.index', compact('healthTrackers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('adminWeb.healthTracker.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'organ' => 'required|string|max:255'
        ]);

        HealthTracker::create([
            'organ'   => $request->organ,
        ]);

        return redirect()->route('healthTracker.index')
            ->with('success', 'Health check added successfully');
    }


    /**
     * Display the specified resource.
     */
    public function show(HealthTracker $healthTracker)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $healthTracker = HealthTracker::findOrFail($id);
        return view('adminWeb.healthTracker.edit', compact('healthTracker'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'organ' => 'required|string|max:255',
        ]);

        $healthTracker = HealthTracker::findOrFail($id);

        $healthTracker->update([
            'organ' => $request->organ,
        ]);

        return redirect()->route('healthTracker.index')
            ->with('success', 'Health check updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $healthTracker = HealthTracker::findOrFail($id);
        $healthTracker->delete();

        return redirect()->route('healthTracker.index')
            ->with('success', 'Health check deleted successfully');
    }
}
