@extends('layouts.app')

@section('title', 'Add New Patrol Log')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Create Patrol Log</h1>

    <form action="{{ route('patrolling.store') }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-8 rounded-lg shadow-md">
        @csrf

        {{-- =================================== --}}
        {{-- PART A: MAIN PATROL FORM --}}
        {{-- =================================== --}}
        <div class="border-b pb-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Main Patrol Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">Start Time</label>
                    <input type="datetime-local" id="start_time" name="start_time" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                </div>
                <div>
                    <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
                    <input type="datetime-local" id="end_time" name="end_time"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                </div>
                <div>
                    <label for="patrol_type" class="block text-sm font-medium text-gray-700 mb-1">Patrol Type</label>
                    <select id="patrol_type" name="patrol_type" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                        <option>Foot</option>
                        <option>Vehicle</option>
                        <option>Bicycle</option>
                        <option>Other</option>
                    </select>
                </div>
                <div>
                    <label for="patrol_method" class="block text-sm font-medium text-gray-700 mb-1">Patrol Method</label>
                    <select id="patrol_method" name="patrol_method" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                        <option>Routine</option>
                        <option>Special</option>
                        <option>Joint</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="patrol_photos" class="block text-sm font-medium text-gray-700 mb-1">Patrol Photos (Optional,
                        Max 5)</label>
                    <input type="file" id="patrol_photos" name="patrol_photos[]" multiple
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                </div>
            </div>
        </div>

        {{-- =================================== --}}
        {{-- PART B: DYNAMIC LOG ENTRIES --}}
        {{-- =================================== --}}
        <div>
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Add Log Entries</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6" id="all-btn">
                <button type="button" data-form="animal-form"
                    class="log-btn bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-4 rounded-lg flex items-center justify-center space-x-2 transition-colors">
                    <i class="fas fa-paw"></i><span>Animal Sighting</span>
                </button>
                <button type="button" data-form="water-form"
                    class="log-btn bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-4 rounded-lg flex items-center justify-center space-x-2 transition-colors">
                    <i class="fas fa-droplet"></i><span>Water Source</span>
                </button>
                <button type="button" data-form="impact-form"
                    class="log-btn bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-4 rounded-lg flex items-center justify-center space-x-2 transition-colors">
                    <i class="fas fa-person-digging"></i><span>Human Impact</span>
                </button>
            </div>

            <div id="animal-form" class="log-form hidden p-6 bg-gray-50 rounded-lg border space-y-4">
                <h3 class="font-semibold text-lg text-gray-700">Animal Sighting Details</h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sighting Type</label>
                    <div class="flex space-x-4"><label class="flex items-center"><input type="radio"
                                name="animal_sighting[sighting_type]" value="Direct" class="mr-2"> Direct</label><label
                            class="flex items-center"><input type="radio" name="animal_sighting[sighting_type]"
                                value="Indirect" class="mr-2"> Indirect</label></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label for="species" class="block text-sm font-medium">Species</label><input type="text"
                            name="animal_sighting[species]" placeholder="e.g., Leopard"
                            class="w-full p-2 border rounded-md"></div>
                    <div><label for="animal_count" class="block text-sm font-medium">Number of Animals</label><input
                            type="number" name="animal_sighting[count]" min="1" class="w-full p-2 border rounded-md"></div>
                </div>
                <div><label for="animal_notes" class="block text-sm font-medium">Notes</label><textarea
                        name="animal_sighting[notes]" rows="3" placeholder="e.g., Sighting of tracks, scat, calls..."
                        class="w-full p-2 border rounded-md"></textarea></div>
                <div><label class="block text-sm font-medium">Photo Evidence</label><input type="file"
                        name="animal_sighting[photos][]" multiple
                        class="w-full text-sm file:rounded-full file:border-0 file:bg-gray-200 file:px-4 file:py-2"></div>
            </div>

            <div id="water-form" class="log-form hidden p-6 bg-gray-50 rounded-lg border space-y-4">
                <h3 class="font-semibold text-lg text-gray-700">Water Source Details</h3>
                <div><label class="block text-sm font-medium mb-2">Source Type</label>
                    <div class="flex space-x-4"><label class="flex items-center"><input type="radio"
                                name="water_source[source_type]" value="Natural" class="mr-2"> Natural</label><label
                            class="flex items-center"><input type="radio" name="water_source[source_type]"
                                value="Artificial" class="mr-2"> Artificial</label></div>
                </div>
                <div><label class="block text-sm font-medium mb-2">Is it Dry?</label>
                    <div class="flex space-x-4"><label class="flex items-center"><input type="radio"
                                name="water_source[is_dry]" value="Yes" class="mr-2"> Yes</label><label
                            class="flex items-center"><input type="radio" name="water_source[is_dry]" value="No"
                                class="mr-2"> No</label></div>
                </div>
                <div><label for="water_quality" class="block text-sm font-medium">Water Quality</label><select
                        name="water_source[quality]" class="w-full p-2 border rounded-md">
                        <option>Clean</option>
                        <option>Muddy</option>
                        <option>Opaque</option>
                        <option>Turbid</option>
                    </select></div>
            </div>

            <div id="impact-form" class="log-form hidden p-6 bg-gray-50 rounded-lg border space-y-4">
                <h3 class="font-semibold text-lg text-gray-700">Human Impact Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label for="human_activity" class="block text-sm font-medium">Type of Human Activity</label><input
                            type="text" name="human_impact[activity]" placeholder="e.g., Wood cutting"
                            class="w-full p-2 border rounded-md"></div>
                    <div><label for="action_taken" class="block text-sm font-medium">Action Taken</label><input type="text"
                            name="human_impact[action_taken]" placeholder="e.g., Warned individuals"
                            class="w-full p-2 border rounded-md"></div>
                </div>
                <div><label class="block text-sm font-medium">Evidence Photo</label><input type="file"
                        name="human_impact[photos][]" multiple
                        class="w-full text-sm file:rounded-full file:border-0 file:bg-gray-200 file:px-4 file:py-2"></div>
            </div>
        </div>

        {{-- =================================== --}}
        {{-- SUBMIT BUTTON --}}
        {{-- =================================== --}}
        <div class="flex justify-end pt-8 mt-8 border-t">
            <button type="submit"
                class="w-full md:w-auto bg-green-700 text-white py-3 px-8 rounded-lg font-semibold hover:bg-green-800 transition duration-300">Save
                Patrol Log</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        console.log("Script loaded ✅");

        document.addEventListener('DOMContentLoaded', () => {
            const logBtns = document.querySelectorAll('.log-btn');


            // const allButton = document.getElementById('all-btn');
            // // console.log(animalForm, "anime form")

            // allButton.addEventListener('click', (event) => {

            //     const button = event.target.closest('button');
            //     if (button) {
            //         const formId = button.getAttribute('data-form');
            //         console.log(formId, 'form id')

            //     }
            // })

            logBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const formId = btn.dataset.form;
                    const formElement = document.getElementById(formId);
                    const isActive = btn.classList.contains('active-btn');

                    // Deactivate all buttons first
                    logBtns.forEach(b => {
                        b.classList.remove('active-btn', 'bg-green-600', 'text-white');
                        document.getElementById(b.dataset.form).classList.add('hidden');
                    });

                    // If the button was not active, activate it and show its form
                    if (!isActive) {
                        btn.classList.add('active-btn', 'bg-green-600', 'text-white');
                        formElement.classList.remove('hidden');
                    }
                });
            });
        });
    </script>

    <style>
        .log-btn.active-btn {
            background-color: #166534;
            /* dark-green */
            color: white;
        }

        .log-form {
            margin-top: 1.5rem;
        }
    </style>
@endpush