<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;

class IncidentController extends Controller
{
    // Dummy data to simulate a database
    // private $incidents = [
    //     [
    //         'id' => 1,
    //         'title' => 'Illegal Tree Cutting',
    //         'status' => 'New',
    //         'date' => '2025-08-14',
    //         'beat' => 'Beat 3A',
    //         'details' => 'Several teak wood trees were found cut down near the riverbed in the northern sector.',
    //         'image' => 'https://placehold.co/100x100/bc4749/FFFFFF?text=Incident'
    //     ],
    //     [
    //         'id' => 2,
    //         'title' => 'Animal Sighting',
    //         'status' => 'Resolved',
    //         'date' => '2025-08-13',
    //         'beat' => 'Beat 4B',
    //         'details' => 'Leopard sighted near village outskirts. Villagers were informed and the animal was guided back to the forest.',
    //         'image' => 'https://placehold.co/100x100/6a994e/FFFFFF?text=Sighting'
    //     ],
    // ];

    /**
     * Display a listing of the incidents.
     */
    public function index()
    {

        $incidents = Incident::with(['user', 'beat'])
            ->latest()
            ->get();

        // By convention, the view should be named 'index.blade.php'
        return view('incidents.incidentsView', ['incidents' => $incidents]);
    }

    /**
     * Show the form for creating a new incident.
     */
    public function create()
    {
        return view('incidents.create');
    }

    /**
     * Store a newly created incident.
     */
    public function store(Request $request)
    {
        // --- READY FOR VALIDATION & DATABASE LOGIC ---
        dd($request->all());
        // return redirect()->route('incidents.index')->with('success', 'Incident created successfully.');
    }

    /**
     * Display the specified incident.
     */
    public function show($id)
    {
        // Find the incident in the database or fail
        $incident = Incident::findOrFail($id);
        return view('incidents.show', ['incident' => $incident]);
    }

    /**
     * Show the form for editing the specified incident.
     */
    public function edit($id)
    {
        $incident = Incident::findOrFail($id);
        return view('incidents.edit', ['incident' => $incident]);
    }


    public function update(Request $request, $id)
    {
        // Find the existing incident
        $incident = Incident::findOrFail($id);

        // Validate the incoming data
        $validatedData = $request->validate([
            'type' => 'required|string',
            'status' => 'required|string',
            'description' => 'nullable|string',
            'beat' => 'nullable|string', // Assuming you pass beat name for now
        ]);

        // Update the incident with validated data
        $incident->update($validatedData);

        return redirect()->route('incidents.index')->with('success', 'Incident updated successfully.');
    }

    /**
     * Remove the specified incident.
     */
    public function destroy($id)
    {
        $incident = Incident::findOrFail($id);
        $incident->delete();
        return redirect()->route('incidents.index')->with('success', 'Incident deleted successfully.');
    }

    /**
     * Remove the specified incident.
     */
  
}
