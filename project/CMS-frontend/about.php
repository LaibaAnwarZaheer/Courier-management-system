<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us · QuickCourier</title>
  <meta name="description" content="Reliable courier services in Pakistan with real-time tracking.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --primary: #3b82f6;
      --secondary: #ffcc00;
      --dark: #212529;
      --light: #f8f9fa;
      --accent: #ff9900;
      --success: #198754;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding-top: 80px;
      background-color: #f8f9fa;
      color: #333;
      line-height: 1.6;
    }
    
    /* Hero Section */
    .about-hero {
      background: linear-gradient(135deg, var(--primary) 0%, #2563eb 100%);
      border-radius: 20px;
      padding: 60px 40px;
      color: white;
      margin-bottom: 40px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    
    /* Card Styling */
    .card {
      border: none;
      border-radius: 16px;
      transition: all 0.4s ease;
      overflow: hidden;
      background: white;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      height: 100%;
    }
    
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 30px 50px rgba(0, 0, 0, 0.15);
    }
    
    .card-icon {
      font-size: 2.5rem;
      display: inline-block;
      padding: 15px;
      background: rgba(59, 130, 246, 0.1);
      border-radius: 50%;
      margin-bottom: 15px;
      color: var(--primary);
      transition: all 0.3s ease;
    }
    
    .card:hover .card-icon {
      transform: scale(1.1);
      background: rgba(59, 130, 246, 0.2);
    }
    
    /* Section Titles */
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
    
    .section-title.center {
      text-align: center;
    }
    
    .section-title.center::after {
      left: 50%;
      transform: translateX(-50%);
    }
    
    /* Milestones */
    .milestone-list {
      list-style: none;
      padding: 0;
      position: relative;
      font-size: 17px;
    }
    
    .milestone-list li {
      padding: 20px 0 20px 30px;
      border-left: 3px solid var(--primary);
      position: relative;
      margin-left: 15px;
    }
    
    .milestone-list li::before {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      background: var(--primary);
      border-radius: 50%;
      left: -11px;
      top: 24px;
    }
    
    .milestone-list li::after {
      content: '';
      position: absolute;
      width: 10px;
      height: 10px;
      background: white;
      border-radius: 50%;
      left: -6px;
      top: 29px;
    }
    
    .milestone-year {
      font-weight: 700;
      color: var(--primary);
    }
    
    /* Stats Section */
    .stats-section {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-radius: 20px;
      padding: 40px;
      margin: 40px 0;
    }
    
    .stat-number {
      font-size: 3rem;
      font-weight: 800;
      color: var(--primary);
      line-height: 1;
    }
    
    .stat-label {
      font-size: 1.1rem;
      color: #6c757d;
      font-weight: 600;
    }
    
    /* Team Section */
    .team-member {
      text-align: center;
      margin-bottom: 30px;
    }
   
    .team-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 15px;
      border: 5px solid white;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .about-hero {
        padding: 40px 20px;
      }
      
      .stats-section {
        padding: 30px 20px;
      }
      
      .stat-number {
        font-size: 2.5rem;
      }
    }
  </style>
</head>
<body>

<?php include 'includes2/navbar.php'?>

<main class="site-content">
<div class="container py-5">

<!-- Hero Section -->
<div class="about-hero text-center">
  <h1 class="display-4 fw-bold">About Quick Courier</h1>
  <p class="lead mb-0">Delivering trust across Pakistan since 2020</p>
</div>

<!-- Intro Section -->
<div class="row mb-5">
  <div class="col-lg-10 mx-auto text-center">
    <p class="lead" style="color: white;">QuickCourier has served Pakistan since 2020 with a focus on speed, reliability, and transparent customer service. We combine smart routing with hands‑on support to keep your parcels moving.</p>
  </div>
</div>

<!-- Mission, Values, Coverage -->
<div class="row g-4 mt-2">
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body p-4 text-center">
        <div class="card-icon">
          <i class="fas fa-bullseye"></i>
        </div>
        <h4 class="card-title text-primary">Our Mission</h4>
        <p class="card-text">Deliver certainty for businesses and families by making logistics simple and dependable.</p>
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body p-4 text-center">
        <div class="card-icon">
          <i class="fas fa-heart"></i>
        </div>
        <h4 class="card-title text-primary">Our Values</h4>
        <p class="card-text">Trust, speed, and care—every parcel, every route, every day.</p>
        <div class="mt-3">
          <span class="badge bg-primary me-1">Integrity</span>
          <span class="badge bg-primary me-1">Efficiency</span>
          <span class="badge bg-primary">Care</span>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body p-4 text-center">
        <div class="card-icon">
          <i class="fas fa-map-marked-alt"></i>
        </div>
        <h4 class="card-title text-primary">Our Coverage</h4>
        <p class="card-text">250+ cities nationwide, with expansion plans into new corridors.</p>
        <div class="mt-3">
          <span class="badge bg-success me-1">Nationwide</span>
          <span class="badge bg-info">Growing</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Stats Section -->
