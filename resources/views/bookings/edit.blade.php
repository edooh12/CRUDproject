@extends('layouts.app')

@section('page-title', 'Edit Booking')

@push('styles')
<style>
    .booking-edit-wrapper {
        animation: slideInLeft 0.6s ease-out;
        animation-fill-mode: both;
    }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .booking-edit-card {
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
    
    .booking-edit-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--gym-orange), #e55a2b);
        transform: scaleX(1);
    }
    
    .booking-edit-card .card-header {
        background: linear-gradient(135deg, var(--gym-orange), #e55a2b);
        color: white;
        padding: 1.5rem 2rem;
        border: none;
    }
    
    .booking-edit-card .card-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .booking-edit-card .card-body {
        padding: 2.5rem;
    }
    
    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #eee;
    }
    
    .form-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .form-section h6 {
        color: var(--gym-orange);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .form-label {
        font-weight: 600;
        color: var(--gym-dark);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: var(--gym-orange);
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
        transform: translateY(-2px);
    }
    
    .form-control:hover {
        border-color: var(--gym-orange);
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }
    
    .card-footer {
        background: rgba(255, 107, 53, 0.05) !important;
        padding: 1.5rem;
    }
    
    .booking-edit-card .btn {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
    }
    
    .booking-edit-card .btn::before {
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
    
    .booking-edit-card .btn:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .booking-edit-card .btn-primary {
        background: var(--gym-orange);
        border-color: var(--gym-orange);
    }
    
    .booking-edit-card .btn-primary:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(255, 107, 53, 0.4);
        background: #e55a2b;
        border-color: #e55a2b;
    }
    
    .booking-edit-card .btn-secondary:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(108, 117, 125, 0.4);
    }
    
    .input-group-icon {
        position: relative;
    }
    
    .input-group-icon i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gym-orange);
        z-index: 10;
    }
    
    .input-group-icon .form-control {
        padding-left: 2.5rem;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        animation: shake 0.5s ease;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }
</style>
@endpush

@section('content')

<div class="booking-edit-wrapper">
    <div class="card booking-edit-card">
        <div class="card-header">
            <h5>
                <i class="bi bi-pencil-square"></i>Edit Booking
            </h5>
        </div>
        
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('bookings.update', $booking) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="form-section">
                    <h6><i class="bi bi-calendar-event"></i>Session Information</h6>
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-tag"></i>Session Type / Title *
                        </label>
                        <div class="input-group-icon">
                            <i class="bi bi-calendar-event"></i>
                            <input type="text" name="title" class="form-control form-control-lg" 
                                   value="{{ old('title', $booking->title) }}" 
                                   placeholder="e.g., Personal Training, Cardio Session" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-sticky"></i>Notes (optional)
                        </label>
                        <textarea name="notes" class="form-control" rows="4" 
                                  placeholder="Any fitness goals, injuries, or special requests...">{{ old('notes', $booking->notes) }}</textarea>
                    </div>
                </div>
                
                <div class="form-section">
                    <h6><i class="bi bi-clock-history"></i>Schedule</h6>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">
                                <i class="bi bi-clock"></i>Start Date & Time *
                            </label>
                            <div class="input-group-icon">
                                <i class="bi bi-calendar3"></i>
                                <input type="datetime-local" name="start" class="form-control form-control-lg"
                                       value="{{ old('start', $booking->start->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <label class="form-label">
                                <i class="bi bi-clock-fill"></i>End Date & Time *
                            </label>
                            <div class="input-group-icon">
                                <i class="bi bi-calendar3"></i>
                                <input type="datetime-local" name="end" class="form-control form-control-lg"
                                       value="{{ old('end', $booking->end->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-transparent text-center">
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Update Booking
                        </button>
                        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i>Cancel
                        </a>
                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-info">
                            <i class="bi bi-eye me-1"></i>View Details
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
