@extends('layouts.app')

@section('content')
<div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
    <div class="md:flex">
        <!-- Image Section -->
        <div class="md:w-3/5 bg-gray-100 relative h-96 md:h-auto">
            @if($car->image)
                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="w-full h-full object-cover">
            @else
                <div class="flex items-center justify-center h-full text-gray-400">
                    <i class="fas fa-car text-6xl text-gray-300"></i>
                </div>
            @endif
            <div class="absolute top-6 left-6">
                <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-white/90 backdrop-blur-md rounded-full text-gray-700 hover:text-blue-600 font-medium transition shadow-sm">
                    <i class="fas fa-arrow-left mr-2"></i> Back
                </a>
            </div>
        </div>
        
        <!-- Details Section -->
        <div class="p-8 md:w-2/5 flex flex-col justify-center">
            <div class="flex justify-between items-center mb-6">
                <span class="text-blue-600 font-bold tracking-wider uppercase text-sm bg-blue-50 px-3 py-1 rounded-full">{{ $car->brand->name ?? 'Brand' }}</span>
                @if($car->status === 'available')
                    <span class="flex items-center text-green-600 font-semibold bg-green-50 px-3 py-1 rounded-full text-sm">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span> Available
                    </span>
                @else
                    <span class="flex items-center text-red-600 font-semibold bg-red-50 px-3 py-1 rounded-full text-sm">
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span> {{ ucfirst($car->status) }}
                    </span>
                @endif
            </div>
            
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">{{ $car->name }}</h1>
            
            <div class="flex items-end gap-2 mb-8">
                <p class="text-4xl font-bold text-blue-600">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</p>
                <p class="text-lg text-gray-400 mb-1">/ day</p>
            </div>
            
            <div class="prose text-gray-500 mb-8 leading-relaxed">
                <p>{{ $car->description }}</p>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-10">
                <div class="bg-gray-50 rounded-2xl p-4 transition hover:bg-gray-100">
                    <span class="block text-gray-400 text-xs uppercase font-bold tracking-wider mb-1">Year</span>
                    <span class="block font-bold text-xl text-gray-900">{{ $car->year }}</span>
                </div>
                <div class="bg-gray-50 rounded-2xl p-4 transition hover:bg-gray-100">
                    <span class="block text-gray-400 text-xs uppercase font-bold tracking-wider mb-1">Plate Number</span>
                    <span class="block font-bold text-xl text-gray-900">{{ $car->license_plate }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-auto">
                @auth
                    @if($car->status === 'available')
                        <a href="{{ route('bookings.create', $car->slug) }}" class="block w-full text-center bg-blue-600 text-white rounded-xl px-6 py-4 font-bold text-lg hover:bg-blue-700 transition shadow-lg hover:shadow-blue-200 transform hover:-translate-y-1 active:scale-95">
                            Book This Car Now
                        </a>
                        <p class="text-center text-xs text-gray-400 mt-3">No credit card required for booking</p>
                    @else
                        <button disabled class="block w-full text-center bg-gray-100 text-gray-400 rounded-xl px-6 py-4 font-bold text-lg cursor-not-allowed border border-gray-200">
                            Currently Unavailable
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="group block w-full text-center bg-gray-900 text-white rounded-xl px-6 py-4 font-bold text-lg hover:bg-gray-800 transition shadow-lg flex items-center justify-center gap-3">
                        <span>Login to Book</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <p class="text-center text-sm text-gray-500 mt-4">
                        Don't have an account? <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Sign up</a>
                    </p>
                @endauth
            </div>
        </div>
    </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-12 bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        <div class="p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-star text-yellow-400 mr-3"></i>
                Customer Reviews
                <span class="ml-3 text-sm font-normal text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    {{ $car->reviews->count() }} Reviews
                </span>
            </h2>

            <!-- Review Form (Only for eligible users) -->
            @if($canReview)
            <div class="mb-10 bg-blue-50/50 rounded-2xl p-6 border border-blue-100">
                <h3 class="font-bold text-gray-900 mb-4">Leave a Review</h3>
                <form action="{{ route('cars.reviews.store', $car->slug) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Rating</label>
                        <div class="flex gap-4">
                            @for($i=1; $i<=5; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $i }}" class="hidden peer" required>
                                <i class="fas fa-star text-2xl text-gray-300 peer-checked:text-yellow-400 transition-colors hover:text-yellow-300"></i>
                                <span class="block text-xs text-center text-gray-500 mt-1">{{ $i }}</span>
                            </label>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Comment</label>
                        <textarea name="comment" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all outline-none" placeholder="Share your experience with this car..." required></textarea>
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-xl transition-all shadow-lg shadow-blue-900/20">
                        Submit Review
                    </button>
                </form>
            </div>
            @endif

            <!-- Reviews List -->
            <div class="space-y-6">
                @forelse($car->reviews as $review)
                <div class="border-b border-gray-100 pb-6 last:border-0 last:pb-0">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center">
                            <div class="h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center mr-3 font-bold text-gray-500">
                                {{ substr($review->user->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $review->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $review->created_at->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="flex text-yellow-400 text-sm">
                            @for($i=1; $i<=5; $i++)
                                <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-sm pl-13 ml-12">
                        {{ $review->comment }}
                    </p>
                </div>
                @empty
                <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white text-gray-300 mb-4 shadow-sm">
                        <i class="far fa-comment-dots text-3xl"></i>
                    </div>
                    <p class="text-gray-500 font-medium">No reviews yet.</p>
                    <p class="text-sm text-gray-400">Be the first to rent and review this car!</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
