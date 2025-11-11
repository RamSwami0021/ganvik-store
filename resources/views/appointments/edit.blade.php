@extends("layouts.app")

@section("title", "Edit Appointment")

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-calendar-edit text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Edit Appointment</h3>
                    <p class="text-gray-600">Update appointment details</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <form action="{{ route("appointments.update", $appointment) }}" method="POST">
                @csrf
                @method("PUT")
                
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
                                <option value="{{ $patient->id }}" {{ old("patient_id", $appointment->patient_id) == $patient->id ? "selected" : "" }}>
                                    {{ $patient->full_name }} ({{ $patient->patient_id }})
                                </option>
                                @endforeach
                            </select>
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
                                <option value="{{ $doctor->id }}" {{ old("doctor_id", $appointment->doctor_id) == $doctor->id ? "selected" : "" }}>
                                    Dr. {{ $doctor->name }} - {{ $doctor->specialization }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Date & Time *</label>
                            <input type="datetime-local" name="appointment_date" id="appointment_date" 
                                   value="{{ old("appointment_date", $appointment->appointment_date->format("Y-m-d\TH:i")) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                        
                        <div>
                            <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes) *</label>
                            <select name="duration" id="duration" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="15" {{ old("duration", $appointment->duration) == 15 ? "selected" : "" }}>15 minutes</option>
                                <option value="30" {{ old("duration", $appointment->duration) == 30 ? "selected" : "" }}>30 minutes</option>
                                <option value="45" {{ old("duration", $appointment->duration) == 45 ? "selected" : "" }}>45 minutes</option>
                                <option value="60" {{ old("duration", $appointment->duration) == 60 ? "selected" : "" }}>60 minutes</option>
                                <option value="90" {{ old("duration", $appointment->duration) == 90 ? "selected" : "" }}>90 minutes</option>
                                <option value="120" {{ old("duration", $appointment->duration) == 120 ? "selected" : "" }}>120 minutes</option>
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                            <select name="status" id="status" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="scheduled" {{ old("status", $appointment->status) == "scheduled" ? "selected" : "" }}>Scheduled</option>
                                <option value="confirmed" {{ old("status", $appointment->status) == "confirmed" ? "selected" : "" }}>Confirmed</option>
                                <option value="in_progress" {{ old("status", $appointment->status) == "in_progress" ? "selected" : "" }}>In Progress</option>
                                <option value="completed" {{ old("status", $appointment->status) == "completed" ? "selected" : "" }}>Completed</option>
                                <option value="cancelled" {{ old("status", $appointment->status) == "cancelled" ? "selected" : "" }}>Cancelled</option>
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
                                      placeholder="Brief reason for the appointment...">{{ old("reason", $appointment->reason) }}</textarea>
                        </div>
                        
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                      placeholder="Any additional notes...">{{ old("notes", $appointment->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route("appointments.show", $appointment) }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition duration-200 font-semibold">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-save mr-2"></i>Update Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection