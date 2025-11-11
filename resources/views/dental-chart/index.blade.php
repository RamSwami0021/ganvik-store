@extends("layouts.app")

@section("title", "Dental Chart - " . $patient->full_name)

@section("content")
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Dental Chart</h3>
                    <p class="text-gray-600">Patient: {{ $patient->full_name }}</p>
                </div>
                <a href="{{ route("patients.show", $patient) }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Patient
                </a>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Dental Chart Component -->
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <div class="text-center mb-8">
                    <h4 class="text-lg font-semibold text-gray-800">Permanent Dentition</h4>
                    <p class="text-sm text-gray-600">FDI Tooth Numbering System</p>
                </div>
                
                <!-- Upper Jaw -->
                <div class="mb-8">
                    <div class="text-center mb-4">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">Upper Jaw</span>
                    </div>
                    <div class="grid grid-cols-8 gap-2 justify-center max-w-2xl mx-auto">
                        @foreach([18,17,16,15,14,13,12,11,21,22,23,24,25,26,27,28] as $tooth)
                        <div class="text-center">
                            <div class="tooth-item tooth-{{ $conditions[$tooth]->condition_type ?? "healthy" }} mx-auto mb-1 cursor-pointer transform hover:scale-110 transition duration-200"
                                 onclick="editTooth({{ $tooth }}, {{ $conditions[$tooth] ?? "null" }})">
                                <div class="w-8 h-12 bg-white border-2 border-gray-300 rounded-lg flex items-center justify-center">
                                    <span class="text-xs font-bold">{{ $tooth }}</span>
                                </div>
                            </div>
                            <span class="text-xs text-gray-600">{{ $conditions[$tooth]->condition_type_text ?? "Healthy" }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Lower Jaw -->
                <div>
                    <div class="text-center mb-4">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Lower Jaw</span>
                    </div>
                    <div class="grid grid-cols-8 gap-2 justify-center max-w-2xl mx-auto">
                        @foreach([48,47,46,45,44,43,42,41,31,32,33,34,35,36,37,38] as $tooth)
                        <div class="text-center">
                            <div class="tooth-item tooth-{{ $conditions[$tooth]->condition_type ?? "healthy" }} mx-auto mb-1 cursor-pointer transform hover:scale-110 transition duration-200"
                                 onclick="editTooth({{ $tooth }}, {{ $conditions[$tooth] ?? "null" }})">
                                <div class="w-8 h-12 bg-white border-2 border-gray-300 rounded-lg flex items-center justify-center">
                                    <span class="text-xs font-bold">{{ $tooth }}</span>
                                </div>
                            </div>
                            <span class="text-xs text-gray-600">{{ $conditions[$tooth]->condition_type_text ?? "Healthy" }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Tooth Condition Legend -->
            <div class="mt-8 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($conditionTypes as $key => $label)
                <div class="flex items-center space-x-2">
                    <div class="w-4 h-4 rounded tooth-{{ $key }}"></div>
                    <span class="text-sm text-gray-700">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Tooth Modal -->
<div id="toothModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h4 class="text-lg font-bold mb-4">Edit Tooth Condition - Tooth <span id="modalToothNumber"></span></h4>
        <form id="toothForm">
            @csrf
            <input type="hidden" id="editToothNumber" name="tooth_number">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Condition</label>
                    <select name="condition_type" id="editConditionType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach($conditionTypes as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="editDescription" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Treatment Done</label>
                    <textarea name="treatment_done" id="editTreatmentDone" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
            </div>
        </form>
    </div>
</div>

<style>
.tooth-healthy { background-color: #10B981; border-color: #10B981; }
.tooth-caries { background-color: #EF4444; border-color: #EF4444; }
.tooth-filling { background-color: #3B82F6; border-color: #3B82F6; }
.tooth-crown { background-color: #8B5CF6; border-color: #8B5CF6; }
.tooth-bridge { background-color: #F59E0B; border-color: #F59E0B; }
.tooth-implant { background-color: #6B7280; border-color: #6B7280; }
.tooth-extraction { background-color: #000000; border-color: #000000; }
.tooth-root_canal { background-color: #EC4899; border-color: #EC4899; }
.tooth-missing { background-color: #9CA3AF; border-color: #9CA3AF; }
.tooth-gingivitis { background-color: #F97316; border-color: #F97316; }
.tooth-periodontitis { background-color: #DC2626; border-color: #DC2626; }
</style>

<script>
function editTooth(toothNumber, currentCondition) {
    document.getElementById("modalToothNumber").textContent = toothNumber;
    document.getElementById("editToothNumber").value = toothNumber;
    
    if (currentCondition) {
        document.getElementById("editConditionType").value = currentCondition.condition_type;
        document.getElementById("editDescription").value = currentCondition.description || "";
        document.getElementById("editTreatmentDone").value = currentCondition.treatment_done || "";
    } else {
        document.getElementById("editConditionType").value = "healthy";
        document.getElementById("editDescription").value = "";
        document.getElementById("editTreatmentDone").value = "";
    }
    
    document.getElementById("toothModal").classList.remove("hidden");
}

function closeModal() {
    document.getElementById("toothModal").classList.add("hidden");
}

document.getElementById("toothForm").addEventListener("submit", async function(e) {
    e.preventDefault();
    
    const formData = {
        tooth_number: document.getElementById("editToothNumber").value,
        condition_type: document.getElementById("editConditionType").value,
        description: document.getElementById("editDescription").value,
        treatment_done: document.getElementById("editTreatmentDone").value,
        _token: "{{ csrf_token() }}"
    };

    const patientId = {{ $patient->id }};
    
    try {
        const response = await fetch(`/patients/${patientId}/dental-chart/update-tooth`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json",
                "Content-Type": "application/json",
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            location.reload();
        } else {
            alert("Error updating tooth condition");
        }
    } catch (error) {
        console.error("Error:", error);
        alert("Error updating tooth condition");
    }
});

// Close modal when clicking outside
document.getElementById("toothModal").addEventListener("click", function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection