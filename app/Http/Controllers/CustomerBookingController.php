<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class CustomerBookingController extends Controller
{
    public function create()
    {
        return view('customer.book');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'nullable|string',
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'start' => 'required|date|after_or_equal:now',
            'end' => 'required|date|after:start',
        ]);

        Booking::create(array_merge($request->all(), ['status' => 'pending']));

        return redirect('/')->with('success', 'Your gym session has been booked successfully! Our team will review and confirm your booking soon.');
    }
}