<div class="stats-section text-center mt-5">
  <div class="row">
    <div class="col-md-3 col-6 mb-4">
      <div class="stat-number">250+</div>
      <div class="stat-label">Cities Served</div>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <div class="stat-number">50K+</div>
      <div class="stat-label">Deliveries</div>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <div class="stat-number">98%</div>
      <div class="stat-label">On-Time Rate</div>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <div class="stat-number">24/7</div>
      <div class="stat-label">Support</div>
    </div>
  </div>
</div>

<!-- Milestones Section -->
<div class="row mt-5">
  <div class="col-lg-10 mx-auto">
    <h3 class="section-title center" style="color: white;">Our Journey</h3>
    
    <ul class="milestone-list">
      <li style="color: white;">
        <span class="milestone-year" style="color: white;">2020</span>
        <p>Launched operations in Karachi with a focus on reliable same-day delivery services.</p>
      </li>
      <li>
        <span class="milestone-year" style="color: white;">2022</span>
        <p style="color: white;">Expanded our network to reach 200+ cities and introduced same‑day delivery in major metros.</p>
      </li>
      <li>
        <span class="milestone-year" style="color: white;">2024</span>
        <p style="color: white;">Added international shipping lanes and improved our tracking user experience with real-time updates.</p>
      </li>
    </ul>
  </div>
</div>

<!-- Team Section (Optional) -->
<div class="row mt-5">
  <div class="col-lg-10 mx-auto">
    <h3 class="section-title center" style="color: white;">Our Leadership</h3>
    
    <div class="row" style="color: white;">
      <div class="col-md-4">
        <div class="team-member">
          <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
            <!-- <i class="fas fa-user fa-3x text-white"></i> -->
             <img src="images/1.jpg"  width="150" height="150" class="rounded-circle">
          </div >
          <h5 class="mt-3" style="color: white;">John Smith</h5>
          <p  style="color: white;">Founder & CEO</p>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="team-member">
          <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
            <!-- <i class="fas fa-user fa-3x text-white"></i> -->
             <img src="images/2.jpg" width="150" height="150" class="rounded-circle">
          </div>
          <h5 class="mt-3" style="color: white;">Sarah Johnson</h5>
          <p style="color: white;">Operations Director</p>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="team-member">
          <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
            <!-- <i class="fas fa-user fa-3x text-white"></i> -->
              <img src="images/3.jpg" width="150" height="150" class="rounded-circle">
          </div>
          <h5 class="mt-3" style="color: white;">Michael Ahmed</h5>
          <p style="color: white;">Technology Lead</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CTA Section -->
<div class="text-center mt-5 pt-4">
  <h3 class="mb-4" style="color: white;">Ready to experience reliable courier services?</h3>
  <a href="../user/register.php" class="btn btn-primary btn-lg me-3">
    <i class="bi bi-person-plus me-2"></i> Register Now
  </a>
  <a href="contact.php" class="btn btn-outline-primary btn-lg" style="color:white;">
    <i class="bi bi-chat-dots me-2" style="color:white !important;"></i> Contact Us
  </a>
</div>

</div>
</main>

<?php include 'includes2/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Simple animation for stats counting
    const statElements = document.querySelectorAll('.stat-number');
    const statsSection = document.querySelector('.stats-section');
    
    const options = {
      threshold: 0.5
    };
    
    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          statElements.forEach(stat => {
            if (stat.textContent.includes('+') || stat.textContent.includes('%')) {
              const target = stat.textContent;
              let current = 0;
              const increment = target.includes('+') ? 1 : 0.5;
              const duration = 2000;
              const steps = duration / 20;
              const targetValue = parseInt(target);
              
              const timer = setInterval(() => {
                current += increment;
                stat.textContent = Math.round(current) + (target.includes('%') ? '%' : '+');
                if (current >= targetValue) {
                  stat.textContent = target;
                  clearInterval(timer);
                }
              }, duration / steps);
            }
          });
          observer.unobserve(statsSection);
        }
      });
    }, options);
    
    observer.observe(statsSection);
  });
</script>
</body>
</html>