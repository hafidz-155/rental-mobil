<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::where('status', 'available');

        // Global Search Bar Feature
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('brand', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $cars = $query->with('brand')->paginate(9); // Pagination required by UAS
        
        return view('cars.index', compact('cars'));
    }

    public function show(Car $car)
    {
        // Load reviews with user info
        $car->load(['reviews.user']);
        
        $canReview = false;

        if (\Illuminate\Support\Facades\Auth::check()) {
            $userId = \Illuminate\Support\Facades\Auth::id();
            
            // Check if user has a completed booking for this car
            $hasCompletedBooking = \App\Models\Booking::where('user_id', $userId)
                ->where('car_id', $car->id)
                ->where('status', 'completed') // Only completed bookings allowed to review
                ->exists();
                
            // Check if user has already reviewed this car (limit 1 review per car per user to keep it simple)
            $alreadyReviewed = \App\Models\Review::where('user_id', $userId)
                ->where('car_id', $car->id)
                ->exists();
                
            if ($hasCompletedBooking && !$alreadyReviewed) {
                $canReview = true;
            }
        }

        return view('cars.show', compact('car', 'canReview'));
    }

    public function storeReview(Request $request, Car $car)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        $userId = \Illuminate\Support\Facades\Auth::id();

        // Security Check: Re-verify eligibility
        $booking = \App\Models\Booking::where('user_id', $userId)
            ->where('car_id', $car->id)
            ->where('status', 'completed')
            ->latest()
            ->first();

        if (!$booking) {
            return back()->with('error', 'You must complete a booking for this car before reviewing.');
        }

        $alreadyReviewed = \App\Models\Review::where('user_id', $userId)
            ->where('car_id', $car->id)
            ->exists();

        if ($alreadyReviewed) {
             return back()->with('error', 'You have already reviewed this car.');
        }

        \App\Models\Review::create([
            'user_id' => $userId,
            'car_id' => $car->id,
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Thank you! Your review has been posted.');
    }
}
