<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Show My Bookings
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['car', 'payment'])
            ->latest()
            ->paginate(5);
            
        return view('bookings.index', compact('bookings'));
    }

    // Show Booking Form
    public function create(Car $car)
    {
        return view('bookings.create', compact('car'));
    }

    // Process Booking
    public function store(\App\Http\Requests\StoreBookingRequest $request, Car $car)
    {
        // Validation handled by StoreBookingRequest

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $car) {
            // Calculate days
            $start = \Carbon\Carbon::parse($request->start_date);
            $end = \Carbon\Carbon::parse($request->end_date);
            $days = $start->diffInDays($end) + 1;
            $totalPrice = $days * $car->price_per_day;

            // Check availability (Atomic lock for robustness)
            $exists = Booking::where('car_id', $car->id)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                        ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
                })
                ->whereIn('status', ['approved', 'paid'])
                ->lockForUpdate() // Prevent race conditions
                ->exists();

            if ($exists) {
                // Manually throw validation exception since we are inside a transaction
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'start_date' => 'Car is not available for selected dates.'
                ]);
            }

            Booking::create([
                'user_id' => Auth::id(),
                'car_id' => $car->id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_price' => $totalPrice,
                'status' => 'pending',
                'driver_required' => $request->has('driver'),
            ]);

            return redirect()->route('dashboard')->with('success', 'Booking created! Please wait for approval.');
        });
    }
    
    // Upload Payment Proof
    public function pay(Request $request, Booking $booking)
    {
        if($booking->user_id !== Auth::id()) abort(403);
        
        $request->validate([
            'payment_proof' => 'required|image|max:2048',
        ]);
        
        $path = $request->file('payment_proof')->store('payments', 'public');
        
        $booking->update(['payment_proof' => $path, 'status' => 'paid']); // Or status to 'waiting_confirmation'
        
        // Create Payment Record (Optional, separate table)
        // Payment::create([...]);

        return back()->with('success', 'Payment proof uploaded!');
    }
}
