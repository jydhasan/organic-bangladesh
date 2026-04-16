<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Organic Bangladesh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2e7d32;
            --secondary-color: #4caf50;
            --light-color: #f1f8e9;
            --transition-speed: 0.3s;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Navigation Styles */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all var(--transition-speed);
        }
        
        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        
        .navbar-brand {
            font-weight: bold;
            color: var(--primary-color) !important;
            font-size: 1.8rem;
            transition: transform var(--transition-speed);
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
        }
        
        .nav-link {
            position: relative;
            margin: 0 8px;
            font-weight: 500;
            transition: color var(--transition-speed);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background: var(--primary-color);
            transition: all var(--transition-speed);
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 80%;
        }
        
        /* Hero Animation */
        .hero-img {
            height: 320px;
            object-fit: cover;
            border-radius: 12px;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        .hero-text {
            animation: fadeLeft 1s ease-out forwards;
        }
        
        @keyframes fadeLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Product Cards */
        .product-card {
            transition: all var(--transition-speed);
            border: 1px solid #dee2e6;
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            transform: translateY(0);
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-color);
        }
        
        .product-card .card-img-top {
            transition: transform 0.8s ease;
            height: 200px;
            object-fit: cover;
        }
        
        .product-card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        /* Badge Animation */
        .badge-organic {
            background-color: var(--primary-color);
            color: white;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(46, 125, 50, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(46, 125, 50, 0); }
            100% { box-shadow: 0 0 0 0 rgba(46, 125, 50, 0); }
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: bounceIn 0.5s;
        }
        
        @keyframes bounceIn {
            0% { transform: scale(0); }
            70% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        /* Button Animations */
        .btn-success {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            position: relative;
            overflow: hidden;
            transition: all var(--transition-speed);
        }
        
        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(46, 125, 50, 0.3);
        }
        
        .btn-success::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        
        .btn-success:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }
        
        @keyframes ripple {
            0% { transform: scale(0, 0); opacity: 0.5; }
            100% { transform: scale(20, 20); opacity: 0; }
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar-collapse {
                padding: 1rem;
                background: white;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                margin-top: 1rem;
            }
            
            .hero-text h1 {
                font-size: 2.5rem;
            }
            
            .hero-img {
                height: 250px;
                margin-top: 2rem;
            }
            
            .d-flex {
                flex-direction: column;
                gap: 1rem;
            }
            
            .d-flex .me-2 {
                margin-right: 0 !important;
            }
            
            .product-card {
                margin-bottom: 1.5rem;
            }
            
            .footer .row > div {
                margin-bottom: 2rem;
            }
        }
        
        /* GIF Animation Container */
        .gif-container {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .gif-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(46, 125, 50, 0.9), rgba(76, 175, 80, 0.7));
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity var(--transition-speed);
            border-radius: 15px;
        }
        
        .gif-container:hover .gif-overlay {
            opacity: 1;
        }
        
        /* Loading Animation */
        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            display: inline-block;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Footer Animation */
        .footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .social-icons a {
            transition: all var(--transition-speed);
            display: inline-block;
        }
        
        .social-icons a:hover {
            transform: translateY(-5px) scale(1.1);
        }
        
        /* Animated Counter */
        .animated-counter {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: countUp 1s ease-out;
        }
        
        @keyframes countUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand animate__animated animate__fadeInLeft" href="{{ route('home') }}">
                <i class="fas fa-leaf me-2"></i> Organic Bangladesh
            </a>
            
            <button class="navbar-toggler animate__animated animate__fadeInRight" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse animate__animated animate__fadeInDown" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu animate__animated animate__fadeIn">
                            @foreach(\App\Models\Category::where('status', true)->get() as $category)
                            <li><a class="dropdown-item" href="{{ route('products.category', $category->slug) }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <form class="d-flex me-2 animate__animated animate__fadeInUp" action="{{ route('products.search') }}" method="GET">
                        <input class="form-control me-2" type="search" name="query" placeholder="Search products..." aria-label="Search">
                        <button class="btn btn-outline-success" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    
                    @auth
                    <div class="nav-item dropdown me-3 animate__animated animate__fadeInUp">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu animate__animated animate__fadeIn">
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="fas fa-box me-2"></i>My Orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-edit me-2"></i>Profile</a></li>
                            @if(Auth::user()->isAdmin())
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endauth
                    
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-success position-relative animate__animated animate__fadeInUp">
                        <i class="fas fa-shopping-cart"></i>
                        @auth
                        <span class="cart-count" id="cartCount">
                            {{ \App\Models\Cart::where('user_id', Auth::id())->sum('quantity') }}
                        </span>
                        @endauth
                    </a>
                    
                    @guest
                    <a href="{{ route('login') }}" class="btn btn-success ms-2 animate__animated animate__fadeInUp">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-success ms-2 animate__animated animate__fadeInUp">Register</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4" style="padding-top: 80px;">
        <br>
        <br>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <br>
            <br>
            <div class="row">
                <div class="col-md-4 mb-4 animate__animated" data-animation="fadeInUp">
                    <h5 class="mb-3">Organic Bangladesh</h5>
                    <p class="text-muted">Your trusted source for organic products in Bangladesh. Fresh, healthy, and sustainable.</p>
                    <!-- Animated GIF -->
                    <div class="gif-container mt-3">
                        <img src="https://media.giphy.com/media/l0MYt5jPR6QX5pnqM/giphy.gif" alt="Organic Farming" class="img-fluid rounded" style="height: 150px; width: 100%; object-fit: cover;">
                        <div class="gif-overlay">
                            <h6 class="text-white mb-0">100% Organic</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4 animate__animated" data-animation="fadeInUp" data-delay="100">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-decoration-none text-muted hover-text-success"><i class="fas fa-chevron-right me-2"></i>Home</a></li>
                        <li class="mb-2"><a href="{{ route('products.index') }}" class="text-decoration-none text-muted hover-text-success"><i class="fas fa-chevron-right me-2"></i>Products</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}" class="text-decoration-none text-muted hover-text-success"><i class="fas fa-chevron-right me-2"></i>About Us</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}" class="text-decoration-none text-muted hover-text-success"><i class="fas fa-chevron-right me-2"></i>Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 animate__animated" data-animation="fadeInUp" data-delay="200">
                    <h5 class="mb-3">Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt text-success me-2"></i> Dhaka, Bangladesh</li>
                        <li class="mb-2"><i class="fas fa-phone text-success me-2"></i> +880 1XXX-XXXXXX</li>
                        <li class="mb-3"><i class="fas fa-envelope text-success me-2"></i> info@organicbangladesh.com</li>
                    </ul>
                    <h6 class="mb-3">Live Stats</h6>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="animated-counter" data-count="5000">0</div>
                            <small class="text-muted">Happy Customers</small>
                        </div>
                        <div class="col-6">
                            <div class="animated-counter" data-count="250">0</div>
                            <small class="text-muted">Products</small>
                        </div>
                    </div>
                    <div class="social-icons mt-3">
                        <a href="#" class="me-3 text-success"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="me-3 text-success"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="me-3 text-success"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-center animate__animated" data-animation="fadeIn">
                <p>&copy; {{ date('Y') }} Organic Bangladesh. All rights reserved.</p>
                <p class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i> SSLCommerz Payment Gateway Integrated
                </p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/8801XXXXXXXXX" class="whatsapp-float animate__animated animate__bounceIn" style="position: fixed; bottom: 20px; right: 20px; background: #25D366; color: white; border-radius: 50px; padding: 12px 20px; text-decoration: none; z-index: 1000; box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);">
        <i class="fab fa-whatsapp me-2"></i> Chat with us
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Navbar scroll effect
        $(window).scroll(function() {
            if ($(window).scrollTop() > 50) {
                $('#mainNavbar').addClass('scrolled');
            } else {
                $('#mainNavbar').removeClass('scrolled');
            }
        });

        // Update cart count with animation
        function updateCartCount() {
            @auth
            $.ajax({
                url: '{{ route("cart.count") }}',
                type: 'GET',
                success: function(data) {
                    $('#cartCount').text(data.count);
                    if (data.count > 0) {
                        $('#cartCount').addClass('animate__animated animate__bounce');
                        setTimeout(() => {
                            $('#cartCount').removeClass('animate__animated animate__bounce');
                        }, 1000);
                    }
                }
            });
            @endauth
        }

        // Animated counter
        function animateCounter() {
            $('.animated-counter').each(function() {
                var $this = $(this);
                var countTo = $this.attr('data-count');
                $({ countNum: 0 }).animate({
                    countNum: countTo
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        $this.text(Math.floor(this.countNum));
                    },
                    complete: function() {
                        $this.text(this.countNum);
                    }
                });
            });
        }

        // Scroll animation trigger
        function scrollAnimation() {
            $('.animate__animated').each(function() {
                var elementTop = $(this).offset().top;
                var elementBottom = elementTop + $(this).outerHeight();
                var viewportTop = $(window).scrollTop();
                var viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    var animation = $(this).data('animation');
                    var delay = $(this).data('delay') || 0;
                    
                    setTimeout(() => {
                        $(this).addClass(animation);
                    }, delay);
                }
            });
        }

        // Initialize
        $(document).ready(function() {
            updateCartCount();
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);

            // Initialize counters
            animateCounter();

            // Initial scroll animation check
            scrollAnimation();

            // Add hover effect to product cards
            $('.product-card').hover(
                function() {
                    $(this).addClass('animate__animated animate__pulse');
                },
                function() {
                    $(this).removeClass('animate__animated animate__pulse');
                }
            );

            // Mobile menu animation
            $('#navbarNav').on('show.bs.collapse', function() {
                $(this).addClass('animate__animated animate__slideInDown');
            });

            // Smooth scrolling for anchor links
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                var target = $(this.hash);
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 800);
                }
            });
        });

        // Scroll event listener
        $(window).scroll(function() {
            scrollAnimation();
        });

        // Loading animation for buttons
        $('.btn').on('click', function() {
            var $btn = $(this);
            $btn.addClass('animate__animated animate__pulse');
            setTimeout(() => {
                $btn.removeClass('animate__animated animate__pulse');
            }, 300);
        });
    </script>
    @stack('scripts')
</body>
</html>