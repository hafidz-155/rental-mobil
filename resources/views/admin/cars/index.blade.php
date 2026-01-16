@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Car Management</h1>
    
    <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
        <!-- Search & Filter Form -->
        <form action="{{ route('admin.cars.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search car or brand..." 
                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-64">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <select name="status" onchange="this.form.submit()" class="py-2 pl-3 pr-8 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="all">All Status</option>
                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
            
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-xl hover:bg-slate-700 transition">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.cars.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-xl shadow-lg transition-all transform hover:scale-105 flex items-center justify-center">
            <i class="fas fa-plus mr-2"></i> Add New
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-4">Vehicle Info</th>
                    <th class="px-6 py-4">Brand</th>
                    <th class="px-6 py-4">Price / Day</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($cars as $car)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="h-12 w-16 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200">
                                @if($car->image)
                                    <img class="h-full w-full object-cover" src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-gray-400"><i class="fas fa-car"></i></div>
                                @endif
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-bold text-gray-900">{{ $car->name }}</div>
                                <div class="text-xs text-gray-500">{{ $car->license_plate }} • {{ $car->year }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $car->brand->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $car->status === 'available' ? 'bg-green-100 text-green-800' : 
                            ($car->status === 'rented' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($car->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center space-x-3">
                            <a href="{{ route('admin.cars.edit', $car->id) }}" class="text-gray-400 hover:text-blue-600 transition-colors" title="Edit">
                                <i class="fas fa-edit text-lg"></i>
                            </a>
                            <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this car?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors" title="Delete">
                                    <i class="fas fa-trash-alt text-lg"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-car fa-3x mb-3 text-gray-300"></i>
                            <p>No cars found. Click the button above to add one.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $cars->links() }}
    </div>
</div>
@endsection
