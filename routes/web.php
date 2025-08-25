<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatrollingController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AssetController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// Route to display the login page
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// A protected route for the dashboard (we'll add middleware later)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Redirect the root URL to the login page
Route::get('/', function () {
    return redirect()->route('login');
});


  Route::get('/officers', [\App\Http\Controllers\OfficerController::class, 'index'])->name('officers.index');
    Route::get('/inspections', [\App\Http\Controllers\BeatInspectionController::class, 'index'])->name('inspections.index');
    
    // Routes for "Patrolling Insights" cards
    Route::get('/animal-sightings', [\App\Http\Controllers\AnimalSightingController::class, 'index'])->name('sightings.index');
    Route::get('/water-resources', [\App\Http\Controllers\WaterResourceController::class, 'index'])->name('water_resources.index');
    Route::get('/human-impacts', [\App\Http\Controllers\HumanImpactController::class, 'index'])->name('human_impacts.index');

Route::middleware([])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route::get('/patrolling', [PatrollingController::class, 'index'])->name('patrolling');


    // Patrolling Routes
    Route::get('/patrolling', [PatrollingController::class, 'index'])->name('patrolling');
    Route::get('/patrolling/create', [PatrollingController::class, 'create'])->name('patrolling.create');
    Route::post('/patrolling', [PatrollingController::class, 'store'])->name('patrolling.store');


    // Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents');
    Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
    Route::get('/incidents/{incidents}', [IncidentController::class, 'show'])->name('incidents.show');
    Route::get('/incidents/{incidents}/edit', [IncidentController::class, 'edit'])->name('incidents.edit');
    Route::post('/incidents/{incidents}', [IncidentController::class, 'update'])->name('incidents.update');


    // Add these routes for the Projects feature
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');


    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');

    Route::resource('assets', AssetController::class);
});
