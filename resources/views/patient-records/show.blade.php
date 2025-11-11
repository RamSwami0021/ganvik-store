@extends("layouts.app")

@section("title", "Patient Record - " . $patientRecord->patient->full_name)

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Patient Record</h3>
                    <p class="text-gray-600">{{ $patientRecord->patient->full_name }} - {{ $patientRecord->record_date->format("M d, Y") }}</p>
                </div>
                <a href="{{ route("patient-records.index") }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Records
                </a>
            </div>
        </div>
        
        <div class="p-6 space-y-6">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Patient Information</h4>
                    <div class="space-y-2">
                        <p><strong>Patient:</strong> {{ $patientRecord->patient->full_name }}</p>
                        <p><strong>Doctor:</strong> Dr. {{ $patientRecord->doctor->name }}</p>
                        <p><strong>Visit Type:</strong> {{ $patientRecord->visit_type_text }}</p>
                        <p><strong>Record Date:</strong> {{ $patientRecord->record_date->format("M d, Y") }}</p>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Visit Details</h4>
                    <div class="space-y-2">
                        @if($patientRecord->next_visit_date)
                        <p><strong>Next Visit:</strong> {{ $patientRecord->next_visit_date->format("M d, Y") }}</p>
                        @endif
                        @if($patientRecord->appointment)
                        <p><strong>Appointment:</strong> {{ $patientRecord->appointment->appointment_date->format("M d, Y g:i A") }}</p>
                        @endif
                    </div>
                </div>
            </div>
            
            @if($patientRecord->chief_complaint)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Chief Complaint</h4>
                <p class="text-gray-700">{{ $patientRecord->chief_complaint }}</p>
            </div>
            @endif
            
            @if($patientRecord->clinical_findings)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Clinical Findings</h4>
                <p class="text-gray-700">{{ $patientRecord->clinical_findings }}</p>
            </div>
            @endif
            
            @if($patientRecord->diagnosis)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Diagnosis</h4>
                <p class="text-gray-700">{{ $patientRecord->diagnosis }}</p>
            </div>
            @endif
            
            @if($patientRecord->treatment_rendered)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Treatment Rendered</h4>
                <p class="text-gray-700">{{ $patientRecord->treatment_rendered }}</p>
            </div>
            @endif
            
            @if($patientRecord->treatment_plan)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Treatment Plan</h4>
                <p class="text-gray-700">{{ $patientRecord->treatment_plan }}</p>
            </div>
            @endif
            
            @if($patientRecord->recommendations)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Recommendations</h4>
                <p class="text-gray-700">{{ $patientRecord->recommendations }}</p>
            </div>
            @endif
            
            @if($patientRecord->notes)
            <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2">Notes</h4>
                <p class="text-gray-700">{{ $patientRecord->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection