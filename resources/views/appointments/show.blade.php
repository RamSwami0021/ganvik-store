@extends("layouts.app")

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
@endsection