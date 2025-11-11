@extends("layouts.app")

@section("title", "Appointment Calendar")

@section("content")
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Appointment Calendar</h3>
                    <p class="text-gray-600">View all appointments in calendar view</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route("appointments.index") }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200">
                        List View
                    </a>
                    <a href="{{ route("appointments.create") }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                        New Appointment
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: '{{ route("calendar.data") }}',
        eventClick: function(info) {
            window.location.href = '/appointments/' + info.event.id;
        },
        dateClick: function(info) {
            window.location.href = '{{ route("appointments.create") }}?datetime=' + info.dateStr + 'T10:00:00';
        }
    });
    calendar.render();
});
</script>

<style>
.fc-event {
    cursor: pointer;
    border: none;
    padding: 2px 4px;
    font-size: 12px;
}
</style>
@endsection