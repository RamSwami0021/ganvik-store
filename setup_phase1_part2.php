<?php
/**
 * Dental Clinic System - Phase 1 Part 2
 * Remaining Views & Components
 */

echo "🚀 Starting Phase 1 Part 2: Remaining Views & Components\n";
echo "=====================================================\n";

createRemainingFiles();
echo "✅ Phase 1 Part 2 Completed!\n";

function createRemainingFiles() {
    echo "📁 Creating remaining views and components...\n";
    
    // ============ PATIENT VIEWS ============
    createFile('resources/views/patients/show.blade.php', '@extends("layouts.app")

@section("title", $patient->full_name)

@section("content")
<div class="space-y-6">
    <!-- Patient Header -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $patient->full_name }}</h3>
                    <p class="text-gray-600">{{ $patient->patient_id }} • {{ $patient->age }} years • {{ ucfirst($patient->gender) }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route("patients.edit", $patient) }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-edit mr-2"></i>Edit Patient
                    </a>
                    <a href="{{ route("appointments.create", ["patient_id" => $patient->id]) }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                        <i class="fas fa-calendar-plus mr-2"></i>New Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Personal Info -->
        <div class="space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Personal Information</h4>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Phone:</span>
                        <span class="text-gray-900">{{ $patient->phone }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Email:</span>
                        <span class="text-gray-900">{{ $patient->email ?? "N/A" }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Date of Birth:</span>
                        <span class="text-gray-900">{{ $patient->date_of_birth->format("M d, Y") }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Emergency Contact:</span>
                        <span class="text-gray-900">{{ $patient->emergency_contact ?? "N/A" }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="font-medium text-gray-700">Emergency Phone:</span>
                        <span class="text-gray-900">{{ $patient->emergency_phone ?? "N/A" }}</span>
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Address</h4>
                </div>
                <div class="p-6">
                    <p class="text-gray-700">{{ $patient->address ?? "No address provided" }}</p>
                </div>
            </div>
        </div>

        <!-- Middle Column - Medical Info -->
        <div class="space-y-6">
            <!-- Medical Information -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Medical Information</h4>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <h5 class="font-medium text-gray-700 mb-2">Medical History</h5>
                        <p class="text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $patient->medical_history ?? "No medical history recorded" }}</p>
                    </div>
                    <div>
                        <h5 class="font-medium text-gray-700 mb-2">Allergies</h5>
                        <p class="text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $patient->allergies ?? "No allergies recorded" }}</p>
                    </div>
                    <div>
                        <h5 class="font-medium text-gray-700 mb-2">Medications</h5>
                        <p class="text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $patient->medications ?? "No medications recorded" }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Quick Actions & Recent Activity -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Quick Actions</h4>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route("appointments.create", ["patient_id" => $patient->id]) }}" class="w-full bg-blue-50 text-blue-700 px-4 py-3 rounded-lg hover:bg-blue-100 transition duration-200 flex items-center justify-between border border-blue-200">
                        <span class="font-medium">Book Appointment</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#" class="w-full bg-green-50 text-green-700 px-4 py-3 rounded-lg hover:bg-green-100 transition duration-200 flex items-center justify-between border border-green-200">
                        <span class="font-medium">Add Treatment Record</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#" class="w-full bg-purple-50 text-purple-700 px-4 py-3 rounded-lg hover:bg-purple-100 transition duration-200 flex items-center justify-between border border-purple-200">
                        <span class="font-medium">Upload Documents</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Recent Appointments -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Recent Appointments</h4>
                </div>
                <div class="p-6">
                    @if($recentAppointments->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentAppointments as $appointment)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $appointment->appointment_date->format("M d, h:i A") }}</p>
                                    <p class="text-sm text-gray-600">Dr. {{ $appointment->doctor->name }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $appointment->status === "scheduled" ? "bg-blue-100 text-blue-800" : "" }}
                                    {{ $appointment->status === "completed" ? "bg-green-100 text-green-800" : "" }}
                                    {{ $appointment->status === "cancelled" ? "bg-red-100 text-red-800" : "" }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                        @if($patient->appointments->count() > 5)
                        <div class="mt-4 text-center">
                            <a href="{{ route("appointments.index") }}?patient={{ $patient->id }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                View all {{ $patient->appointments->count() }} appointments
                            </a>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-6">
                            <i class="fas fa-calendar-times text-gray-400 text-3xl mb-3"></i>
                            <p class="text-gray-600">No appointments yet</p>
                            <a href="{{ route("appointments.create", ["patient_id" => $patient->id]) }}" class="inline-block mt-2 text-blue-600 hover:text-blue-800 font-medium">
                                Schedule first appointment
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection');

    createFile('resources/views/patients/edit.blade.php', '@extends("layouts.app")

@section("title", "Edit Patient")

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-user-edit text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Edit Patient</h3>
                    <p class="text-gray-600">Update patient information</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <form action="{{ route("patients.update", $patient) }}" method="POST">
                @csrf
                @method("PUT")
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Personal Information -->
                    <div class="space-y-6">
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">Personal Information</h4>
                        
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                            <input type="text" name="first_name" id="first_name" value="{{ old("first_name", $patient->first_name) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                        
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                            <input type="text" name="last_name" id="last_name" value="{{ old("last_name", $patient->last_name) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old("email", $patient->email) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                            <input type="text" name="phone" id="phone" value="{{ old("phone", $patient->phone) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="space-y-6">
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2">Additional Information</h4>
                        
                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old("date_of_birth", $patient->date_of_birth->format("Y-m-d")) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                        
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender *</label>
                            <select name="gender" id="gender" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old("gender", $patient->gender) == "male" ? "selected" : "" }}>Male</option>
                                <option value="female" {{ old("gender", $patient->gender) == "female" ? "selected" : "" }}>Female</option>
                                <option value="other" {{ old("gender", $patient->gender) == "other" ? "selected" : "" }}>Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="emergency_contact" class="block text-sm font-medium text-gray-700 mb-1">Emergency Contact</label>
                            <input type="text" name="emergency_contact" id="emergency_contact" value="{{ old("emergency_contact", $patient->emergency_contact) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                        
                        <div>
                            <label for="emergency_phone" class="block text-sm font-medium text-gray-700 mb-1">Emergency Phone</label>
                            <input type="text" name="emergency_phone" id="emergency_phone" value="{{ old("emergency_phone", $patient->emergency_phone) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Address</h4>
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Full Address</label>
                        <textarea name="address" id="address" rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">{{ old("address", $patient->address) }}</textarea>
                    </div>
                </div>

                <!-- Medical Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Medical History</h4>
                        <textarea name="medical_history" id="medical_history" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">{{ old("medical_history", $patient->medical_history) }}</textarea>
                    </div>
                    
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">Allergies & Medications</h4>
                        <div class="space-y-4">
                            <div>
                                <label for="allergies" class="block text-sm font-medium text-gray-700 mb-1">Allergies</label>
                                <textarea name="allergies" id="allergies" rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">{{ old("allergies", $patient->allergies) }}</textarea>
                            </div>
                            <div>
                                <label for="medications" class="block text-sm font-medium text-gray-700 mb-1">Current Medications</label>
                                <textarea name="medications" id="medications" rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">{{ old("medications", $patient->medications) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route("patients.show", $patient) }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition duration-200 font-semibold">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-save mr-2"></i>Update Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection');

    // ============ APPOINTMENT VIEWS ============
    createFile('resources/views/appointments/index.blade.php', '@extends("layouts.app")

@section("title", "Appointments")

@section("content")
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Appointments</h3>
                    <p class="text-gray-600">Manage patient appointments</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route("appointments.calendar") }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition duration-200 font-semibold">
                        <i class="fas fa-calendar mr-2"></i>Calendar View
                    </a>
                    <a href="{{ route("appointments.create") }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-plus mr-2"></i>New Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Patient
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Doctor
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Date & Time
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Duration
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $appointment->patient->full_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $appointment->patient->phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">Dr. {{ $appointment->doctor->name }}</div>
                            <div class="text-sm text-gray-500">{{ $appointment->doctor->specialization }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900">{{ $appointment->appointment_date->format("M d, Y") }}</div>
                            <div class="text-sm text-gray-500">{{ $appointment->appointment_date->format("h:i A") }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $appointment->duration }} minutes
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $appointment->status === "scheduled" ? "bg-blue-100 text-blue-800" : "" }}
                                {{ $appointment->status === "confirmed" ? "bg-green-100 text-green-800" : "" }}
                                {{ $appointment->status === "in_progress" ? "bg-yellow-100 text-yellow-800" : "" }}
                                {{ $appointment->status === "completed" ? "bg-gray-100 text-gray-800" : "" }}
                                {{ $appointment->status === "cancelled" ? "bg-red-100 text-red-800" : "" }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route("appointments.show", $appointment) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded transition duration-200">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                                <a href="{{ route("appointments.edit", $appointment) }}" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1 rounded transition duration-200">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-400 mb-4">
                                <i class="fas fa-calendar-times text-4xl"></i>
                            </div>
                            <p class="text-gray-600 text-lg">No appointments found</p>
                            <a href="{{ route("appointments.create") }}" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                Create First Appointment
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($appointments->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $appointments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection');

    createFile('resources/views/appointments/create.blade.php', '@extends("layouts.app")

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
                                Can\'t find the patient? 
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
    // Set default datetime to next available slot
    const now = new Date();
    now.setMinutes(Math.ceil(now.getMinutes() / 30) * 30); // Round to next 30 minutes
    document.getElementById("appointment_date").value = now.toISOString().slice(0, 16);
});
</script>
@endsection');

    createFile('resources/views/appointments/edit.blade.php', '@extends("layouts.app")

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
                                   value="{{ old("appointment_date", $appointment->appointment_date->format("Y-m-d\\TH:i")) }}" required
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
@endsection');

    createFile('resources/views/appointments/show.blade.php', '@extends("layouts.app")

@section("title", "Appointment Details")

@section("content")
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Appointment Header -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Appointment Details</h3>
                    <p class="text-gray-600">Appointment ID: #{{ $appointment->id }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route("appointments.edit", $appointment) }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route("appointments.index") }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition duration-200 font-semibold">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Appointment Details -->
        <div class="space-y-6">
            <!-- Appointment Information -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Appointment Information</h4>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Date & Time:</span>
                        <span class="text-gray-900 font-semibold">{{ $appointment->appointment_date->format("M d, Y h:i A") }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Duration:</span>
                        <span class="text-gray-900">{{ $appointment->duration }} minutes</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-700">Status:</span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $appointment->status === "scheduled" ? "bg-blue-100 text-blue-800" : "" }}
                            {{ $appointment->status === "confirmed" ? "bg-green-100 text-green-800" : "" }}
                            {{ $appointment->status === "in_progress" ? "bg-yellow-100 text-yellow-800" : "" }}
                            {{ $appointment->status === "completed" ? "bg-gray-100 text-gray-800" : "" }}
                            {{ $appointment->status === "cancelled" ? "bg-red-100 text-red-800" : "" }}">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="font-medium text-gray-700">Created:</span>
                        <span class="text-gray-900">{{ $appointment->created_at->format("M d, Y") }}</span>
                    </div>
                </div>
            </div>

            <!-- Doctor Information -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Doctor Information</h4>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-md text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Dr. {{ $appointment->doctor->name }}</p>
                            <p class="text-sm text-gray-600">{{ $appointment->doctor->specialization }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->doctor->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Middle Column - Patient Information -->
        <div class="space-y-6">
            <!-- Patient Information -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Patient Information</h4>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $appointment->patient->full_name }}</p>
                            <p class="text-sm text-gray-600">{{ $appointment->patient->patient_id }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Phone:</span>
                            <span class="text-gray-900">{{ $appointment->patient->phone }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email:</span>
                            <span class="text-gray-900">{{ $appointment->patient->email ?? "N/A" }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Age:</span>
                            <span class="text-gray-900">{{ $appointment->patient->age }} years</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Gender:</span>
                            <span class="text-gray-900 capitalize">{{ $appointment->patient->gender }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <a href="{{ route("patients.show", $appointment->patient) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-external-link-alt mr-1"></i>View Patient Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Notes & Actions -->
        <div class="space-y-6">
            <!-- Reason & Notes -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Appointment Details</h4>
                </div>
                <div class="p-6 space-y-4">
                    @if($appointment->reason)
                    <div>
                        <h5 class="font-medium text-gray-700 mb-2">Reason for Visit</h5>
                        <p class="text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $appointment->reason }}</p>
                    </div>
                    @endif
                    
                    @if($appointment->notes)
                    <div>
                        <h5 class="font-medium text-gray-700 mb-2">Additional Notes</h5>
                        <p class="text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $appointment->notes }}</p>
                    </div>
                    @endif
                    
                    @if(!$appointment->reason && !$appointment->notes)
                    <div class="text-center py-4">
                        <i class="fas fa-sticky-note text-gray-400 text-2xl mb-2"></i>
                        <p class="text-gray-600">No additional details provided</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900">Quick Actions</h4>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route("appointments.edit", $appointment) }}" class="w-full bg-blue-50 text-blue-700 px-4 py-3 rounded-lg hover:bg-blue-100 transition duration-200 flex items-center justify-between border border-blue-200">
                        <span class="font-medium">Edit Appointment</span>
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{ route("patients.show", $appointment->patient) }}" class="w-full bg-green-50 text-green-700 px-4 py-3 rounded-lg hover:bg-green-100 transition duration-200 flex items-center justify-between border border-green-200">
                        <span class="font-medium">View Patient</span>
                        <i class="fas fa-user"></i>
                    </a>
                    <a href="{{ route("appointments.create", ["patient_id" => $appointment->patient_id]) }}" class="w-full bg-purple-50 text-purple-700 px-4 py-3 rounded-lg hover:bg-purple-100 transition duration-200 flex items-center justify-between border border-purple-200">
                        <span class="font-medium">New Appointment</span>
                        <i class="fas fa-calendar-plus"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection');

    createFile('resources/views/appointments/calendar.blade.php', '@extends("layouts.app")

@section("title", "Appointment Calendar")

@section("content")
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Appointment Calendar</h3>
                    <p class="text-gray-600">View and manage appointments in calendar view</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route("appointments.index") }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition duration-200 font-semibold">
                        <i class="fas fa-list mr-2"></i>List View
                    </a>
                    <a href="{{ route("appointments.create") }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        <i class="fas fa-plus mr-2"></i>New Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar -->
    <div class="bg-white rounded-xl shadow-lg">
        <div class="p-6">
            <div id="calendar" class="fc"></div>
        </div>
    </div>
</div>
@endsection

@push("styles")
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
@endpush

@push("scripts")
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const calendarEl = document.getElementById("calendar");
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: "dayGridMonth",
        headerToolbar: {
            left: "prev,next today",
            center: "title",
            right: "dayGridMonth,timeGridWeek,timeGridDay"
        },
        events: "{{ route("appointments.calendar.data") }}",
        eventClick: function(info) {
            window.location.href = "/appointments/" + info.event.id;
        },
        dateClick: function(info) {
            window.location.href = "{{ route("appointments.create") }}?date=" + info.dateStr;
        },
        eventTimeFormat: {
            hour: "2-digit",
            minute: "2-digit",
            hour12: true
        }
    });
    calendar.render();
});
</script>
@endpush');

    echo "✅ All Phase 1 files created successfully!\n";
}

function createFile($path, $content) {
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($path, $content);
    echo "✅ Created: $path\n";
}
?>