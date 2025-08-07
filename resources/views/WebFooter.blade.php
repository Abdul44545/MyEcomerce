    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
        :root {
            --primary: #0d6efd;
            --secondary: #6c757d;
            --success: #198754;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #0dcaf0;
            --light: #f8f9fa;
            --dark: #212529;
            --white: #ffffff;
            --dark-blue: #0b5ed7;
        }
.social-icons a i {
    font-size: 18px;
    vertical-align: middle;
    transition: transform 0.3s ease;
}

.social-icons a:hover i {
    transform: scale(1.2);
}

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* Header Styles */
        .navbar {
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
        }

        .navbar-brand span {
            color: var(--primary);
        }

        .nav-link {
            font-weight: 500;
            padding: 8px 15px !important;
        }

        .nav-link.active {
            color: var(--primary) !important;
        }

        .search-box {
            width: 300px;
            border-radius: 50px;
            border: 1px solid #dee2e6;
            padding-left: 20px;
        }

        .search-btn {
            border-radius: 50px;
            padding: 8px 20px;
        }

        .action-icon {
            font-size: 1.2rem;
            position: relative;
            margin: 0 10px;
        }

        .badge-count {
            position: absolute;
            top: -8px;
            right: -8px;
            font-size: 0.6rem;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(255, 255, 255, 0.9)), 
                        url('https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1199&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            position: relative;
        }

        .hero-content {
            max-width: 600px;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: var(--secondary);
        }

        .btn-hero {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 500;
            margin-right: 15px;
            margin-bottom: 15px;
        }

        /* Categories Section */
        .categories-section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 50px;
            position: relative;
            display: inline-block;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary);
        }

        .category-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            border: none;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .category-img {
            height: 200px;
            object-fit: cover;
        }

        .category-body {
            padding: 20px;
            text-align: center;
        }

        .category-title {
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* Featured Products */
        .products-section {
            padding: 80px 0;
            background-color: var(--light);
        }

        .product-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            background: var(--white);
            border: none;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .product-img {
            height: 200px;
            object-fit: contain;
            padding: 20px;
        }

        .product-body {
            padding: 20px;
        }

        .product-title {
            font-weight: 600;
            margin-bottom: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-price {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.2rem;
        }

        .product-old-price {
            text-decoration: line-through;
            color: var(--secondary);
            font-size: 0.9rem;
            margin-left: 5px;
        }

        .product-rating {
            color: var(--warning);
            margin-bottom: 15px;
        }

        .add-to-cart {
            width: 100%;
            border-radius: 50px;
            font-weight: 500;
        }

        /* Banner Section */
        .banner-section {
            padding: 80px 0;
        }

        .banner-card {
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            height: 300px;
            display: flex;
            align-items: center;
            padding: 0 50px;
            margin-bottom: 30px;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            max-width: 400px;
        }

        .banner-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .banner-text {
            margin-bottom: 30px;
        }

        .banner-btn {
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 500;
        }

        .banner-img {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: auto;
            z-index: 1;
        }

        /* Newsletter */
        .newsletter-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary), var(--dark-blue));
            color: var(--white);
        }

        .newsletter-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .newsletter-text {
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .newsletter-form {
            max-width: 500px;
            margin: 0 auto;
        }

        .newsletter-input {
            border-radius: 50px;
            padding: 15px 20px;
            border: none;
        }

        .newsletter-btn {
            border-radius: 50px;
            padding: 15px 30px;
            font-weight: 500;
            background-color: var(--dark);
            border: none;
        }

        /* Footer */
        .footer {
            background-color: var(--dark);
            color: var(--white);
            padding: 60px 0 30px;
        }

        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--primary);
        }

        .footer-links li {
            margin-bottom: 10px;
            list-style: none;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--white);
            padding-left: 5px;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            color: var(--white);
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-5px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 40px;
        }
       
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .search-box {
                width: 200px;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0;
                text-align: center;
            }
            
            .hero-content {
                margin: 0 auto;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .btn-hero {
                display: block;
                width: 100%;
                margin-right: 0;
            }
            
            .banner-card {
                text-align: center;
                padding: 30px;
                justify-content: center;
            }
            
            .banner-img {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .action-icon {
                margin: 0 5px;
            }
            
            .search-box {
                width: 100%;
                margin-bottom: 10px;
            }
        }
        .product-card {
    position: relative;
    overflow: hidden;
}

.product-overlay {
    position: absolute;
    top: -100%;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8); /* dark overlay */
    color: white;
    display: flex;
      height: 75%; 
    justify-content: center;
    align-items: center;
    padding: 15px;
    text-align: center;
    transition: top 0.4s ease-in-out;
    z-index: 10;
}

.product-card:hover .product-overlay {
    top: 0;
}
.social-icons a {
    display: inline-block;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    text-align: center;
    line-height: 40px;
    margin-right: 10px;
    color: white;
    transition: all 0.3s ease;
}

.social-icons a i {
    position: absolute;
    color: white;
    padding-top: 5px;
    font-size: 18px;
    margin-left: -8px;
    margin-top: 5px;
    transition: transform 0.3s ease;
}

.social-icons a:hover {
    background: var(--primary);
    transform: translateY(-5px);
}

.social-icons a:hover i {
    transform: scale(1.2);
}
 </style>
 <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="footer-title">ShopEase</h3>
                    <p>Your one-stop shop for all your needs. Quality products at affordable prices.</p>
                    <div class="social-icons mt-3">
                    @if($getWebInfo->face_link != null)
                        <a href="{{$getWebInfo->face_link}}"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if($getWebInfo->twitter_link != null)
                  
                    <a href="{{$getWebInfo->twitter_link}}"><i class="fab fa-twitter"></i></a>
                    @endif
                  
                    @if($getWebInfo->Instagram != null)
                  
                    <a href="{{$getWebInfo->Instagram}}"><i class="fab fa-instagram"></i></a>
                    @endif
                  
                    @if($getWebInfo->linkdin_link != null)
                  
                    <a href="{{$getWebInfo->linkdin_link}}"><i class="fab fa-linkedin"></i></a>

                    @endif
                    
                </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="{{route('Click_Kard.view')}}">Home</a></li>
                        <li><a href="{{route('Shop.view')}}">Shop</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="footer-title">Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="#">My Account</a></li>
                        <li><a href="#">Order Tracking</a></li>
                        <li><a href="#">Wishlist</a></li>
                        <li><a href="#">Shipping Policy</a></li>
                        <li><a href="#">Returns & Refunds</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="footer-title">Contact Info</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> {{$getWebInfo->adrees}}</li>
                        <li><i class="fas fa-phone-alt me-2"></i> {{$getWebInfo->support_number}}</li>
                        <li><i class="fas fa-envelope me-2" style="padding-top: 10px;"></i> {{$getWebInfo->support_email}}</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-md-0">&copy; 2023 ShopEase. All rights reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <div class="text-md-end">
                            <img src="https://via.placeholder.com/300x50?text=Payment+Methods" alt="Payment Methods" height="30">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
