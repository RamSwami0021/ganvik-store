@extends("layouts.app")

@section("title", "Book Appointment")

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-calendar-plus text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Book New Appointment</h3>
                    <p class="text-gray-600">Schedule a new patient appointment</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <form action="{{ route("appointments.store") }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Patient Selection -->
                    <div class="space-y-6">
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">Patient Information</h4>
                        
                        <div>
                            <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-1">Select Patient *</label>
                            <select name="patient_id" id="patient_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="">Select Patient</option>
                                @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ request("patient_id") == $patient->id ? "selected" : "" }}>
                                    {{ $patient->full_name }} ({{ $patient->patient_id }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-sm text-blue-700">
                                <i class="fas fa-info-circle mr-2"></i>
                                Can't find the patient? 
                                <a href="{{ route("patients.create") }}" class="font-semibold underline">Add new patient</a>
                            </p>
                        </div>
                    </div>

                    <!-- Appointment Details -->
                    <div class="space-y-6">
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">Appointment Details</h4>
                        
                        <div>
                            <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Select Doctor *</label>
                            <select name="doctor_id" id="doctor_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="">Select Doctor</option>
                                @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}">
                                    Dr. {{ $doctor->name }} - {{ $doctor->specialization }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Date & Time *</label>
                            <input type="datetime-local" name="appointment_date" id="appointment_date" required
                                   value="{{ $defaultDateTime ?? now()->addHours(1)->format('Y-m-d\TH:i') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                        
                        <div>
                            <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes) *</label>
                            <select name="duration" id="duration" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="15">15 minutes</option>
                                <option value="30" selected>30 minutes</option>
                                <option value="45">45 minutes</option>
                                <option value="60">60 minutes</option>
                                <option value="90">90 minutes</option>
                                <option value="120">120 minutes</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Additional Information</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Reason for Visit</label>
                            <textarea name="reason" id="reason" rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                      placeholder="Brief reason for the appointment..."></textarea>
                        </div>
                        
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                      placeholder="Any additional notes..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route("appointments.index") }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition duration-200 font-semibold">
                        <i class="fas fa-arrow-left mr-2"></i>Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-calendar-check mr-2"></i>Book Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Set default datetime if not already set
    const datetimeInput = document.getElementById("appointment_date");
    if (!datetimeInput.value) {
        const now = new Date();
        now.setMinutes(Math.ceil(now.getMinutes() / 30) * 30); // Round to next 30 minutes
        datetimeInput.value = now.toISOString().slice(0, 16);
    }
    
    // Check for URL parameters to pre-fill data
    const urlParams = new URLSearchParams(window.location.search);
    const datetimeParam = urlParams.get('datetime');
    if (datetimeParam) {
        datetimeInput.value = datetimeParam.slice(0, 16);
    }
});
</script>
@endsection