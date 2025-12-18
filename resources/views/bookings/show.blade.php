@extends('layouts.app')

@section('page-title', 'Booking Details')

@push('styles')
<style>
    .booking-detail-wrapper {
        animation: slideInRight 0.6s ease-out;
        animation-fill-mode: both;
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .booking-detail-card {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        overflow: hidden;
        position: relative;
        background: white;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .booking-detail-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--gym-orange), #e55a2b);
        transform: scaleX(1);
    }
    
    .booking-detail-card .card-body {
        padding: 2.5rem;
    }
    
    .booking-detail-card .card-title {
        color: var(--gym-dark);
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .detail-section {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #eee;
    }
    
    .detail-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .detail-section h6 {
        color: var(--gym-orange);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        padding: 0.5rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .detail-item:hover {
        background: rgba(255, 107, 53, 0.05);
        transform: translateX(5px);
    }
    
    .detail-item strong {
        min-width: 150px;
        color: var(--gym-dark);
    }
    
    .detail-item i {
        color: var(--gym-orange);
        width: 20px;
    }
    
    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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
    
    .card-footer {
        background: rgba(255, 107, 53, 0.05) !important;
        padding: 1.5rem;
    }
    
    .booking-detail-card .btn {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }
    
    .booking-detail-card .btn::before {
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
    
    .booking-detail-card .btn:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .booking-detail-card .btn-success:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    }
    
    .booking-detail-card .btn-danger:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
    }
    
    .booking-detail-card .btn-warning:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(255, 193, 7, 0.4);
    }
    
    .booking-detail-card .btn-info:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(23, 162, 184, 0.4);
    }
    
    .booking-detail-card .btn-secondary:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(108, 117, 125, 0.4);
    }
    
    .notes-box {
        background: rgba(255, 107, 53, 0.05);
        border-left: 4px solid var(--gym-orange);
        padding: 1rem;
        border-radius: 8px;
        margin-top: 0.5rem;
    }
</style>
@endpush

@section('content')

<div class="booking-detail-wrapper">
    <div class="card booking-detail-card">
        <div class="card-body">
            <h5 class="card-title">
                <i class="bi bi-calendar-event"></i>{{ $booking->title }}
            </h5>
            
            <div class="detail-section">
                <h6><i class="bi bi-person-circle me-2"></i>Customer Information</h6>
                @if($booking->customer_name)
                    <div class="detail-item">
                        <i class="bi bi-person"></i>
                        <strong>Name:</strong>
                        <span>{{ $booking->customer_name }}</span>
                    </div>
                    <div class="detail-item">
                        <i class="bi bi-envelope"></i>
                        <strong>Email:</strong>
                        <span>{{ $booking->customer_email }}</span>
                    </div>
                    @if($booking->customer_phone)
                        <div class="detail-item">
                            <i class="bi bi-telephone"></i>
                            <strong>Phone:</strong>
                            <span>{{ $booking->customer_phone }}</span>
                        </div>
                    @endif
                @endif
            </div>
            
            <div class="detail-section">
                <h6><i class="bi bi-clock-history me-2"></i>Schedule</h6>
                <div class="detail-item">
                    <i class="bi bi-clock"></i>
                    <strong>Start Time:</strong>
                    <span>{{ $booking->start->format('d M Y, H:i') }}</span>
                </div>
                <div class="detail-item">
                    <i class="bi bi-clock-fill"></i>
                    <strong>End Time:</strong>
                    <span>{{ $booking->end->format('d M Y, H:i') }}</span>
                </div>
                <div class="detail-item">
                    <i class="bi bi-hourglass-split"></i>
                    <strong>Duration:</strong>
                    <span>{{ $booking->start->diffForHumans($booking->end, true) }}</span>
                </div>
            </div>
            
            <div class="detail-section">
                <h6><i class="bi bi-info-circle me-2"></i>Status</h6>
                <div class="detail-item">
                    <i class="bi bi-flag"></i>
                    <strong>Current Status:</strong>
                    <span class="status-badge badge 
                        @if($booking->status === 'accepted') bg-success
                        @elseif($booking->status === 'rejected') bg-danger
                        @else bg-warning
                        @endif">
                        {{ ucfirst($booking->status ?? 'pending') }}
                    </span>
                </div>
            </div>
            
            @if($booking->notes)
                <div class="detail-section">
                    <h6><i class="bi bi-sticky me-2"></i>Notes</h6>
                    <div class="notes-box">
                        <p class="mb-0">{{ $booking->notes }}</p>
                    </div>
                </div>
            @endif
        </div>
        
        <div class="card-footer bg-transparent text-center">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                @if($booking->status === 'pending')
                    <form action="{{ route('bookings.accept', $booking) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>Accept
                        </button>
                    </form>
                    <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Reject this booking?')">
                            <i class="bi bi-x-circle me-1"></i>Reject
                        </button>
                    </form>
                @endif
                <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to List
                </a>
                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this booking?')">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
