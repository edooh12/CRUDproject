<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitZone Gym - @yield('title', 'Booking System')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gym-orange: #ff6b35;
            --gym-dark: #1a1a1a;
            --gym-black: #000000;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        
        /* Top Contact Bar */
        .top-bar {
            background: var(--gym-dark);
            color: white;
            padding: 0.5rem 0;
            font-size: 0.875rem;
        }
        
        .top-bar a {
            color: white;
            text-decoration: none;
            margin-right: 2rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .top-bar a:hover {
            color: var(--gym-orange);
        }
        
        .top-bar i {
            color: var(--gym-orange);
        }
        
        .social-icons a {
            margin-right: 1rem;
            font-size: 1rem;
        }
        
        /* Navigation Bar */
        .navbar-custom {
            background: rgba(26, 26, 26, 0.95);
            padding: 1rem 0;
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-family: 'Oswald', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: white !important;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .navbar-brand .logo-icon {
            background: var(--gym-orange);
            color: white;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0 0.5rem;
            transition: color 0.3s;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--gym-orange) !important;
        }
        
        .btn-join {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 0.5rem 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            margin-right: 1rem;
        }
        
        .btn-join:hover {
            background: white;
            color: var(--gym-dark);
        }
        
        /* Hero Section Styles */
        .page-hero {
            background: linear-gradient(135deg, var(--gym-orange) 0%, var(--gym-dark) 50%, var(--gym-black) 100%);
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .page-hero::before {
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
        
        .page-hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(45deg, rgba(255, 107, 53, 0.08) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(255, 107, 53, 0.08) 25%, transparent 25%);
            background-size: 100px 100px;
            opacity: 0.3;
        }
        
        .page-hero h1 {
            font-family: 'Oswald', sans-serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 3px;
            position: relative;
            z-index: 2;
        }
        
        /* Cards */
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            border: none;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 107, 53, 0.2);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--gym-orange), #e55a2b);
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Buttons */
        .btn-primary {
            background: var(--gym-orange);
            border-color: var(--gym-orange);
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background: #e55a2b;
            border-color: #e55a2b;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: #28a745;
            border-color: #28a745;
        }
        
        .btn-danger {
            background: #dc3545;
            border-color: #dc3545;
        }
        
        .btn-warning {
            background: #ffc107;
            border-color: #ffc107;
            color: #000;
        }
        
        .btn-info {
            background: #17a2b8;
            border-color: #17a2b8;
        }
        
        /* Content Section */
        .content-section {
            padding: 3rem 0;
            min-height: calc(100vh - 300px);
        }
        
        /* Badges */
        .badge {
            padding: 0.5rem 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Forms */
        .form-control:focus {
            border-color: var(--gym-orange);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
        }
        
        /* Alerts */
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        @media (max-width: 768px) {
            .page-hero h1 {
                font-size: 2rem;
            }
            
            .top-bar {
                font-size: 0.75rem;
            }
            
            .top-bar a {
                margin-right: 1rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Top Contact Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="d-flex flex-wrap">
                    <a href="mailto:fitzone@email.com">
                        <i class="bi bi-envelope"></i>
                        <span>fitzone@email.com</span>
                    </a>
                    <a href="tel:+98765432122">
                        <i class="bi bi-telephone"></i>
                        <span>+09123321123</span>
                    </a>
                    <a href="#">
                        <i class="bi bi-geo-alt"></i>
                        <span>Compostela</span>
                    </a>
                </div>
                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-google"></i></a>
                    <a href="#"><i class="bi bi-rss"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <span class="logo-icon">F</span>
                <span>FITZONE</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: 2px solid var(--gym-orange); color: var(--gym-orange);">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item">
                            <span class="navbar-text me-3 text-white">Hello, {{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('bookings.index') }}">Manage Bookings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                        </li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                        @if(!request()->routeIs('login') && !request()->routeIs('register') && !request()->routeIs('staff.login'))
                            <li class="nav-item">
                                <a href="{{ route('customer.book') }}" class="btn btn-join">Book Session</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Hero Section -->
    <section class="page-hero">
        <div class="container">
            <h1 class="text-center">@yield('page-title', 'FitZone Gym')</h1>
        </div>
    </section>

    <!-- Content Section -->
    <div class="content-section">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <footer style="background: var(--gym-dark); color: white; padding: 3rem 0; text-align: center;">
        <div class="container">
            
            <small class="d-block mt-3" style="color: #888;">© {{ date('Y') }} FitZone Gym. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
