@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold mb-6">Book {{ $car->name }}</h2>
    
    <div class="flex items-center mb-6 p-4 bg-gray-50 rounded-lg">
        <div class="flex-shrink-0 h-16 w-24 bg-gray-300 rounded overflow-hidden">
             @if($car->image) <img src="{{ asset('storage/' . $car->image) }}" class="h-full w-full object-cover"> @endif
        </div>
        <div class="ml-4">
            <h3 class="font-bold">{{ $car->name }}</h3>
            <p class="text-indigo-600 font-semibold">Rp {{ number_format($car->price_per_day) }} / day</p>
        </div>
    </div>

    <form action="{{ route('bookings.store', $car->slug) }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Start Date</label>
                <input type="date" name="start_date" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">End Date</label>
                <input type="date" name="end_date" required class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div class="mb-6">
             <label class="flex items-center space-x-3">
                <input type="checkbox" name="driver" class="h-5 w-5 text-indigo-600">
                <span class="text-gray-700">Request Driver (+ Rp 150.000/day)</span>
            </label>
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-lg">
            Confirm Booking
        </button>
    </form>
</div>
@endsection
