<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Gym Session - FitZone</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gym-orange: #ff6b35;
            --gym-dark: #1a1a1a;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--gym-orange) 0%, var(--gym-dark) 50%, #000000 100%);
            min-height: 100vh;
            position: relative;
            padding: 2rem 0;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255, 107, 53, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255, 107, 53, 0.15) 0%, transparent 50%);
            opacity: 0.6;
        }
        
        .booking-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }
        .card-header {
            background: linear-gradient(135deg, var(--gym-orange), #e55a2b);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .card-header h2 {
            font-weight: 700;
            margin: 0;
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .form-section {
            border-bottom: 1px solid #eee;
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
        }
        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .form-section h4 {
            color: var(--gym-orange);
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        .btn-book {
            background: linear-gradient(135deg, var(--gym-orange), #e55a2b);
            border: none;
            padding: 0.8rem 2.5rem;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: white;
        }
        .btn-book:hover {
            background: linear-gradient(135deg, #e55a2b, var(--gym-orange));
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 107, 53, 0.4);
            color: white;
        }
        footer {
            position: relative;
            z-index: 2;
        }
        footer a {
            color: white;
            text-decoration: underline;
            font-weight: 600;
        }
        footer a:hover {
            color: var(--gym-orange);
        }
        
        .form-control:focus {
            border-color: var(--gym-orange);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
        }
        
        .container {
            position: relative;
            z-index: 2;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }
        
        .alert-danger ul {
            margin-bottom: 0;
            padding-left: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="booking-card">
                    <div class="card-header">
                        <h2><i class="bi bi-dumbbell me-3"></i>Book Your Gym Session</h2>
                        <p class="mb-0 mt-2 opacity-90">Fill in your details and choose your preferred time slot</p>
                    </div>

                    <div class="card-body p-5">
                        @if(session('success'))
                            <div class="alert alert-success text-center">
                                <strong>{{ session('success') }}</strong>
                                <br><a href="{{ url('/') }}" class="btn btn-outline-primary mt-3">← Back to Home</a>
                            </div>
                        @else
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
                            
                            <form action="{{ route('customer.book.store') }}" method="POST">
                                @csrf

                                <!-- Personal Information Section -->
                                <div class="form-section">
                                    <h4><i class="bi bi-person-circle me-2"></i>Personal Information</h4>
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-semibold">Full Name *</label>
                                            <input type="text" name="customer_name" class="form-control form-control-lg @error('customer_name') is-invalid @enderror"
                                                   value="{{ old('customer_name') }}" required>
                                            @error('customer_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-semibold">Email Address *</label>
                                            <input type="email" name="customer_email" class="form-control form-control-lg @error('customer_email') is-invalid @enderror"
                                                   value="{{ old('customer_email') }}" required>
                                            @error('customer_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-12 mb-4">
                                            <label class="form-label fw-semibold">Phone Number (optional)</label>
                                            <input type="text" name="customer_phone" class="form-control form-control-lg"
                                                   value="{{ old('customer_phone') }}" placeholder="+1 (555) 123-4567">
                                        </div>
                                    </div>
                                </div>

                                <!-- Appointment Details Section -->
                                <div class="form-section">
                                    <h4><i class="bi bi-calendar-event me-2"></i>Appointment Details</h4>
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Session Type / Purpose *</label>
                                        <input type="text" name="title" class="form-control form-control-lg @error('title') is-invalid @enderror"
                                               value="{{ old('title') }}" placeholder="e.g., Personal Training, Cardio Session, Weight Training, Group Class" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Additional Notes</label>
                                        <textarea name="notes" class="form-control" rows="4" placeholder="Any fitness goals, injuries, or special requests...">{{ old('notes') }}</textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-semibold">Start Date & Time *</label>
                                            <input type="datetime-local" name="start" class="form-control form-control-lg @error('start') is-invalid @enderror"
                                                   value="{{ old('start') }}" required>
                                            @error('start')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-semibold">End Date & Time *</label>
                                            <input type="datetime-local" name="end" class="form-control form-control-lg @error('end') is-invalid @enderror"
                                                   value="{{ old('end') }}" required>
                                            @error('end')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-book">
                                        <i class="bi bi-dumbbell me-2"></i>Confirm Gym Session
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

                <footer class="text-center text-white mt-4">
                    <p><a href="{{ url('/') }}" class="text-white"><i class="bi bi-arrow-left me-2"></i>Back to Home</a></p>
                    <small>© {{ date('Y') }} FitZone Gym. All rights reserved.</small>
                </footer>
            </div>
        </div>
    </div>
</body>
</html>