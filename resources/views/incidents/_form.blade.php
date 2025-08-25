@csrf
<div class="bg-white p-8 rounded-lg shadow-md space-y-6">
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Incident Title</label>
        <input type="text" name="title" id="title" value="{{ old('title', $incident['title'] ?? '') }}" required class="w-full p-2 border rounded-md">
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="w-full p-2 border rounded-md">
                <option @selected(old('status', $incident['status'] ?? '') == 'New')>New</option>
                <option @selected(old('status', $incident['status'] ?? '') == 'In Progress')>In Progress</option>
                <option @selected(old('status', $incident['status'] ?? '') == 'Resolved')>Resolved</option>
            </select>
        </div>
        <div>
            <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
            <input type="date" name="date" id="date" value="{{ old('date', $incident['date'] ?? '') }}" class="w-full p-2 border rounded-md">
        </div>
        <div>
            <label for="beat" class="block text-sm font-medium text-gray-700 mb-1">Beat</label>
            <input type="text" name="beat" id="beat" value="{{ old('beat', $incident['beat'] ?? '') }}" class="w-full p-2 border rounded-md">
        </div>
    </div>
    <div>
        <label for="details" class="block text-sm font-medium text-gray-700 mb-1">Details</label>
        <textarea name="details" id="details" rows="5" class="w-full p-2 border rounded-md">{{ old('details', $incident['details'] ?? '') }}</textarea>
    </div>
    <div>
        <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Photo Evidence</label>
        <input type="file" name="photo" id="photo" class="w-full text-sm">
        @if(isset($incident['image']))
            <img src="{{ $incident['image'] }}" alt="Current Photo" class="mt-4 w-40 h-40 object-cover rounded-md">
        @endif
    </div>
    <div class="flex justify-end pt-6 border-t">
        <button type="submit" class="bg-green-700 text-white py-2 px-6 rounded-lg font-semibold hover:bg-green-800">
            {{ $isEdit ?? false ? 'Save Changes' : 'Create Incident' }}
        </button>
    </div>
</div>