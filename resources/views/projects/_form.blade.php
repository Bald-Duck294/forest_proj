@csrf
<div class="bg-white p-8 rounded-lg shadow-md space-y-8">
    
    <div class="border-b pb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Project Initiation</h3>
        <div class="space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Project Name</label>
                <input type="text" name="title" id="title" value="{{ old('title', $project['title'] ?? '') }}" required class="w-full p-2 border rounded-md">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Project Type</label>
                    <select name="type" id="type" class="w-full p-2 border rounded-md">
                        <option @selected(old('type', $project['type'] ?? '') == 'Plantation')>Plantation</option>
                        <option @selected(old('type', $project['type'] ?? '') == 'Forest Road')>Forest Road</option>
                        <option @selected(old('type', $project['type'] ?? '') == 'Habitat Restoration')>Habitat Restoration</option>
                        <option @selected(old('type', $project['type'] ?? '') == 'Eco-Tourism')>Eco-Tourism</option>
                        <option @selected(old('type', $project['type'] ?? '') == 'Other')>Other</option>
                    </select>
                </div>
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $project['start_date'] ?? '') }}" class="w-full p-2 border rounded-md">
                </div>
            </div>
        </div>
    </div>
    
    <div class="border-b pb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Progress Update</h3>
        <div class="space-y-4">
             <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Progress Status</label>
                <select name="status" id="status" class="w-full p-2 border rounded-md">
                    <option @selected(old('status', $project['status'] ?? '') == 'Planning')>Planning</option>
                    <option @selected(old('status', $project['status'] ?? '') == 'In Progress')>In Progress</option>
                    <option @selected(old('status', $project['status'] ?? '') == 'Completed')>Completed</option>
                </select>
            </div>
            <div>
                <label for="photos" class="block text-sm font-medium text-gray-700 mb-1">Progress Photos</label>
                <input type="file" name="photos[]" id="photos" multiple class="w-full text-sm">
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Completion Report</h3>
        <div class="space-y-4">
            <div>
                <label for="summary" class="block text-sm font-medium text-gray-700 mb-1">Final Summary</label>
                <textarea name="summary" id="summary" rows="4" class="w-full p-2 border rounded-md">{{ old('summary', $project['summary'] ?? '') }}</textarea>
            </div>
            {{-- <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Digital Signature</label>
                <div class="border rounded-md bg-gray-50"><canvas id="signature-pad" height="150" class="w-full"></canvas></div>
                <input type="hidden" name="signature" id="signature-input">
                <button type="button" id="clear-signature" class="text-sm text-gray-600 mt-1">Clear</button>
            </div> --}}
        </div>
    </div>

    <div class="flex justify-end pt-8 mt-8 border-t">
        <button type="submit" class="w-full md:w-auto bg-green-700 text-white py-3 px-6 rounded-lg font-semibold hover:bg-green-800">
            {{ $isEdit ?? false ? 'Save Changes' : 'Create Project' }}
        </button>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('signature-pad');
        if (canvas) {
            const signaturePad = new SignaturePad(canvas);
            const clearButton = document.getElementById('clear-signature');
            const form = canvas.closest('form');
            const signatureInput = document.getElementById('signature-input');

            clearButton.addEventListener('click', () => signaturePad.clear());

            form.addEventListener('submit', () => {
                if (!signaturePad.isEmpty()) {
                    signatureInput.value = signaturePad.toDataURL('image/png');
                }
            });
        }
    });
</script>
@endpush