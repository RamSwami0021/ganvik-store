<div class="bg-white rounded-xl shadow-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-900">Appointment Calendar</h3>
        <div class="flex space-x-2">
            <button id="prevWeek" class="bg-gray-100 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-200 transition duration-200">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="nextWeek" class="bg-gray-100 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-200 transition duration-200">
                <i class="fas fa-chevron-right"></i>
            </button>
            <button id="todayBtn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                Today
            </button>
        </div>
    </div>
    
    <div id="weekCalendar" class="border border-gray-200 rounded-lg overflow-hidden">
        <!-- Calendar header with days -->
        <div class="grid grid-cols-8 bg-gray-50 border-b border-gray-200">
            <div class="p-4 border-r border-gray-200 font-semibold text-gray-700">Time</div>
            @php
                $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                $today = now();
                $startOfWeek = $today->startOfWeek();
            @endphp
            @foreach($days as $index => $day)
                @php
                    $currentDay = $startOfWeek->copy()->addDays($index);
                    $isToday = $currentDay->isToday();
                @endphp
                <div class="p-4 text-center border-r border-gray-200 last:border-r-0">
                    <div class="font-semibold text-gray-700">{{ $day }}</div>
                    <div class="text-sm {{ $isToday ? 'bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center mx-auto' : 'text-gray-600' }}">
                        {{ $currentDay->format('d') }}
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Time slots -->
        <div class="divide-y divide-gray-200">
            @php
                $startTime = 8; // 8 AM
                $endTime = 18; // 6 PM
            @endphp
            @for($hour = $startTime; $hour <= $endTime; $hour++)
                <div class="grid grid-cols-8">
                    <div class="p-3 border-r border-gray-200 text-sm text-gray-500 font-medium bg-gray-50">
                        {{ $hour }}:00
                    </div>
                    @foreach($days as $index => $day)
                        <div class="p-1 border-r border-gray-200 last:border-r-0 min-h-16 bg-white hover:bg-gray-50 cursor-pointer appointment-slot"
                             data-day="{{ $index }}"
                             data-hour="{{ $hour }}"
                             data-date="{{ $startOfWeek->copy()->addDays($index)->format('Y-m-d') }}">
                            <!-- Appointments will be populated here via JavaScript -->
                        </div>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</div>

<style>
.appointment-slot {
    position: relative;
    min-height: 4rem;
}

.appointment-event {
    position: absolute;
    left: 2px;
    right: 2px;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    z-index: 10;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.appointment-event.scheduled { background-color: #dbeafe; color: #1e40af; border-left: 3px solid #3b82f6; }
.appointment-event.confirmed { background-color: #dcfce7; color: #166534; border-left: 3px solid #10b981; }
.appointment-event.in_progress { background-color: #fef3c7; color: #92400e; border-left: 3px solid #f59e0b; }
.appointment-event.completed { background-color: #f3f4f6; color: #374151; border-left: 3px solid #6b7280; }
.appointment-event.cancelled { background-color: #fee2e2; color: #991b1b; border-left: 3px solid #ef4444; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('weekCalendar');
    let currentDate = new Date();
    
    // Load appointments for current week
    loadAppointments();
    
    // Navigation buttons
    document.getElementById('prevWeek').addEventListener('click', function() {
        currentDate.setDate(currentDate.getDate() - 7);
        updateCalendarHeader();
        loadAppointments();
    });
    
    document.getElementById('nextWeek').addEventListener('click', function() {
        currentDate.setDate(currentDate.getDate() + 7);
        updateCalendarHeader();
        loadAppointments();
    });
    
    document.getElementById('todayBtn').addEventListener('click', function() {
        currentDate = new Date();
        updateCalendarHeader();
        loadAppointments();
    });
    
    // Click handler for appointment slots
    document.querySelectorAll('.appointment-slot').forEach(slot => {
        slot.addEventListener('click', function() {
            const day = this.dataset.day;
            const hour = this.dataset.hour;
            const date = this.dataset.date;
            
            // Create new appointment at this time
            const appointmentTime = date + 'T' + hour.toString().padStart(2, '0') + ':00';
            window.location.href = '{{ route("appointments.create") }}?datetime=' + appointmentTime;
        });
    });
    
    function updateCalendarHeader() {
        // Update the calendar header with new dates
        // This would require server-side rendering for simplicity
        location.reload(); // For now, reload to show new week
    }
    
    function loadAppointments() {
        const startOfWeek = getStartOfWeek(currentDate);
        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(endOfWeek.getDate() + 7);
        
        fetch(`/appointments/calendar/data?start=${startOfWeek.toISOString()}&end=${endOfWeek.toISOString()}`)
            .then(response => response.json())
            .then(appointments => {
                renderAppointments(appointments);
            })
            .catch(error => console.error('Error loading appointments:', error));
    }
    
    function renderAppointments(appointments) {
        // Clear existing appointments
        document.querySelectorAll('.appointment-event').forEach(event => event.remove());
        
        appointments.forEach(appointment => {
            const appointmentDate = new Date(appointment.start);
            const dayOfWeek = (appointmentDate.getDay() + 6) % 7; // Convert to Mon-Sun (0-6)
            const hour = appointmentDate.getHours();
            const minutes = appointmentDate.getMinutes();
            
            const slot = document.querySelector(`[data-day="${dayOfWeek}"][data-hour="${hour}"]`);
            if (slot) {
                const eventEl = document.createElement('div');
                eventEl.className = `appointment-event ${appointment.status}`;
                eventEl.style.top = (minutes / 60 * 64) + 'px'; // 64px per hour
                eventEl.style.height = '32px';
                eventEl.title = `${appointment.title}\n${appointment.extendedProps.patient} - Dr. ${appointment.extendedProps.doctor}`;
                eventEl.innerHTML = `
                    <div class="font-semibold">${appointment.extendedProps.patient}</div>
                    <div class="text-xs">Dr. ${appointment.extendedProps.doctor}</div>
                `;
                
                eventEl.addEventListener('click', function(e) {
                    e.stopPropagation();
                    window.location.href = `/appointments/${appointment.id}`;
                });
                
                slot.appendChild(eventEl);
            }
        });
    }
    
    function getStartOfWeek(date) {
        const d = new Date(date);
        const day = d.getDay();
        const diff = d.getDate() - day + (day === 0 ? -6 : 1); // adjust when day is sunday
        return new Date(d.setDate(diff));
    }
});
</script>