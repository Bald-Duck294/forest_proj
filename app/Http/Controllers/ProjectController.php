<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Dummy data to simulate a database
    private $projects = [
        [
            'id' => 1,
            'title' => 'Check Dam Construction',
            'status' => 'In Progress',
            'lead' => 'Ranger Sharma',
            'range' => 'South Range',
            'type' => 'Habitat Restoration',
            'start_date' => '2025-06-15',
            'summary' => 'Construction at 60% completion. Awaiting cement shipment.',
            'image' => 'https://placehold.co/100x100/386641/FFFFFF?text=Project'
        ],
        [
            'id' => 2,
            'title' => 'Plantation Drive 2025',
            'status' => 'Completed',
            'lead' => 'Ranger Singh',
            'range' => 'North Range',
            'type' => 'Plantation',
            'start_date' => '2025-07-22',
            'summary' => '10,000 saplings planted successfully across 5 beats.',
            'image' => 'https://placehold.co/100x100/a7c957/FFFFFF?text=Project'
        ],
    ];

    /**
     * Display a listing of the projects.
     */
    public function index()
    {
        return view('projects.projectView', ['projects' => $this->projects]);
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request)
    {
        // --- READY FOR YOUR VALIDATION ---
        // $request->validate([...]);

        // --- READY FOR YOUR DATABASE LOGIC ---
        // Project::create($request->all());

        // For now, let's see the data
        dd($request->all());

        // return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified project.
     */
    public function show($id)
    {
        $project = collect($this->projects)->firstWhere('id', $id);
        if (!$project) {
            abort(404);
        }

        return view('projects.show', ['project' => $project]);
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit($id)
    {
        $project = collect($this->projects)->firstWhere('id', $id);
        if (!$project) abort(404);

        return view('projects.edit', ['project' => $project]);
    }

    /**
     * Update the specified project.
     */
    public function update(Request $request, $id)
    {
        // --- READY FOR YOUR VALIDATION ---
        // $request->validate([...]);

        // --- READY FOR YOUR DATABASE LOGIC ---
        // $project = Project::findOrFail($id);
        // $project->update($request->all());

        // For now, let's see the data
        dd($request->all());

        // return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified project.
     */
    public function destroy($id)
    {
        // --- READY FOR YOUR DATABASE LOGIC ---
        // $project = Project::findOrFail($id);
        // $project->delete();

        // After deleting, redirect back to the list
        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
