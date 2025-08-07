@include('Webheader')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | ShopEase</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
    <!-- Favicon -->
    <link rel="icon" href="favicon.ico" type="image/x-icon">
</head>
<style>
    /* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

/* Base Styles */
body {
    font-family: 'Poppins', sans-serif;
    color: #333;
    line-height: 1.6;
}

/* Navbar Styles */
.navbar {
    padding: 15px 0;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.navbar-brand {
    font-weight: 700;
    font-size: 24px;
}

.nav-link {
    font-weight: 500;
    padding: 8px 15px !important;
}

/* Hero Section */
.about-hero {
    background: linear-gradient(rgba(0, 0, 0, 0.6), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') no-repeat center center/cover;
    height: 400px;
}

/* Icon Box */
.icon-box {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* Card Styles */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 10px !important;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
}

/* Team Member Images */
.card-img-top {
    height: 250px;
    object-fit: cover;
    border-radius: 10px 10px 0 0 !important;
}

/* Testimonial Cards */
.testimonial-card .card-body {
    position: relative;
}

.testimonial-card .card-body::before {
    content: '"';
    font-size: 80px;
    position: absolute;
    top: -20px;
    left: 10px;
    opacity: 0.1;
    font-family: serif;
}

/* Counter Animation */
.counter h2 {
    font-weight: 700;
}

/* Button Styles */
.btn {
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-lg {
    padding: 12px 30px;
}

.btn-outline-light:hover {
    color: #333 !important;
}

/* Footer Styles */
footer a {
    transition: color 0.3s ease;
}

footer a:hover {
    color: #0d6efd !important;
}

.social-icons a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.social-icons a:hover {
    background-color: #0d6efd;
    transform: translateY(-3px);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .about-hero {
        height: 300px;
    }
    
    .about-hero h1 {
        font-size: 2.5rem;
    }
    
    .counter h2 {
        font-size: 2.5rem;
    }
}

@media (max-width: 576px) {
    .about-hero {
        height: 250px;
    }
    
    .about-hero h1 {
        font-size: 2rem;
    }
}
</style>
<body>
   
    <!-- Hero Section -->
    <header class="about-hero d-flex align-items-center">
        <div class="container text-center text-white">
            <h1 class="display-3 fw-bold">Our Story</h1>
            <p class="lead">Discover the journey behind ShopEase</p>
        </div>
    </header>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4">Who We Are</h2>
                    <p class="lead">ShopEase is more than just an e-commerce platform - we're a community of passionate individuals dedicated to bringing you the best shopping experience.</p>
                    <p>Founded in 2015, we started as a small team with a big dream: to revolutionize online shopping. Today, we serve millions of customers worldwide with our curated selection of high-quality products.</p>
                    <p>Our mission is simple: to make shopping easy, enjoyable, and accessible to everyone, everywhere.</p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Our Team" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Core Values</h2>
                <p class="lead text-muted">These principles guide everything we do</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary mb-4">
                                <i class="fas fa-heart fa-2x"></i>
                            </div>
                            <h4 class="fw-bold">Customer First</h4>
                            <p class="text-muted">Your satisfaction is our top priority. We go above and beyond to ensure you love every purchase.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-success bg-opacity-10 text-success mb-4">
                                <i class="fas fa-leaf fa-2x"></i>
                            </div>
                            <h4 class="fw-bold">Sustainability</h4>
                            <p class="text-muted">We're committed to eco-friendly practices and sustainable sourcing to protect our planet.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-info bg-opacity-10 text-info mb-4">
                                <i class="fas fa-lightbulb fa-2x"></i>
                            </div>
                            <h4 class="fw-bold">Innovation</h4>
                            <p class="text-muted">Constantly evolving to bring you the latest products and the most seamless shopping experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Meet Our Team</h2>
                <p class="lead text-muted">The talented people behind ShopEase</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://randomuser.me/api/portraits/women/32.jpg" class="card-img-top" alt="Team Member">
                        <div class="card-body text-center">
                            <h5 class="fw-bold">Sarah Johnson</h5>
                            <p class="text-muted mb-0">CEO & Founder</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" class="card-img-top" alt="Team Member">
                        <div class="card-body text-center">
                            <h5 class="fw-bold">Michael Chen</h5>
                            <p class="text-muted mb-0">CTO</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="card-img-top" alt="Team Member">
                        <div class="card-body text-center">
                            <h5 class="fw-bold">Emma Rodriguez</h5>
                            <p class="text-muted mb-0">Marketing Director</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="https://randomuser.me/api/portraits/men/41.jpg" class="card-img-top" alt="Team Member">
                        <div class="card-body text-center">
                            <h5 class="fw-bold">David Kim</h5>
                            <p class="text-muted mb-0">Customer Support Lead</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <div class="counter">
                        <h2 class="display-4 fw-bold" data-count="500000">0</h2>
                        <p class="mb-0">Happy Customers</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="counter">
                        <h2 class="display-4 fw-bold" data-count="10000">0</h2>
                        <p class="mb-0">Products Available</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="counter">
                        <h2 class="display-4 fw-bold" data-count="150">0</h2>
                        <p class="mb-0">Team Members</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="counter">
                        <h2 class="display-4 fw-bold" data-count="50">0</h2>
                        <p class="mb-0">Countries Served</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">What Our Customers Say</h2>
                <p class="lead text-muted">Don't just take our word for it</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="mb-3 text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="mb-4">"ShopEase has completely transformed my shopping experience. The customer service is exceptional and the product quality is always top-notch."</p>
                            <div class="d-flex align-items-center">
                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Customer" class="rounded-circle me-3" width="50">
                                <div>
                                    <h6 class="fw-bold mb-0">Jessica Miller</h6>
                                    <small class="text-muted">Verified Buyer</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="mb-3 text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="mb-4">"I love how easy it is to find exactly what I'm looking for. The personalized recommendations are spot on and the delivery is always super fast."</p>
                            <div class="d-flex align-items-center">
                                <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="Customer" class="rounded-circle me-3" width="50">
                                <div>
                                    <h6 class="fw-bold mb-0">Robert Wilson</h6>
                                    <small class="text-muted">Verified Buyer</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="mb-3 text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p class="mb-4">"The return policy is the best I've seen anywhere. It's so reassuring to know that if something isn't perfect, they make it right with no hassle."</p>
                            <div class="d-flex align-items-center">
                                <img src="https://randomuser.me/api/portraits/women/63.jpg" alt="Customer" class="rounded-circle me-3" width="50">
                                <div>
                                    <h6 class="fw-bold mb-0">Amanda Lee</h6>
                                    <small class="text-muted">Verified Buyer</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 @include('WebFooter')

 
    

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
    // Counter Animation
    const counters = document.querySelectorAll('.counter h2');
    const speed = 200;
    
    function animateCounters() {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-count');
            const count = +counter.innerText;
            const increment = target / speed;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(animateCounters, 1);
            } else {
                counter.innerText = target.toLocaleString();
            }
        });
    }
    
    // Start counter animation when stats section is in view
    const statsSection = document.querySelector('.bg-dark');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    observer.observe(statsSection);
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 70,
                    behavior: 'smooth'
                });
            }
        });
    });
    
   
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
    </script>
</body>
</html>