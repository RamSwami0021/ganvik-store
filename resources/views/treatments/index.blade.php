@extends("layouts.app")

@section("title", "Treatments")

@section("content")
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Dental Treatments</h3>
                    <p class="text-gray-600">Manage treatment catalog and pricing</p>
                </div>
                <a href="{{ route("treatments.create") }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                    <i class="fas fa-plus mr-2"></i>Add Treatment
                </a>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($treatments as $treatment)
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-200">
                    <div class="flex justify-between items-start mb-4">
                        <h4 class="text-lg font-semibold text-gray-900">{{ $treatment->name }}</h4>
                        <span class="bg-blue-100 text-blue-800 text-sm px-2 py-1 rounded">
                            {{ $treatment->category }}
                        </span>
                    </div>
                    <p class="text-gray-600 mb-4 text-sm">{{ $treatment->description ?? "No description" }}</p>
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="text-2xl font-bold text-gray-900">${{ number_format($treatment->cost, 2) }}</span>
                            <span class="text-sm text-gray-500 block">{{ $treatment->duration }} mins</span>
                        </div>
                        <a href="{{ route("treatments.edit", $treatment) }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-edit"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection