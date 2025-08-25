<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // --- Data for Summary Cards ---
        // Later, this data will come from your database, e.g., User::where('on_duty', true)->count();
        $summaryData = [
            'officers_on_duty' => 12,
            'beat_inspections' => 8,
            'total_assets' => 248,
            'incidents' => 12,
            'patrolling_status' => 82, // Percentage
            'projects' => 5,
            'animal_sightings' => 18,
            'water_resources' => 31,
            'human_impact' => 4,
        ];

        // --- Data for Charts (Formatted for Chart.js) ---
        $patrollingChartData = [
            'labels' => ['Completed', 'Pending'],
            'data' => [82, 18], // Corresponds to the 82% status
        ];
        
        $incidenceChartData = [
            'labels' => ['New', 'In Progress', 'Resolved'],
            'data' => [12, 19, 45],
        ];

        $projectChartData = [
            'labels' => ['Plantation', 'Road Dev.', 'Habitat Rest.', 'Eco-Tourism', 'Anti-Poaching'],
            'data' => [90, 75, 40, 60, 95],
        ];

        // Pass all data to the view
        return view('dashboard', [
            'summary' => $summaryData,
            'patrollingChart' => $patrollingChartData,
            'incidenceChart' => $incidenceChartData,
            'projectChart' => $projectChartData,
        ]);
    }
}