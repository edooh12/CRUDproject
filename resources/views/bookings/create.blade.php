@extends('layouts.app')

@section('content')
<h1>Create New Booking</h1>

<form action="{{ route('bookings.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Notes (optional)</label>
        <textarea name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Start Date & Time</label>
        <input type="datetime-local" name="start" class="form-control" value="{{ old('start') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">End Date & Time</label>
        <input type="datetime-local" name="end" class="form-control" value="{{ old('end') }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Create Booking</button>
    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection