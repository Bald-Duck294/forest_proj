<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatrolSession;

class PatrollingController extends Controller
{
    /**
     * Display a listing of the patrols.
     */
    public function index()
    {
        // Dummy data for the patrol list. Later, this will come from your database.
        // $patrols = [
        //     [
        //         'id' => 1,
        //         'date' => '2025-08-14',
        //         'time' => '09:00 AM',
        //         'kms' => '5.2 km',
        //         'type' => 'Foot Patrol',
        //         'status' => 'Completed',
        //         'beat' => 'Beat 5C',
        //         'range' => 'West Range',
        //         'officerName' => 'Amit Singh'
        //     ],
        //     [
        //         'id' => 2,
        //         'date' => '2025-08-14',
        //         'time' => '09:15 AM',
        //         'kms' => 'In Progress',
        //         'type' => 'Vehicle Patrol',
        //         'status' => 'Ongoing',
        //         'beat' => 'Beat 4B',
        //         'range' => 'South Range',
        //         'officerName' => 'Sunita Sharma'
        //     ],
        // ];


        // Fetch all patrol sessions from the database
        // Eager load the related user, beat, range, and logs for efficiency
        $patrols = PatrolSession::with(['user', 'beat.range', 'logs'])
            ->latest('started_at') // Order by the most recent patrols first
            ->get();

        // dump($patrols , "patrols");
        // The view name should be 'patrolling.index' by convention
        return view('patrolling.patrolingView', ['patrols' => $patrols]);
    }

    /**
     * Show the form for creating a new patrol.
     */
    public function create()
    {
        // This method just shows the 'Add New Patrol' form.
        return view('patrolling.createPatroling');
    }

    /**
     * Store a newly created patrol in storage.
     */

    public function store(Request $request)
    {
        // 1. --- VALIDATION (Ready for your rules) ---
        // $validatedData = $request->validate([
        //     'start_time' => 'required|date',
        //     'end_time' => 'nullable|date|after_or_equal:start_time',
        //     'patrol_type' => 'required|string',
        //     'patrol_method' => 'required|string',
        //     'patrol_photos.*' => 'nullable|image|max:2048',
        //     // Add validation for sub-forms as needed
        // ]);

        // --- For now, we will just display all the submitted data ---
        // dd($request->all());

        // 2. --- DATABASE LOGIC (Example structure) ---
        // try {
        //     // Start a database transaction
        //     DB::beginTransaction();

        //     // Create the Main Patrol Record
        //     $patrol = Patrol::create([
        //         'user_id' => auth()->id(), // Get logged-in user's ID
        //         'start_time' => $request->start_time,
        //         'end_time' => $request->end_time,
        //         'patrol_type' => $request->patrol_type,
        //         'patrol_method' => $request->patrol_method,
        //         'status' => 'Completed', // Or determine status based on end_time
        //         // Handle patrol_photos upload here
        //     ]);

        //     // Check for and Create Animal Sighting Log
        //     if ($request->has('animal_sighting') && !is_null($request->animal_sighting['species'])) {
        //         $patrol->animalSightings()->create([
        //             'sighting_type' => $request->animal_sighting['sighting_type'],
        //             'species' => $request->animal_sighting['species'],
        //             'count' => $request->animal_sighting['count'],
        //             'notes' => $request->animal_sighting['notes'],
        //             // Handle animal_sighting_photos upload here
        //         ]);
        //     }

        //     // Check for and Create Water Source Log
        //     if ($request->has('water_source') && !is_null($request->water_source['source_type'])) {
        //         $patrol->waterResources()->create([
        //             'source_type' => $request->water_source['source_type'],
        //             'is_dry' => $request->water_source['is_dry'] === 'Yes', // Convert to boolean
        //             'quality' => $request->water_source['quality'],
        //         ]);
        //     }

        //     // Check for and Create Human Impact Log
        //     if ($request->has('human_impact') && !is_null($request->human_impact['activity'])) {
        //         $patrol->humanImpacts()->create([
        //             'activity' => $request->human_impact['activity'],
        //             'action_taken' => $request->human_impact['action_taken'],
        //             // Handle human_impact_photos upload here
        //         ]);
        //     }

        //     // If everything is successful, commit the transaction
        //     DB::commit();

        // } catch (\Exception $e) {
        //     // If anything goes wrong, roll back the transaction
        //     DB::rollBack();
        //     // Log the error and return with an error message
        //     Log::error('Patrol creation failed: ' . $e->getMessage());
        //     return redirect()->back()->with('error', 'Failed to create patrol log. Please try again.');
        // }


        // 3. --- REDIRECT ---
        // return redirect()->route('patrolling')->with('success', 'Patrol Log created successfully!');

        // For now, let's just see the data.
        return response()->json($request->all());
    }
}
