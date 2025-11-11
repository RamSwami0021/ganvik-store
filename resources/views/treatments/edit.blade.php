@extends("layouts.app")

@section("title", "Edit Treatment")

@section("content")
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Edit Treatment</h3>
        
        <form action="{{ route("treatments.update", $treatment) }}" method="POST">
            @csrf
            @method("PUT")
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Treatment Name</label>
                    <input type="text" name="name" value="{{ $treatment->name }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $treatment->description }}</textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cost ($)</label>
                        <input type="number" name="cost" step="0.01" min="0" value="{{ $treatment->cost }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration (minutes)</label>
                        <input type="number" name="duration" min="5" value="{{ $treatment->duration }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ $treatment->category == $key ? "selected" : "" }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $treatment->is_active ? "checked" : "" }} class="rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Active</span>
                    </label>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route("treatments.index") }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Treatment</button>
            </div>
        </form>
    </div>
</div>
@endsection