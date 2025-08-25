<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssetController extends Controller
{
    // Dummy data to simulate a database
    private $assets = [
        [
            'id' => 1,
            'category' => 'Eco Tourism Sites',
            'name' => 'Watchtower #3',
            'condition' => 'Good',
            'year' => 2022,
            'description' => 'Newly constructed watchtower near the main lake. Provides a panoramic view.',
            'photo' => 'https://placehold.co/400x300/6a994e/FFFFFF?text=Watchtower'
        ],
        [
            'id' => 2,
            'category' => 'Nursery',
            'name' => 'Central Nursery Plot A',
            'condition' => 'Needs Repair',
            'year' => 2018,
            'description' => 'Fencing needs repair on the west side. Water pump is functional.',
            'photo' => 'https://placehold.co/400x300/a7c957/FFFFFF?text=Nursery'
        ],
    ];

    /**
     * Display a listing of the assets.
     */
    public function index()
    {
        return view('assets.assetsView', ['assets' => $this->assets]);
    }

    /**
     * Show the form for creating a new asset.
     */
    public function create()
    {
        return view('assets.create');
    }

    /**
     * Store a newly created asset.
     */
    public function store(Request $request)
    {
        // --- READY FOR YOUR VALIDATION ---
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'category' => 'required|string',
        //     'condition' => 'required|string',
        //     'year' => 'nullable|integer|min:1900',
        //     'photo' => 'nullable|image|max:2048'
        // ]);
        
        // --- READY FOR YOUR DATABASE LOGIC ---
        // $path = $request->file('photo')->store('assets', 'public');
        // Asset::create([... 'photo' => $path ...]);
        
        dd($request->all()); // Display submitted data for now

        // return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }

    /**
     * Display the specified asset.
     */
    public function show($id)
    {
        $asset = collect($this->assets)->firstWhere('id', $id);
        if (!$asset) abort(404);
        
        return view('assets.show', ['asset' => $asset]);
    }

    /**
     * Show the form for editing the specified asset.
     */
    public function edit($id)
    {
        $asset = collect($this->assets)->firstWhere('id', $id);
        if (!$asset) abort(404);

        return view('assets.edit', ['asset' => $asset]);
    }

    /**
     * Update the specified asset.
     */
    public function update(Request $request, $id)
    {
        // --- READY FOR YOUR DATABASE LOGIC ---
        // $asset = Asset::findOrFail($id);
        // $asset->update($request->all());

        dd($request->all()); // Display submitted data for now

        // return redirect()->route('assets.index')->with('success', 'Asset updated successfully.');
    }

    /**
     * Remove the specified asset.
     */
    public function destroy($id)
    {
        // --- READY FOR YOUR DATABASE LOGIC ---
        // $asset = Asset::findOrFail($id);
        // $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset deleted successfully.');
    }
}