@extends("layouts.app")

@section("title", "Queue Management")

@section("content")
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Today's Queue</h3>
                    <p class="text-gray-600">Manage daily patient appointments</p>
                </div>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    {{ now()->format("l, F j, Y") }}
                </span>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Current Appointment -->
            @if($inProgress)
            <div class="mb-8">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Currently Serving</h4>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h5 class="text-xl font-bold text-gray-900">{{ $inProgress->patient->full_name }}</h5>
                            <p class="text-gray-600">With Dr. {{ $inProgress->doctor->name }}</p>
                            <p class="text-sm text-gray-500">{{ $inProgress->appointment_date->format("g:i A") }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <form action="{{ route("queue.update-status", [$inProgress, "completed"]) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                                    Complete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Upcoming Appointments -->
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Upcoming Appointments</h4>
                <div class="space-y-3">
                    @forelse($todayAppointments as $appointment)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                        <div class="flex justify-between items-center">
                            <div>
                                <h5 class="text-lg font-semibold text-gray-900">{{ $appointment->patient->full_name }}</h5>
                                <p class="text-gray-600">With Dr. {{ $appointment->doctor->name }}</p>
                                <p class="text-sm text-gray-500">{{ $appointment->appointment_date->format("g:i A") }} • {{ $appointment->status }}</p>
                            </div>
                            <div class="flex space-x-2">
                                @if($appointment->status === "scheduled" || $appointment->status === "confirmed")
                                <form action="{{ route("queue.update-status", [$appointment, "in_progress"]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                                        Start
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route("queue.update-status", [$appointment, "cancelled"]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                                        Cancel
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <p class="text-gray-500">No appointments scheduled for today.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection