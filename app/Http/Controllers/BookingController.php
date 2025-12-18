<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Needed for authorize

class BookingController extends Controller
{
    use AuthorizesRequests; // Optional, if you plan to use policies later

    /**
     * Apply auth middleware to all methods
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
{
    // Staff sees all customer bookings (those with customer_name)
    $bookings = Booking::whereNotNull('customer_name')->latest()->get();
    return view('bookings.index', compact('bookings'));
}

    public function create()
    {
        return view('bookings.create');
    }

    public function show(Booking $booking)
    {
        return view('bookings.show', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'start' => 'required|date|after_or_equal:now',
            'end'   => 'required|date|after:start',
        ]);

        Auth::user()->bookings()->create($request->all());

        return redirect()->route('bookings.index')
                         ->with('success', 'Booking created successfully!');
    }

   public function edit(Booking $booking)
{
    // No ownership check needed anymore
    return view('bookings.edit', compact('booking'));
}

    public function update(Request $request, Booking $booking)
    {
        // No ownership check needed - staff can manage all bookings
        $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'start' => 'required|date',
            'end'   => 'required|date|after:start',
        ]);

        $booking->update($request->all());

        return redirect()->route('bookings.index')
                         ->with('success', 'Booking updated successfully!');
    }

    public function destroy(Booking $booking)
    {
        // No ownership check needed - staff can manage all bookings
        $booking->delete();

        return redirect()->route('bookings.index')
                         ->with('success', 'Booking deleted successfully!');
    }

    public function accept(Booking $booking)
    {
        $booking->update(['status' => 'accepted']);

        return redirect()->route('bookings.index')
                         ->with('success', 'Booking accepted successfully!');
    }

    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);

        return redirect()->route('bookings.index')
                         ->with('success', 'Booking rejected.');
    }
}