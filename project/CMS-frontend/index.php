<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quick Courier - Pakistan's Premier Courier Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary:#3b82f6;
            --secondary: #ffcc00;
            --dark: #212529;
            --light: #f8f9fa;
            --accent: #ff9900;
            --success: #198754;
          --bg: #697992ff;
           
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            padding-top: 80px;
            background-color: var(--bg);
            color: #333;
            line-height: 1.6;
        }
        
        /* Brand styling */
        .bg-brand {
            /* background: linear-gradient(135deg, var(--primary) 0%,  100%) !important; */
            background: var(--primary);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        
        .brand-pill {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50px;
            padding: 6px 16px 6px 6px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .brand-pill:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .brand-pill-bg {
            width: 36px;
            height: 36px;
            background: var(--secondary);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .brand-mark {
            width: 24px;
            height: 24px;
        }
        
        .brand-text {
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
            color: white;   
             font-family: serif
        }
        
        /* Navigation */
        .navbar {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            padding: 12px 0;
        }
        
        .navbar.scrolled {
            padding: 8px 0;
            /* background: linear-gradient(135deg, var(--primary) 0%, #004d26 100%) !important; */
            background-color: var(--primary);
        }
        
        .nav-link {
            font-weight: 600;
            position: relative;
            padding: 10px 15px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            color: rgba(255, 255, 255, 0.9) !important;
        }
        
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
            color: white !important;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 50%;
            background: var(--secondary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 70%;
        }
        
        .btn-primary {
            /* background: linear-gradient(135deg, var(--primary) 0%, #004d26 100%); */
            background-color: var(--primary);
            color: white;
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            padding: 10px 20px;
        }
        
        .btn-primary:hover {
            background-color: var(--primary);
            /* background: linear-gradient(135deg, #004d26 0%, #003d1f 100%); */
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }
        
        .btn-accent {
            background: linear-gradient(135deg, var(--accent) 0%, #e68900 100%);
            color: var(--dark);
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            padding: 10px 20px;
        }
        
        .btn-accent:hover {
            background: linear-gradient(135deg, #e68900 0%, #cc7a00 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            color: var(--dark);
        }
        
        /* Hero section */
        .hero-wrap {
            /* background:; */
            background-size: cover;
            background-position: center;
            color: white;
            /* padding: 120px 0; */
            margin-top: -80px;
            padding-top: 95px;
            border-radius: 0 0 30px 30px;
            margin: 0 15px;
            width: calc(100% - 30px);
        }
        
        .hero h1 {
            font-weight: 800;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4);
            margin-bottom: 25px;
            font-size: 3.2rem;
            letter-spacing: 0.5px;
        }
        
        .hero .lead {
            font-size: 1.35rem;
            margin-bottom: 35px;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.4);
            font-weight: 400;
        }
        
        #hero-track-input {
            border: none;
            border-radius: 12px;
            padding: 16px 24px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            font-size: 1.1rem;
        }
        
        .hero img {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            transition: all 0.5s ease;
        }
        
        .hero img:hover {
            transform: scale(1.03);
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            transition: all 0.4s ease;
            overflow: hidden;
            background: white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            color: #333;
           
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 50px rgba(1, 1, 0, 0.15) !important;
             /* opacity: 0.2; */
        }
        
        .card-icon {
            font-size: 3rem;
            display: inline-block;
            padding: 20px;
            background: rgba(0, 102, 51, 0.1);
            border-radius: 50%;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            color: var(--primary);
        }
        
        .card:hover .card-icon {
            transform: scale(1.1);
            background: rgba(0, 102, 51, 0.2);
        }
        
        /* Lists */
        .list-check li {
            padding: 8px 0;
            display: flex;
            align-items: center;
        }
        
        .list-check i {
            color: var(--success);
            margin-right: 12px;
            font-size: 1.3rem;
        }
        
        /* Sections */
        section {
            padding: 50px 0;
        }
        
        .section-title {
            position: relative;
            padding-bottom: 18px;
            margin-bottom: 25px;
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--primary);
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }
        section#international {
            padding: 18vh;
        }
        #international img {
          
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            transition: all 0.5s ease;
        }
        #international.img:hover {
            transform: scale(1.03);
        }
        
        /* Tables */
        .rates-table th {
            background:  var(--primary);
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
        }
        
        .rates-table td {
            vertical-align: middle;
            padding: 15px;
            background: rgba(0, 102, 51, 0.05);
            border-color: rgba(0, 102, 51, 0.1);
            color: #333;
        }
        
        /* Accordion */
        .accordion-button {
            font-weight: 700;
            padding: 18px 24px;
            background: rgba(0, 102, 51, 0.05);
            color: #333;
            border: 1px solid rgba(0, 102, 51, 0.1);
            border-radius: 12px !important;
        }
        
        .accordion-button:not(.collapsed) {
            background: rgba(0, 102, 51, 0.1);
            color: var(--primary);
            box-shadow: none;
        }
        
        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 102, 51, 0.2);
        }
        
        .accordion-body {
            background: rgba(0, 102, 51, 0.03);
            border: 1px solid rgba(0, 102, 51, 0.1);
            border-top: none;
            border-radius: 0 0 12px 12px;
        }
        
        /* Footer */
        footer {
            background:var(--primary);
            margin-top: 80px;
            padding: 60px 0 30px;
            border-radius: 30px 30px 0 0;
            color: white;
        }
        .ftr{
            padding-left:65vh;
        }
        
        .link-light {
            text-decoration: none;
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.9) !important;
        }
        
        .link-light:hover {
            color: var(--secondary) !important;
            text-decoration: none;
            transform: translateX(5px);
        }
        .text-muted{
            color: white;
        }
        /* Animations */
        [data-aos] {
            transition: all 0.8s ease;
        }
        
        /* Custom elements */
        .feature-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--secondary) 0%, #e6b800 100%);
            color: var(--dark);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        
        .service-highlight {
            background:var(--primary); 
            border-radius: 20px;
            padding: 40px;
            color: white;
            margin: 40px 0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .city-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 6px 15px;
            border-radius: 50px;
            margin: 5px;
            font-size: 0.9rem;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .hero-wrap {
                padding: 100px 0 60px;
                text-align: center;
                margin: 0 10px;
                width: calc(100% - 20px);
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .brand-text {
                font-size: 1.2rem;
            }
            
            .hero img {
                margin-top: 40px;
            }
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .hero .lead {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .service-highlight {
                padding: 25px;
            }
        }
        
        /* Pakistan flag colors */
        .pk-flag {
            display: inline-block;
            width: 20px;
            height: 20px;
            background: var(--primary);
            border-radius: 50%;
            position: relative;
            margin-right: 8px;
        }
        
        .pk-flag::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 6px;
            height: 6px;
            background: white;
            border-radius: 50%;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-brand fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand brand-pill d-flex align-items-center" href="index.php" aria-label="QuickKar">
            <span class="brand-pill-bg" aria-hidden="true"></span>
            <i class="fas fa-shipping-fast brand-mark"></i>
            <span class="brand-text ms-2">Quick Courier</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
            aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-lg-auto my-2 my-lg-0 gap-lg-1 align-items-lg-center">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="cities.php">Cities</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
            <div class="auth-cta d-lg-flex ms-lg-2 gap-2 my-2 my-lg-0">
                <a class="btn btn-outline-light  " href="../index.php"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
             
                <a class="btn btn-accent " href="../user/register.php"><i class="bi bi-person-plus me-1"></i> Register</a>
            </div>
        </div>
    </div>
</nav>

<main class="site-content">

<div class="hero-wrap">
    <div class="container hero">
        <div class="row align-items-center g-4">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="feature-badge"><i class="fas fa-star me-1"></i> Pakistan's Trusted Courier</span>
                <h1 class="display-4 fw-bold mb-3">Fast & Reliable Delivery Across Pakistan</h1>
                <p class="lead mb-4">Serving all major cities with next-day delivery, cash on delivery, and real-time tracking. Your trusted partner for all your shipping needs within Pakistan.</p>
                <form class="row g-2" id="hero-track" onsubmit="event.preventDefault(); location.href='track.php?q=' + encodeURIComponent(document.getElementById('hero-track-input').value);">
                    <!-- <div class="col-md-8">
                        <input id="hero-track-input" class="form-control form-control-lg" placeholder="Enter Tracking # (e.g., QK-1001)">
                    </div> -->
                    <!-- <div class="col-md-4 d-grid">
                        <button class="btn btn-light btn-lg" type="submit"><i class="bi bi-search me-1"></i> Track Now</button>
                    </div> -->
                </form>
                <!-- <div class="mt-2 small opacity-75">Quick test: <code>QK-1001</code> · <code>QK-1002</code> · <code>QK-2024</code></div> -->
                <div class="mt-4 d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-light btn-sm" href="#cities"><i class="bi bi-geo-alt me-1"></i> Service Cities</a>
                    <a class="btn btn-outline-light btn-sm" href="#domestic"><i class="bi bi-truck me-1"></i> Domestic Services</a>
                    <!-- <a class="btn btn-outline-light btn-sm" href="#pricing"><i class="bi bi-currency-dollar me-1"></i> Pricing</a> -->
                    <a class="btn btn-accent btn-sm" href="contact.php"><i class="bi bi-telephone me-1"></i> Schedule Pickup</a>
                </div>
            </div>
            <!-- <div class="col-lg-5 text-center" data-aos="fade-left" data-aos-delay="200">
                <img class="img-fluid shadow" src="download.jpeg" alt="Courier delivery service in Pakistan">
            </div> -->
            <div class="col-lg-5 text-center" data-aos="fade-left" data-aos-delay="200">
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner rounded shadow">
      <div class="carousel-item active">
        <img src="delivery-truck.jpg" class="d-block w-100" alt="Delivery truck">
      </div>
      <div class="carousel-item">
        <img src="courier rider.jpg" class="d-block w-100" alt="Courier rider">
      </div>
      <div class="carousel-item">
        <img src="package-handling.jpg" class="d-block w-100" alt="Package delivery">
      </div>
    </div>
  </div>
</div>

        </div>
    </div>
</div>

<div class="container py-5">
    <div class="service-highlight" data-aos="fade-up">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="text-white">Pakistan's Most Reliable Courier Service</h2>
                <p class="text-white">With coverage in 250+ cities and towns across all four provinces, we deliver your packages with care and precision.</p>
            </div>
            <div class="col-md-4 text-center">
                <a href="#domestic" class="btn btn-accent btn-lg">Explore Our Services</a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="card-icon mb-3"><i class="fas fa-money-bill-wave"></i></div>
                    <h5>Cash on Delivery</h5>
                    <p>Secure COD services with quick remittance and hassle-free returns for e‑commerce businesses across Pakistan.</p>
                    <a class="btn btn-primary btn-sm mt-2" href="services.php#cod">Learn more <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="card-icon mb-3"><i class="fas fa-shuttle-van"></i></div>
                    <h5>Next-Day Delivery</h5>
                    <p>Fast delivery between major cities with real-time updates and proof of delivery.</p>
                    <a class="btn btn-primary btn-sm mt-2" href="services.php#ndd">Learn more <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="card-icon mb-3"><i class="fas fa-map-marker-alt"></i></div>
                    <h5>City-Wide Coverage</h5>
                    <p>Comprehensive coverage across all major Pakistani cities with local pickup and delivery services.</p>
                    <a class="btn btn-primary btn-sm mt-2" href="#cities">Explore Cities <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <div class="col-lg-6" data-aos="fade-right">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="section-title">How it Works</h5>
                    <ol class="mb-0 ps-3">
                        <li class="mb-2">Book a pickup via call, WhatsApp, or our website</li>
                        <li class="mb-2">We collect, scan, and route your parcel the same day</li>
                        <li>Track in real-time and receive delivery confirmation</li>
                    </ol>
                    <div class="mt-4">
                        <a href="contact.php" class="btn btn-primary"><i class="bi bi-telephone me-2"></i> Schedule Pickup</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="section-title">Why Choose Quick Courier</h5>
                    <ul class="list-check list-unstyled mb-0">
                        <li><i class="bi bi-check-circle"></i> 250+ cities coverage across Pakistan</li>
                        <li><i class="bi bi-check-circle"></i> COD remittance within 48 hours</li>
                        <li><i class="bi bi-check-circle"></i> Dedicated customer support</li>
                        <li><i class="bi bi-check-circle"></i> Real-time tracking</li>
                        <li><i class="bi bi-check-circle"></i> Competitive pricing</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <section id="cities" class="mt-5" data-aos="fade-up">
        <h2 class="mb-4" style="color: white;">Cities We Serve</h2>
        <p class="lead" style="color: white;">We provide comprehensive courier services across all major cities in Pakistan's four provinces and federal territories.</p>
        
        <div class="row mt-4">
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary"><i class="fas fa-city me-2"></i> Punjab</h5>
                        <div class="city-list">
                            <span class="city-badge bg-primary">Lahore</span>
                            <span class="city-badge bg-primary">Faisalabad</span>
                            <span class="city-badge bg-primary">Rawalpindi</span>
                            <span class="city-badge bg-primary">Multan</span>
                            <span class="city-badge bg-primary">Gujranwala</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-success"><i class="fas fa-city me-2"></i> Sindh</h5>
                        <div class="city-list">
                            <span class="city-badge bg-success">Karachi</span>
                            <span class="city-badge bg-success">Hyderabad</span>
                            <span class="city-badge bg-success">Sukkur</span>
                            <span class="city-badge bg-success">Larkana</span>
                            <span class="city-badge bg-success">Mirpur Khas</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-warning"><i class="fas fa-city me-2"></i> KPK</h5>
                        <div class="city-list">
                            <span class="city-badge bg-warning">Peshawar</span>
                            <span class="city-badge bg-warning">Abbottabad</span>
                            <span class="city-badge bg-warning">Mardan</span>
                            <span class="city-badge bg-warning">Swat</span>
                            <span class="city-badge bg-warning">Bannu</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-info"><i class="fas fa-city me-2"></i> Balochistan</h5>
                        <div class="city-list">
                            <span class="city-badge bg-info">Quetta</span>
                            <span class="city-badge bg-info">Gwadar</span>
                            <span class="city-badge bg-info">Turbat</span>
                            <span class="city-badge bg-info">Khuzdar</span>
                            <span class="city-badge bg-info">Chaman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="domestic" class="mt-5" data-aos="fade-up">
        <h2 class="mb-4" style="color: white;">Domestic Shipping Services</h2>
        <p class="lead" style="color: white;">Reliable and affordable shipping solutions across Pakistan with multiple service options to meet your needs.</p>
        
        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-file-alt me-2 text-primary"></i> Document Delivery</h5>
                        <p>Secure and fast delivery of important documents to all major cities in Pakistan.</p>
                        <ul>
                            <li>Next-day delivery available</li>
                            <li>Proof of delivery</li>
                            <li>Secure handling</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-box me-2 text-success"></i> Parcel Delivery</h5>
                        <p>Safe and reliable parcel delivery service for packages of all sizes across Pakistan.</p>
                        <ul>
                            <li>Various size options</li>
                            <li>Fragile handling available</li>
                            <li>Insurance options</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-shopping-bag me-2 text-warning"></i> E-commerce Solutions</h5>
                        <p>Complete logistics solutions for online businesses with cash on delivery services.</p>
                        <ul>
                            <li>COD services</li>
                            <li>Quick remittance</li>
                            <li>Returns management</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-truck-loading me-2 text-info"></i> Bulk Shipments</h5>
                        <p>Specialized services for businesses requiring regular or large volume shipments.</p>
                        <ul>
                            <li>Volume discounts</li>
                            <li>Dedicated account manager</li>
                            <li>Customized solutions</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

  

         </div>
    </section>

    <!-- How It Works -->
    <section class="container mb-5">
        <div class="text-center mb-5" style="color: white;">
            <h2 class="fw-bold" style="color: white;">How It Works</h2>
            <p style="color: white;">Simple and efficient process for all your shipping needs</p>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-icon text-primary mb-3">
                        <i class="fas fa-3x fa-user-circle"></i>
                    </div>
                    <h4>1. Register</h4>
                    <p>Create an account to get started with our services</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-icon text-primary mb-3">
                        <i class="fas fa-3x fa-box"></i>
                    </div>
                    <h4>2. Schedule Pickup</h4>
                    <p>Book a pickup through our app or website</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-icon text-primary mb-3">
                        <i class="fas fa-3x fa-shipping-fast"></i>
                    </div>
                    <h4>3. We Deliver</h4>
                    <p>We collect and deliver your package safely</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-icon text-primary mb-3">
                        <i class="fas fa-3x fa-check-circle"></i>
                    </div>
                    <h4>4. Confirm Delivery</h4>
                    <p>Get notified when your package is delivered</p>
                </div>
            </div>
        </div>
    </section>

    <section id="international"  data-aos="fade-up">
        <h2 class="mb-4"style="color: white; margin-top:10px;">International Services</h2>
        <p class="lead" style="color: white;">While we specialize in domestic services, we partner with leading global carriers to offer international shipping solutions.</p>
        
        <div class="alert alert-info mt-4">
            <i class="bi bi-info-circle me-2"></i> <strong>Note:</strong> For international shipments, we work with trusted global partners to ensure reliable service to destinations worldwide.
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-globe-asia me-2 text-primary"></i> International Services</h5>
                        <p>We facilitate international shipping through our partner network to major global destinations.</p>
                        <ul>
                            <li>Document and parcel services</li>
                            <li>Customs clearance support</li>
                            <li>Tracking and visibility</li>
                            <li>Multiple service options</li>
                        </ul>
                        <div class="mt-3">
                            <a href="contact.php#international" class="btn btn-outline-primary btn-sm">International Inquiry</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-headset me-2 text-success"></i> Get International Quote</h5>
                        <p>Contact our international shipping specialists for customized quotes and service information.</p>
                        <div class="mt-4">
                            <p><i class="bi bi-telephone me-2"></i> <strong>International Desk:</strong> +92-21-1234567</p>
                            <p><i class="bi bi-envelope me-2"></i> <strong>Email:</strong> international@quickkar.com</p>
                            <p><i class="bi bi-clock me-2"></i> <strong>Hours:</strong> Mon-Sat, 9AM - 6PM</p>
                        </div>
                        <div class="mt-3">
                            <a href="contact.php#international" class="btn btn-success btn-sm">Contact International Team</a>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="col-md-6 text-center">
                <img src="images/international shipping.webp" alt="International Shipping" data-aos="fade-left" class="d-block w-100 rounded">
            </div>
        </div>
    </section>
</div>

</main>

<footer class="py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 class="mb-3">Quick Courier</h5>
                <p>Pakistan's trusted courier service, delivering to 250+ cities nationwide with reliability and speed.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="link-light"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="link-light"><i class="bi bi-twitter fs-5"></i></a>
                    <a href="#" class="link-light"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="link-light"><i class="bi bi-linkedin fs-5"></i></a>
                </div>
            </div>
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 class="mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <!-- <li class="mb-2"><a href="track.php" class="link-light text-decoration-none"><i class="bi bi-geo me-2"></i> Track Shipment</a></li> -->
                    <li class="mb-2"><a href="services.php" class="link-light text-decoration-none"><i class="bi bi-list-check me-2"></i> Our Services</a></li>
                    <li class="mb-2"><a href="#cities" class="link-light text-decoration-none"><i class="bi bi-geo-alt me-2"></i> Cities We Serve</a></li>
                    <li class="mb-2"><a href="contact.php" class="link-light text-decoration-none"><i class="bi bi-telephone me-2"></i> Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5 class="mb-3">Contact Info</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> 123 Main Street, Karachi, Pakistan</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i> (021) 123-4567</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i> info@quickkar.com</li>
                    <li class="mb-2"><i class="bi bi-clock me-2"></i> Mon-Sat: 9AM - 6PM</li>
                    <li><i class="bi bi-whatsapp me-2"></i> WhatsApp: +92-300-1234567</li>
                </ul>
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="ftr">&copy; <span id="year"></span>Quick Courier. All rights reserved.</div>
            <!-- <div class="small">
                <a class="link-light me-3" href="terms.php">Terms</a>
                <a class="link-light me-3" href="privacy.php">Privacy</a>
                <a class="link-light" href="contact.php#quote">Get a Quote</a>
            </div> -->
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize animations
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out',
            once: true
        });
        
        // Set current year in footer
        document.getElementById('year').textContent = new Date().getFullYear();
        
        // Navbar scroll effect
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    });
</script>
</body>
</html>