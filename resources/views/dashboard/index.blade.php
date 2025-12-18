@extends('layouts.app')

@section('page-title', 'Personnel Dashboard')

@push('styles')
<style>
    .booking-card-wrapper {
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .booking-card-wrapper:nth-child(1) { animation-delay: 0.1s; }
    .booking-card-wrapper:nth-child(2) { animation-delay: 0.2s; }
    .booking-card-wrapper:nth-child(3) { animation-delay: 0.3s; }
    .booking-card-wrapper:nth-child(4) { animation-delay: 0.4s; }
    .booking-card-wrapper:nth-child(5) { animation-delay: 0.5s; }
    .booking-card-wrapper:nth-child(6) { animation-delay: 0.6s; }
    .booking-card-wrapper:nth-child(n+7) { animation-delay: 0.7s; }
    
    .booking-card {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        overflow: hidden;
        position: relative;
        background: white;
    }
    
    .booking-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--gym-orange), #e55a2b);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }
    
    .booking-card:hover::before {
        transform: scaleX(1);
    }
    
    .booking-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 40px rgba(255, 107, 53, 0.3);
    }
    
    .booking-card .card-body {
        transition: all 0.3s ease;
    }
    
    .booking-card:hover .card-body {
        background: linear-gradient(to bottom, rgba(255, 107, 53, 0.02), transparent);
    }
    
    .booking-card .card-title {
        transition: all 0.3s ease;
        color: var(--gym-dark);
    }
    
    .booking-card:hover .card-title {
        color: var(--gym-orange);
        transform: scale(1.05);
    }
    
    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.8;
        }
    }
    
    .booking-card:hover .status-badge {
        transform: scale(1.1);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .booking-card .btn {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
    
    .booking-card .btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .booking-card .btn:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .booking-card .btn-success:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    }
    
    .booking-card .btn-danger:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
    }
    
    .booking-card .btn-info:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(23, 162, 184, 0.4);
    }
    
    .card-text {
        transition: all 0.3s ease;
    }
    
    .booking-card:hover .card-text {
        color: #333;
    }
    
    .card-footer {
        transition: all 0.3s ease;
    }
    
    .booking-card:hover .card-footer {
        background: rgba(255, 107, 53, 0.05) !important;
    }
    
    .empty-state {
        animation: fadeIn 0.8s ease-out;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    .info-icon {
        display: inline-block;
        transition: all 0.3s ease;
    }
    
    .booking-card:hover .info-icon {
        transform: rotate(360deg);
    }
</style>
@endpush

@section('content')

<form method="GET" class="mb-4">
    <div class="row justify-content-center g-3">
        <div class="col-md-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ $date }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Search Customer</label>
            <input type="text" name="search" class="form-control" 
                   value="{{ $search }}" 
                   placeholder="Search by name, email, phone, or session type...">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
        @if($search || $date != now()->format('Y-m-d'))
            <div class="col-md-2 d-flex align-items-end">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary w-100">Clear</a>
            </div>
        @endif
    </div>
</form>

@if($bookings->isEmpty())
    <div class="alert alert-info text-center empty-state">
        @if($search)
            No customer bookings found matching "{{ $search }}" 
            @if($date != now()->format('Y-m-d'))
                for {{ \Carbon\Carbon::parse($date)->format('d M Y') }}.
            @else
                .
            @endif
        @else
            No customer bookings for {{ \Carbon\Carbon::parse($date)->format('d M Y') }}.
        @endif
    </div>
@else
    @if($search)
        <div class="alert alert-success mb-3">
            Found {{ $bookings->count() }} booking(s) matching "{{ $search }}"
            @if($date != now()->format('Y-m-d'))
                for {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
            @endif
        </div>
    @endif
    <div class="row justify-content-center">
        @foreach($bookings as $booking)
            <div class="col-md-6 col-lg-4 mb-4 booking-card-wrapper">
                <div class="card h-100 booking-card">
                    <div class="card-body text-center">
                        <h5 class="card-title">
                            <i class="bi bi-calendar-event me-2 info-icon"></i>{{ $booking->title }}
                        </h5>
                        <p class="card-text">
                            <strong><i class="bi bi-person me-1"></i>Customer:</strong> {{ $booking->customer_name }}<br>
                            <strong><i class="bi bi-envelope me-1"></i>Email:</strong> {{ $booking->customer_email }}<br>
                            @if($booking->customer_phone)
                                <strong><i class="bi bi-telephone me-1"></i>Phone:</strong> {{ $booking->customer_phone }}<br>
                            @endif
                            <strong><i class="bi bi-clock me-1"></i>Start:</strong> {{ $booking->start->format('d M Y, H:i') }}<br>
                            <strong><i class="bi bi-clock-fill me-1"></i>End:</strong> {{ $booking->end->format('d M Y, H:i') }}<br>
                            <strong>Status:</strong> 
                            <span class="status-badge badge 
                                @if($booking->status === 'accepted') bg-success
                                @elseif($booking->status === 'rejected') bg-danger
                                @else bg-warning
                                @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </p>
                        @if($booking->notes)
                            <p class="card-text"><small><strong><i class="bi bi-sticky me-1"></i>Notes:</strong> {{ $booking->notes }}</small></p>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent text-center">
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @if($booking->status === 'pending')
                                <form action="{{ route('bookings.accept', $booking) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-check-circle me-1"></i>Accept
                                    </button>
                                </form>
                                <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Reject this booking?')">
                                        <i class="bi bi-x-circle me-1"></i>Reject
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-info btn-sm">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

<a href="{{ route('bookings.index') }}" class="btn btn-secondary d-block mx-auto mt-4" style="width: fit-content;">Manage All Bookings</a>
@endsection