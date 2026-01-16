@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Our Fleet</h1>
    
    <!-- Search Bar -->
    <form action="{{ route('cars.index') }}" method="GET" class="mb-8">
        <div class="flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Search by car name or brand..." 
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold shadow-md transition">
                Search
            </button>
        </div>
    </form>

    <!-- Car Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($cars as $car)
        <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden flex flex-col h-full border border-gray-100">
            <div class="relative h-56 bg-gray-200 overflow-hidden">
                @if($car->image)
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400 bg-gray-100">
                        <i class="fas fa-car text-4xl text-gray-300"></i>
                    </div>
                @endif
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold text-blue-600 shadow-sm">
                    {{ $car->year }}
                </div>
            </div>
            
            <div class="p-6 flex flex-col flex-1">
                <div class="mb-4">
                    <p class="text-sm text-blue-600 uppercase tracking-wide font-bold mb-1">{{ $car->brand->name ?? 'Brand' }}</p>
                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition">{{ $car->name }}</h3>
                </div>
                
                <p class="text-gray-500 mb-6 line-clamp-2 text-sm flex-1">{{ $car->description }}</p>
                
                <div class="border-t border-gray-100 pt-4 flex items-center justify-between mt-auto">
                    <div>
                        <span class="block text-xs text-gray-400">Price per day</span>
                        <span class="text-lg font-bold text-gray-900">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('cars.show', $car->slug) }}" class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-600 hover:text-white transition font-medium text-sm group-hover:shadow-md">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                <i class="fas fa-search text-2xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900">No cars found</h3>
            <p class="mt-2 text-gray-500 max-w-sm mx-auto">We couldn't find any cars matching your search criteria. Try removing filters or searching for something else.</p>
            <a href="{{ route('cars.index') }}" class="mt-6 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                Clear Search
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $cars->withQueryString()->links() }}
    </div>
</div>
@endsection
