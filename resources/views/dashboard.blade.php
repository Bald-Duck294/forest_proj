@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard</h1>

    <!-- ======================= -->
    <!-- TOP SUMMARY CARDS       -->
    <!-- ======================= -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6 mb-8">
        <a href="{{ route('officers.index') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-user-shield text-3xl text-blue-500"></i>
            <div><p class="text-gray-500 text-sm">Officers On Duty</p><p class="text-2xl font-bold text-gray-800">{{ $summary['officers_on_duty'] }}</p></div>
        </a>
        <a href="{{ route('inspections.index') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-clipboard-check text-3xl text-green-500"></i>
            <div><p class="text-gray-500 text-sm">Beat Inspections</p><p class="text-2xl font-bold text-gray-800">{{ $summary['beat_inspections'] }}</p></div>
        </a>
        <a href="{{ route('assets.index') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-tree text-3xl text-teal-500"></i>
            <div><p class="text-gray-500 text-sm">Total Assets</p><p class="text-2xl font-bold text-gray-800">{{ $summary['total_assets'] }}</p></div>
        </a>
        <a href="{{ route('incidents.index') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-triangle-exclamation text-3xl text-red-500"></i>
            <div><p class="text-gray-500 text-sm">Incidents</p><p class="text-2xl font-bold text-gray-800">{{ $summary['incidents'] }}</p></div>
        </a>
        <a href="{{ route('patrolling') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-route text-3xl text-purple-500"></i>
            <div><p class="text-gray-500 text-sm">Patrolling Status</p><p class="text-2xl font-bold text-gray-800">{{ $summary['patrolling_status'] }}%</p></div>
        </a>
        <a href="{{ route('projects.index') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-tasks text-3xl text-orange-500"></i>
            <div><p class="text-gray-500 text-sm">Projects</p><p class="text-2xl font-bold text-gray-800">{{ $summary['projects'] }}</p></div>
        </a>
    </div>

    <!-- ======================= -->
    <!-- PATROLLING INSIGHTS     -->
    <!-- ======================= -->
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Patrolling Insights (Today)</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('sightings.index') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-paw text-3xl text-yellow-600"></i>
            <div><p class="text-gray-500 text-sm">Animal Sightings</p><p class="text-2xl font-bold text-gray-800">{{ $summary['animal_sightings'] }}</p></div>
        </a>
        <a href="{{ route('water_resources.index') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-tint text-3xl text-sky-500"></i>
            <div><p class="text-gray-500 text-sm">Water Resources</p><p class="text-2xl font-bold text-gray-800">{{ $summary['water_resources'] }}</p></div>
        </a>
        <a href="{{ route('human_impacts.index') }}" class="summary-tile bg-white p-4 rounded-xl shadow-md flex items-center space-x-4">
            <i class="fas fa-person-digging text-3xl text-red-700"></i>
            <div><p class="text-gray-500 text-sm">Human Impact</p><p class="text-2xl font-bold text-gray-800">{{ $summary['human_impact'] }}</p></div>
        </a>
    </div>

    <!-- ======================= -->
    <!-- CHARTS SECTION          -->
    <!-- ======================= -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Patrolling Progress</h2>
            <div style="height:300px;"><canvas id="patrollingChart"></canvas></div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Incidence Status</h2>
            <div style="height:300px;"><canvas id="incidenceChart"></canvas></div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Project Status</h2>
            <div style="height:300px;"><canvas id="projectChart"></canvas></div>
        </div>
    </div>
@endsection

@push('scripts')
<style>
    /* Add a subtle hover effect to the summary cards */
    .summary-tile { transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out; }
    .summary-tile:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
</style>
<script>
    // Safely pass data from PHP to JavaScript
    const patrollingData = @json($patrollingChart);
    const incidenceData = @json($incidenceChart);
    const projectData = @json($projectChart);

    // --- Chart 1: Patrolling Progress (Doughnut) ---
    new Chart(document.getElementById('patrollingChart'), {
        type: 'doughnut',
        data: {
            labels: patrollingData.labels,
            datasets: [{
                data: patrollingData.data,
                backgroundColor: ['#2c5e3f', '#f3f4f6'],
                borderColor: '#ffffff',
                borderWidth: 4,
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom' } } }
    });

    // --- Chart 2: Incidence Status (Horizontal Bar) ---
    new Chart(document.getElementById('incidenceChart'), {
        type: 'bar',
        data: {
            labels: incidenceData.labels,
            datasets: [{
                label: 'Count',
                data: incidenceData.data,
                backgroundColor: ['#f97316', '#22c55e', '#15803d'],
                borderRadius: 5,
                barThickness: 20,
            }]
        },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true }, y: { grid: { display: false } } } }
    });

    // --- Chart 3: Project Status (Vertical Bar) ---
    new Chart(document.getElementById('projectChart'), {
        type: 'bar',
        data: {
            labels: projectData.labels,
            datasets: [{
                label: 'Completion %',
                data: projectData.data,
                backgroundColor: ['#166534', '#15803d', '#ef4444', '#84cc16', '#14532d'],
                borderRadius: 5
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 100, ticks: { callback: value => value + '%' } }, x: { grid: { display: false } } } }
    });
</script>
@endpush
    