<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitZone Gym - Book Your Session</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --gym-red: #e63946;
            --gym-dark: #1d1d1d;
            --gym-orange: #f77f00;
            --gym-gold: #fcbf49;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #ff6b35 0%, #1a1a1a 50%, #000000 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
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
        
        /* Geometric shapes background */
        .hero-section::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                linear-gradient(45deg, rgba(255, 107, 53, 0.08) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(255, 107, 53, 0.08) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(255, 107, 53, 0.08) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(255, 107, 53, 0.08) 75%);
            background-size: 100px 100px;
            background-position: 0 0, 0 50px, 50px -50px, -50px 0px;
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            padding: 4rem 1rem;
            display: flex;
            align-items: center;
            min-height: 100vh;
        }
        
        .hero-text-container {
            position: relative;
            z-index: 3;
        }
        
        .hero-title {
            font-family: 'Oswald', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            line-height: 1.1;
            color: white;
        }
        
        .hero-title .word-obtain {
            font-size: 4rem;
            display: block;
            margin-bottom: -1rem;
        }
        
        .hero-title .word-fitness {
            font-size: 8rem;
            display: block;
            margin-bottom: -2rem;
            background: linear-gradient(180deg, #fff 0%, #ff6b35 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-title .word-goal {
            font-size: 4rem;
            display: block;
            text-align: right;
            margin-top: -1rem;
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #e0e0e0;
        }
        
        /* Decorative dots */
        .decorative-dots {
            position: absolute;
            left: 2%;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 1rem;
            z-index: 2;
        }
        
        .decorative-dots.right {
            left: auto;
            right: 2%;
        }
        
        .dot {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }
        
        /* Decorative X marks */
        .decorative-x {
            position: absolute;
            left: 5%;
            top: 30%;
            color: #ff6b35;
            font-size: 2rem;
            font-weight: 700;
            z-index: 2;
            opacity: 0.6;
        }
        
        .decorative-x.second {
            left: 8%;
            top: 40%;
        }
        
        /* Hero Image Container */
        .hero-image-container {
            position: absolute;
            right: 5%;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1;
            width: 500px;
            height: 600px;
        }
        
        .hero-image-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.2), rgba(26, 26, 26, 0.8));
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-image-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }
        
        /* Particle effects */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .particle {
            position: absolute;
            background: #ff6b35;
            border-radius: 50%;
            opacity: 0.4;
            animation: float 6s infinite;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0);
            }
            50% {
                transform: translateY(-100px) translateX(50px);
            }
        }
        
        .cta-button {
            background: linear-gradient(135deg, var(--gym-red), var(--gym-orange));
            border: none;
            padding: 1.2rem 3.5rem;
            font-size: 1.3rem;
            font-weight: 700;
            border-radius: 50px;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(230, 57, 70, 0.4);
            animation: fadeInUp 1s ease-out 0.4s both;
        }
        
        .cta-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(230, 57, 70, 0.6);
            color: white;
        }
        
        .features-section {
            padding: 5rem 0;
            background: #f8f9fa;
        }
        
        .section-title {
            font-family: 'Oswald', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            color: var(--gym-dark);
            text-transform: uppercase;
        }
        
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s;
            height: 100%;
            border-top: 4px solid var(--gym-red);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(230, 57, 70, 0.2);
        }
        
        .feature-icon {
            font-size: 4rem;
            color: var(--gym-red);
            margin-bottom: 1.5rem;
        }
        
        .feature-card h4 {
            font-weight: 700;
            color: var(--gym-dark);
            margin-bottom: 1rem;
        }
        
        .stats-section {
            background: linear-gradient(135deg, var(--gym-dark), #2d2d2d);
            padding: 4rem 0;
            color: white;
        }
        
        .stat-item {
            text-align: center;
            padding: 2rem;
        }
        
        .stat-number {
            font-family: 'Oswald', sans-serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--gym-red);
            display: block;
        }
        
        .stat-label {
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0.5rem;
        }
        
        .why-section {
            padding: 5rem 0;
            background: white;
        }
        
        .why-item {
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .why-icon {
            font-size: 2.5rem;
            color: var(--gym-red);
            margin-right: 1.5rem;
        }
        
        .footer-section {
            background: var(--gym-dark);
            color: white;
            padding: 3rem 0;
            text-align: center;
        }
        
        .footer-section a {
            color: var(--gym-red);
            text-decoration: none;
            font-weight: 600;
        }
        
        .footer-section a:hover {
            color: var(--gym-orange);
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
        
        @media (max-width: 992px) {
            .hero-title .word-obtain {
                font-size: 2.5rem;
            }
            
            .hero-title .word-fitness {
                font-size: 4rem;
            }
            
            .hero-title .word-goal {
                font-size: 2.5rem;
            }
            
            .hero-image-container {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .hero-title .word-obtain {
                font-size: 2rem;
            }
            
            .hero-title .word-fitness {
                font-size: 3rem;
            }
            
            .hero-title .word-goal {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .decorative-dots,
            .decorative-x {
                display: none;
            }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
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
        
        @media (max-width: 576px) {
            .top-bar {
                font-size: 0.75rem;
            }
            
            .top-bar a {
                margin-right: 1rem;
            }
        }
    </style>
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
                    <a href="tel:+09123321123">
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

    <!-- Hero Section -->
    <section class="hero-section">
        <!-- Particles -->
        <div class="particles">
            <div class="particle" style="width: 4px; height: 4px; top: 20%; left: 10%; animation-delay: 0s;"></div>
            <div class="particle" style="width: 6px; height: 6px; top: 40%; left: 30%; animation-delay: 1s;"></div>
            <div class="particle" style="width: 5px; height: 5px; top: 60%; left: 50%; animation-delay: 2s;"></div>
            <div class="particle" style="width: 4px; height: 4px; top: 80%; left: 70%; animation-delay: 3s;"></div>
            <div class="particle" style="width: 6px; height: 6px; top: 30%; left: 80%; animation-delay: 4s;"></div>
        </div>
        
        <!-- Decorative X marks -->
        <div class="decorative-x">X</div>
        <div class="decorative-x second">X</div>
        
        <!-- Decorative dots left -->
        <div class="decorative-dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        
        <!-- Decorative dots right -->
        <div class="decorative-dots right">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        
        <div class="container">
            <div class="hero-content">
                <div class="row align-items-center w-100">
                    <div class="col-lg-6">
                        <div class="hero-text-container">
                            <h1 class="hero-title">
                                <span class="word-obtain">OBTAIN</span>
                                <span class="word-fitness">FITNESS</span>
                                <span class="word-goal">GOAL</span>
                            </h1>
                            <p class="hero-subtitle">Transform Your Body. Transform Your Life.</p>
                            <p class="lead mb-4" style="color: #b0b0b0;">Book your training session today and start your fitness journey</p>
                            <a href="{{ route('customer.book') }}" class="btn cta-button pulse-animation">
                                <i class="bi bi-dumbbell me-2"></i>Book Your Session Now
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-image-container">
                            <div class="hero-image-placeholder">
                                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500&h=600&fit=crop" alt="Fitness" onerror="this.style.display='none'">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose FitZone?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-trophy-fill feature-icon"></i>
                        <h4>Expert Trainers</h4>
                        <p>Work with certified professionals who will guide you every step of the way to achieve your fitness goals.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-clock-history feature-icon"></i>
                        <h4>Flexible Scheduling</h4>
                        <p>Book sessions at your convenience. We're open 24/7 to fit your busy lifestyle.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-heart-pulse-fill feature-icon"></i>
                        <h4>State-of-the-Art Equipment</h4>
                        <p>Train with the latest fitness equipment in a clean, modern facility designed for your success.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-people-fill feature-icon"></i>
                        <h4>Community Support</h4>
                        <p>Join a community of fitness enthusiasts who motivate and inspire each other every day.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-shield-check feature-icon"></i>
                        <h4>Safe Environment</h4>
                        <p>Your health and safety are our top priorities. Clean facilities and proper protocols always.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-graph-up-arrow feature-icon"></i>
                        <h4>Track Progress</h4>
                        <p>Monitor your fitness journey with personalized tracking and regular progress assessments.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">5000+</span>
                        <div class="stat-label">Active Members</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <div class="stat-label">Expert Trainers</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <div class="stat-label">Open Hours</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Section -->
    <section class="why-section">
        <div class="container">
            <h2 class="section-title">Start Your Journey Today</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="why-item d-flex align-items-start">
                        <i class="bi bi-check-circle-fill why-icon"></i>
                        <div>
                            <h5 class="fw-bold mb-2">Easy Online Booking</h5>
                            <p>Book your gym session in minutes. No phone calls, no waiting. Just choose your time and confirm.</p>
                        </div>
                    </div>
                    <div class="why-item d-flex align-items-start">
                        <i class="bi bi-check-circle-fill why-icon"></i>
                        <div>
                            <h5 class="fw-bold mb-2">Personalized Training Plans</h5>
                            <p>Get customized workout plans tailored to your fitness level and goals.</p>
                        </div>
                    </div>
                    <div class="why-item d-flex align-items-start">
                        <i class="bi bi-check-circle-fill why-icon"></i>
                        <div>
                            <h5 class="fw-bold mb-2">Flexible Cancellation</h5>
                            <p>Need to reschedule? No problem. Manage your bookings easily through our system.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('customer.book') }}" class="btn cta-button">
                    <i class="bi bi-calendar-check me-2"></i>Book Your First Session
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <p class="mb-2">Ready to transform your fitness? <a href="{{ route('customer.book') }}">Book now</a> and start your journey!</p>
            
            <small class="d-block mt-3" style="color: #888;">© {{ date('Y') }} FitZone Gym. All rights reserved.</small>
    </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
