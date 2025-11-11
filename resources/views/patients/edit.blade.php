@extends("layouts.app")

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
@endsection