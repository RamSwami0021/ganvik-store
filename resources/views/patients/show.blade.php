@extends("layouts.app")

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
@endsection