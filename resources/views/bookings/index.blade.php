@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">My Trips</h1>
        <p class="text-gray-500 mt-2">Manage your upcoming and past rentals.</p>
    </div>

    @forelse($bookings as $booking)
    <div class="group bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 mb-6 overflow-hidden relative">
        <div class="md:flex">
            <!-- Car Image Section -->
            <div class="md:w-1/3 relative h-48 md:h-auto bg-gray-100">
                @if($booking->car->image)
                    <img src="{{ asset('storage/' . $booking->car->image) }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">
                        <i class="fas fa-car text-4xl"></i>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent md:hidden"></div>
                <div class="absolute bottom-4 left-4 text-white md:hidden font-bold text-lg text-shadow">
                    {{ $booking->car->name }}
                </div>
            </div>

            <!-- Ticket Details Section -->
            <div class="p-6 md:p-8 md:w-2/3 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="hidden md:block text-2xl font-bold text-gray-900">{{ $booking->car->name }}</h3>
                            <div class="flex items-center text-gray-500 text-sm mt-1 gap-4">
                                <span class="flex items-center gap-1.5 bg-gray-50 px-2 py-1 rounded-md">
                                    <i class="far fa-calendar-alt text-blue-500"></i>
                                    {{ \Carbon\Carbon::parse($booking->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                </span>
                                <span class="text-gray-300">|</span>
                                <span class="font-medium text-gray-900">#{{ $booking->id }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                             <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide
                                {{ $booking->status === 'approved' ? 'bg-blue-50 text-blue-600 border border-blue-100' : 
                                   ($booking->status === 'paid' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 
                                   ($booking->status === 'completed' ? 'bg-purple-50 text-purple-600 border border-purple-100' : 
                                   ($booking->status === 'cancelled' ? 'bg-red-50 text-red-600 border border-red-100' : 
                                   'bg-amber-50 text-amber-600 border border-amber-100'))) }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-2 
                                    {{ $booking->status === 'approved' ? 'bg-blue-600' : 
                                    ($booking->status === 'paid' ? 'bg-emerald-600' : 
                                    ($booking->status === 'completed' ? 'bg-purple-600' : 
                                    ($booking->status === 'cancelled' ? 'bg-red-600' : 
                                    'bg-amber-600'))) }}"></span>
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 p-3 rounded-xl">
                            <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Total Price</p>
                            <p class="text-lg font-bold text-gray-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-xl">
                            <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Duration</p>
                            <p class="text-lg font-bold text-gray-900">
                                {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) + 1 }} Days
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-gray-100 pt-6">
                    <div class="flex items-center gap-2">
                        @if($booking->payment_proof)
                             <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="fas fa-receipt mr-1"></i> Receipt
                             </a>
                        @endif
                    </div>

                    <div class="flex gap-3">
                        @if($booking->status === 'completed')
                             <a href="{{ route('cars.show', $booking->car->slug) }}#reviews" class="inline-flex items-center px-4 py-2 bg-white border-2 border-slate-900 text-slate-900 text-sm font-bold rounded-xl hover:bg-slate-900 hover:text-white transition-all">
                                <i class="fas fa-star mr-2"></i> Review
                             </a>
                        @endif

                        @if($booking->status === 'approved')
                             <button onclick="document.getElementById('pay-modal-{{ $booking->id }}').classList.remove('hidden')" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-500/30 transform hover:-translate-y-0.5 transition-all">
                                <i class="fas fa-wallet mr-2"></i> Pay Now
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Modern Payment Modal -->
        <div id="pay-modal-{{ $booking->id }}" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('pay-modal-{{ $booking->id }}').classList.add('hidden')"></div>

            <div class="flex items-end sm:items-center justify-center min-h-full p-4 text-center sm:p-0">
                <div class="relative bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full">
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-between items-center border-b border-gray-100">
                        <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Complete Payment</h3>
                        <button onclick="document.getElementById('pay-modal-{{ $booking->id }}').classList.add('hidden')" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <div class="bg-blue-50 rounded-xl p-4 mb-6 border border-blue-100">
                                    <p class="text-sm text-blue-800 mb-1 font-semibold">Transfer Amount:</p>
                                    <p class="text-2xl font-bold text-blue-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                    <div class="mt-3 pt-3 border-t border-blue-200">
                                        <p class="text-xs text-blue-700">Bank BCA: <span class="font-mono font-bold bg-white px-1 rounded">123-456-7890</span></p>
                                        <p class="text-xs text-blue-700 mt-1">A.N. PT Rental Mobil</p>
                                    </div>
                                </div>
                                
                                <form action="{{ route('bookings.pay', $booking->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Upload Transfer Proof</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:bg-gray-50 transition bg-white">
                                        <div class="space-y-1 text-center">
                                            <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-3"></i>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="payment_proof_{{ $booking->id }}" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                    <span>Upload a file</span>
                                                    <input id="payment_proof_{{ $booking->id }}" name="payment_proof" type="file" class="sr-only" required>
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                        </div>
                                    </div>
                                    <div class="mt-8 sm:flex sm:flex-row-reverse gap-3">
                                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-3 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                                            Confirm Payment
                                        </button>
                                        <button type="button" onclick="document.getElementById('pay-modal-{{ $booking->id }}').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-3 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
        <div class="text-center py-20">
            <div class="bg-white rounded-full h-24 w-24 flex items-center justify-center mx-auto shadow-sm mb-6">
                <i class="fas fa-road text-4xl text-gray-300"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No trips planned yet</h3>
            <p class="text-gray-500 mb-8 max-w-sm mx-auto">It looks like you haven't booked any cars yet. Your next adventure is just a click away.</p>
            <a href="{{ route('cars.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-xl shadow-lg text-white bg-blue-600 hover:bg-blue-700 transition">
                Explore Cars <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    @endforelse

    <div class="mt-8">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
