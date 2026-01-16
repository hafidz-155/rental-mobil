@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Maintenance Record</h1>
        <p class="text-gray-500 text-sm mt-1">Update service details.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.maintenances.update', $maintenance->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Vehicle</label>
                    <select name="car_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none bg-white">
                        <option value="">Select a Car</option>
                        @foreach($cars as $car)
                            <option value="{{ $car->id }}" {{ $maintenance->car_id == $car->id ? 'selected' : '' }}>
                                {{ $car->name }} ({{ $car->license_plate }})
                            </option>
                        @endforeach
                    </select>
                    @error('car_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Service Date</label>
                    <input type="date" name="date" value="{{ $maintenance->date }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none">
                    @error('date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Service Type</label>
                    <input type="text" name="type" value="{{ $maintenance->type }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none">
                    @error('type') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cost (Rp)</label>
                    <input type="number" name="cost" value="{{ $maintenance->cost }}" min="0" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none">
                    @error('cost') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none">{{ $maintenance->description }}</textarea>
                @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                <div class="flex gap-4">
                    <label class="flex items-center">
                        <input type="radio" name="status" value="pending" class="w-4 h-4 text-blue-600" {{ $maintenance->status == 'pending' ? 'checked' : '' }}>
                        <span class="ml-2 text-gray-700">Pending</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="status" value="in_progress" class="w-4 h-4 text-blue-600" {{ $maintenance->status == 'in_progress' ? 'checked' : '' }}>
                        <span class="ml-2 text-gray-700">In Progress</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="status" value="completed" class="w-4 h-4 text-blue-600" {{ $maintenance->status == 'completed' ? 'checked' : '' }}>
                        <span class="ml-2 text-gray-700">Completed</span>
                    </label>
                </div>
                 @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-blue-900/20">
                    Update Record
                </button>
                <a href="{{ route('admin.maintenances.index') }}" class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600 font-semibold hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
