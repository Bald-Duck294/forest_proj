@csrf
<div class="bg-white p-8 rounded-lg shadow-md space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Asset Category</label>
            <select name="category" id="category" class="w-full p-2 border rounded-md">
                <option @selected(old('category', $asset['category'] ?? '') == 'Offices / Govt Residence')>Offices / Govt Residence</option>
                <option @selected(old('category', $asset['category'] ?? '') == 'Nursery')>Nursery</option>
                <option @selected(old('category', $asset['category'] ?? '') == 'Plantations')>Plantations</option>
                <option @selected(old('category', $asset['category'] ?? '') == 'Eco Tourism Sites')>Eco Tourism Sites</option>
            </select>
        </div>
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Asset Name / ID</label>
            <input type="text" name="name" id="name" value="{{ old('name', $asset['name'] ?? '') }}" required class="w-full p-2 border rounded-md">
        </div>
        <div>
            <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Asset Condition</label>
            <select name="condition" id="condition" class="w-full p-2 border rounded-md">
                <option @selected(old('condition', $asset['condition'] ?? '') == 'Good')>Good</option>
                <option @selected(old('condition', $asset['condition'] ?? '') == 'Needs Repair')>Needs Repair</option>
                <option @selected(old('condition', $asset['condition'] ?? '') == 'Poor')>Poor</option>
                <option @selected(old('condition', $asset['condition'] ?? '') == 'Not in Use')>Not in Use</option>
            </select>
        </div>
        <div>
            <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Year of Establishment</label>
            <input type="number" name="year" id="year" placeholder="YYYY" value="{{ old('year', $asset['year'] ?? '') }}" class="w-full p-2 border rounded-md">
        </div>
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea name="description" id="description" rows="4" class="w-full p-2 border rounded-md">{{ old('description', $asset['description'] ?? '') }}</textarea>
    </div>
    <div>
        <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
        <input type="file" name="photo" id="photo" class="w-full text-sm">
    </div>
    <div class="flex justify-end pt-6 border-t">
        <button type="submit" class="bg-green-700 text-white py-2 px-6 rounded-lg font-semibold hover:bg-green-800">
            {{ $isEdit ?? false ? 'Save Changes' : 'Save Asset' }}
        </button>
    </div>
</div>