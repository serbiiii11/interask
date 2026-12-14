<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome! | InterAsk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-light: #e0e7ff;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4bb543;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            --gradient-accent: linear-gradient(135deg, #4cc9f0 0%, #4895ef 100%);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafc;
            color: #333;
            line-height: 1.7;
            position: relative;
            padding-top: 70px;
            min-height: 100vh;
        }
        
        body::before {
            content: "";
            background-image: url('uploads/interask.png');
            background-size: 40%;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.08;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
            pointer-events: none;
        }
        
        .navbar {
            background: var(--gradient-primary) !important;
            box-shadow: 0 4px 18px rgba(67, 97, 238, 0.15);
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-family: 'Pacifico', cursive;
            font-size: 26px;
            color: white !important;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 22px;
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1.2rem !important;
            margin: 0 0.2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.9) !important;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: white;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 70%;
        }
        
        .nav-link i {
            margin-right: 8px;
        }
        
        .container {
            max-width: 900px;
            padding-bottom: 80px;
        }
        
        .card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(67, 97, 238, 0.12);
            border: none;
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            background-color: white;
            border: 1px solid rgba(67, 97, 238, 0.1);
        }
        
        .card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 15px 35px rgba(67, 97, 238, 0.2);
        }
        
        .slideshow-container {
            position: relative;
            max-width: 900px;
            margin: 2rem auto;
            perspective: 1000px;
        }
        
        .slide {
            display: none;
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .slide.active {
            display: block;
        }
        
        .arrow-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 60px;
            background-color: white;
            color: var(--primary-color);
            border: none;
            border-radius: 50%;
            font-size: 22px;
            cursor: pointer;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.15);
        }
        
        .arrow-btn:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.25);
        }
        
        .prev {
            left: -80px;
        }
        
        .next {
            right: -80px;
        }
        
        .dot-container {
            text-align: center;
            padding: 25px 0;
        }
        
        .dot {
            cursor: pointer;
            height: 16px;
            width: 16px;
            margin: 0 8px;
            background-color: #e0e7ff;
            border-radius: 50%;
            display: inline-block;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .dot.active, .dot:hover {
            background-color: var(--primary-color);
            transform: scale(1.3);
        }
        
        .dot.active::after {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            border: 2px solid var(--primary-light);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(0.8); opacity: 0.7; }
            70% { transform: scale(1.1); opacity: 0.3; }
            100% { transform: scale(0.8); opacity: 0.7; }
        }
        
        footer {
            background: var(--gradient-primary);
            color: white;
            padding: 1rem 0;
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            z-index: 1000;
            text-align: center;
            box-shadow: 0 -2px 15px rgba(67, 97, 238, 0.2);
            height: 60px;
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: white;
            margin-bottom: 1rem;
            background: var(--gradient-primary);
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.2);
            transition: all 0.3s ease;
        }
        
        .feature-icon:hover {
            transform: translateY(-5px) rotate(5deg);
            box-shadow: 0 12px 25px rgba(67, 97, 238, 0.3);
        }
        
        h1, h2, h3, h4 {
            font-weight: 700;
            color: var(--dark-color);
        }
        
        h1 {
            font-size: 2.8rem;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        h1:after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 4px;
        }
        
        .text-primary {
            color: var(--primary-color) !important;
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-primary:hover {
            background: var(--gradient-primary);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }
        
        .btn-lg {
            padding: 15px 40px;
            font-size: 1.1rem;
            border-radius: 12px;
        }
        
        .list-group-item {
            border-left: 4px solid var(--primary-color);
            margin-bottom: 0.75rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            padding: 1rem 1.5rem;
        }
        
        .list-group-item:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
        }
        
        .lead {
            font-size: 1.25rem;
            font-weight: 400;
            color: #555;
        }
        
        .text-muted {
            color: #6c757d !important;
        }
        
        /* Floating animation */
        .floating {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .arrow-btn {
                width: 50px;
                height: 50px;
                font-size: 18px;
            }
            .prev {
                left: -60px;
            }
            .next {
                right: -60px;
            }
        }
        
        @media (max-width: 768px) {
            .arrow-btn {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
            .prev {
                left: -50px;
            }
            .next {
                right: -50px;
            }
            h1 {
                font-size: 2.2rem;
            }
            .feature-icon {
                width: 70px;
                height: 70px;
                font-size: 2rem;
            }
        }
        
        @media (max-width: 576px) {
            .arrow-btn {
                display: none;
            }
            .dot-container {
                padding: 15px 0;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="fas fa-graduation-cap"></i>INTERASK
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="signup.php">
                        <i class="fas fa-user-plus"></i> Signup
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5 position-relative">
    <button class="arrow-btn prev" onclick="plusSlides(-1)">
        <i class="fas fa-chevron-left"></i>
    </button>
    
    <div class="slideshow-container">
        <!-- Slide 1 - Welcome Slide -->
        <div class="slide active">
            <div class="card">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-graduation-cap fa-4x text-primary mb-3"></i>
                        <h1 class="display-4 mb-3">Welcome to InterAsk!</h1>
                        <p class="lead">Your premier platform for academic excellence</p>
                    </div>
                    
                    <div class="row mt-5">
                        <div class="col-lg-8 mx-auto">
                            <div class="d-flex align-items-center mb-4">
                                <i class="fas fa-check-circle text-success fa-2x me-3"></i>
                                <div>
                                    <h4>Elevate Your Academic Writing</h4>
                                    <p class="text-muted mb-0">Receive expert feedback to improve your papers</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-4">
                                <i class="fas fa-check-circle text-success fa-2x me-3"></i>
                                <div>
                                    <h4>Connect With Educators</h4>
                                    <p class="text-muted mb-0">Access qualified professionals in your field</p>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-4">
                                <i class="fas fa-check-circle text-success fa-2x me-3"></i>
                                <div>
                                    <h4>Fast, Reliable Service</h4>
                                    <p class="text-muted mb-0">Get feedback in as little as 24 hours</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-5">
                        <a href="#!" onclick="plusSlides(1)" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-arrow-right me-2"></i> Learn More
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slide 2 - About Us -->
        <div class="slide">
            <div class="card">
                <div class="card-body p-5">
                    <h1 class="text-center">About Us</h1>
                    <p class="text-center lead">Bridging the gap between students and academic educators</p>
                    
                    <div class="row mt-4">
                        <div class="col-lg-10 mx-auto">
                            <p class="text-center">At InterAsk, we create a seamless platform for high-quality feedback on academic writing. Our mission is to empower students by providing insightful reviews, constructive critiques, and expert guidance to improve their written works.</p>
                            
                            <div class="row mt-5">
                                <div class="col-md-4 text-center mb-4">
                                    <div class="feature-icon floating">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <h4>For Students</h4>
                                    <p class="text-muted">Get educator feedback to improve your academic papers</p>
                                </div>
                                <div class="col-md-4 text-center mb-4">
                                    <div class="feature-icon floating" style="animation-delay: 0.2s;">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </div>
                                    <h4>For Educators</h4>
                                    <p class="text-muted">Share your knowledge and earn income</p>
                                </div>
                                <div class="col-md-4 text-center mb-4">
                                    <div class="feature-icon floating" style="animation-delay: 0.4s;">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                    <h4>Platform</h4>
                                    <p class="text-muted">Seamless process from submission to feedback</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slide 3 - Services -->
        <div class="slide">
            <div class="card">
                <div class="card-body p-5">
                    <h1 class="text-center">Our Services</h1>
                    <p class="text-center lead">Comprehensive academic feedback solutions</p>
                    
                    <div class="row mt-4">
                        <div class="col-lg-8 mx-auto">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    <div>
                                        <h5 class="mb-1">Detailed paper reviews</h5>
                                        <p class="mb-0 text-muted">By subject-matter experts</p>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    <div>
                                        <h5 class="mb-1">Constructive criticism</h5>
                                        <p class="mb-0 text-muted">On structure, arguments, and style</p>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    <div>
                                        <h5 class="mb-1">Grammar checking</h5>
                                        <p class="mb-0 text-muted">Professional proofreading</p>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    <div>
                                        <h5 class="mb-1">Citation verification</h5>
                                        <p class="mb-0 text-muted">Proper referencing checks</p>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-3 fa-lg"></i>
                                    <div>
                                        <h5 class="mb-1">Flexible turnaround</h5>
                                        <p class="mb-0 text-muted">From 24 hours to 7 days</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slide 4 - Mission & Vision -->
        <div class="slide">
            <div class="card">
                <div class="card-body p-5">
                    <h1 class="text-center">Our Mission & Vision</h1>
                    <p class="text-center lead">Shaping the future of academic collaboration</p>
                    
                    <div class="row mt-5">
                        <div class="col-lg-10 mx-auto">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100 border-primary">
                                        <div class="card-body text-center">
                                            <div class="feature-icon" style="background: var(--gradient-accent);">
                                                <i class="fas fa-bullseye"></i>
                                            </div>
                                            <h3 class="mb-3">Our Mission</h3>
                                            <p>To empower students worldwide by providing access to quality academic feedback, fostering writing excellence, and bridging the gap between learners and educators through innovative technology.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100 border-primary">
                                        <div class="card-body text-center">
                                            <div class="feature-icon" style="background: var(--gradient-accent);">
                                                <i class="fas fa-eye"></i>
                                            </div>
                                            <h3 class="mb-3">Our Vision</h3>
                                            <p>To become the global leader in academic feedback platforms, recognized for transforming student writing capabilities and creating meaningful connections between students and educators across all disciplines.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mt-4 border-primary">
                                <div class="card-body text-center">
                                    <h3 class="mb-3"><i class="fas fa-heart text-danger me-2"></i>Our Core Values</h3>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="p-3">
                                                <i class="fas fa-star text-warning fa-2x mb-2"></i>
                                                <h5>Excellence</h5>
                                                <p class="text-muted">Commitment to the highest standards</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3">
                                                <i class="fas fa-users text-info fa-2x mb-2"></i>
                                                <h5>Collaboration</h5>
                                                <p class="text-muted">Fostering meaningful connections</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3">
                                                <i class="fas fa-lightbulb text-success fa-2x mb-2"></i>
                                                <h5>Innovation</h5>
                                                <p class="text-muted">Continuous improvement</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center mt-5">
                                <a href="signup.php" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-user-plus me-2"></i> Join Us Today
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <button class="arrow-btn next" onclick="plusSlides(1)">
        <i class="fas fa-chevron-right"></i>
    </button>
    
    <div class="dot-container">
        <span class="dot active" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
        <span class="dot" onclick="currentSlide(4)"></span>
    </div>
</div>

<footer>
    <div class="container">
        <p class="mb-0">&copy; 2025 InterAsk. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let slideIndex = 1;
let slideInterval;

// Initialize the slideshow
showSlides(slideIndex);
startSlideShow();

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

function startSlideShow() {
    slideInterval = setInterval(() => {
        plusSlides(1);
    }, 5000);
}

function plusSlides(n) {
    clearInterval(slideInterval);
    showSlides(slideIndex += n);
    startSlideShow();
}

function currentSlide(n) {
    clearInterval(slideInterval);
    showSlides(slideIndex = n);
    startSlideShow();
}

function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("slide");
    let dots = document.getElementsByClassName("dot");
    
    if (n > slides.length) {slideIndex = 1}
    if (n < 1) {slideIndex = slides.length}
    
    for (i = 0; i < slides.length; i++) {
        slides[i].classList.remove("active");
    }
    
    for (i = 0; i < dots.length; i++) {
        dots[i].classList.remove("active");
    }
    
    slides[slideIndex-1].classList.add("active");
    dots[slideIndex-1].classList.add("active");
}
</script>
</body>
</html>