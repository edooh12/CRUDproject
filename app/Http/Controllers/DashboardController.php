<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));
        $search = $request->input('search', '');

        // Show all customer bookings (those with customer_name)
        $query = Booking::whereNotNull('customer_name');

        // Apply date filter if provided
        if ($date) {
            $query->whereDate('start', $date);
        }

        // Apply search filter if provided
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_email', 'like', '%' . $search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $search . '%')
                  ->orWhere('title', 'like', '%' . $search . '%');
            });
        }

        $bookings = $query->orderBy('start')->get();

        return view('dashboard.index', compact('bookings', 'date', 'search'));
    }
}