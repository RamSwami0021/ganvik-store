@extends("layouts.app")

@section("title", "Dashboard")

@section("content")
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-xl">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Patients</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats["total_patients"] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-xl">
                    <i class="fas fa-user-md text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Doctors</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats["total_doctors"] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-xl">
                    <i class="fas fa-calendar-alt text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Today's Appointments</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats["today_appointments"] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-xl">
                    <i class="fas fa-clock text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Appointments</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats["pending_appointments"] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Appointments -->
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Today's Appointments</h3>
                    <a href="{{ route("appointments.index") }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentAppointments as $appointment)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $appointment->patient->full_name }}</p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-clock mr-1"></i>{{ $appointment->appointment_date->format("h:i A") }}
                                    • Dr. {{ $appointment->doctor->name }}
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $appointment->status === "scheduled" ? "bg-blue-100 text-blue-800" : "" }}
                            {{ $appointment->status === "confirmed" ? "bg-green-100 text-green-800" : "" }}
                            {{ $appointment->status === "in_progress" ? "bg-yellow-100 text-yellow-800" : "" }}
                            {{ $appointment->status === "completed" ? "bg-gray-100 text-gray-800" : "" }}">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-600">No appointments for today</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Patients -->
        <div class="bg-white rounded-xl shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Patients</h3>
                    <a href="{{ route("patients.index") }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentPatients as $patient)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-injured text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $patient->full_name }}</p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-phone mr-1"></i>{{ $patient->phone }}
                                    • {{ $patient->age }} years
                                </p>
                            </div>
                        </div>
                        <span class="text-sm text-gray-500 font-mono">{{ $patient->patient_id }}</span>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-users text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-600">No patients yet</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route("patients.create") }}" class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200 border border-blue-200 group">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition duration-200">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-900">Add New Patient</p>
                        <p class="text-sm text-gray-600">Register a new patient</p>
                    </div>
                </div>
            </a>

            <a href="{{ route("appointments.create") }}" class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition duration-200 border border-green-200 group">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition duration-200">
                        <i class="fas fa-calendar-plus text-green-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-900">Book Appointment</p>
                        <p class="text-sm text-gray-600">Schedule new appointment</p>
                    </div>
                </div>
            </a>

            <a href="{{ route("calendar") }}" class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition duration-200 border border-purple-200 group">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition duration-200">
                        <i class="fas fa-calendar-alt text-purple-600"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-900">View Calendar</p>
                        <p class="text-sm text-gray-600">Monthly schedule view</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection