<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cities We Serve · QuickCourier</title>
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
    .cities-hero {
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
    
    /* City Badges */
    .city-badge {
      display: inline-block;
      background: rgba(59, 130, 246, 0.1);
      color: var(--primary);
      padding: 8px 16px;
      border-radius: 50px;
      margin: 5px;
      font-size: 0.9rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .city-badge:hover {
      /* background: rgba(59, 130, 246, 0.2); */
      background-color: var(--primary);
      transform: translateY(-2px);
      cursor: default;
      color: white;
    }
    
    /* Province Cards */
    .province-card {
      border-left: 5px solid var(--primary);
      transition: all 0.3s ease;
    }
    
    .province-card.punjab { border-left-color: #4f46e5; }
    .province-card.sindh { border-left-color: #059669; }
    .province-card.kpk { border-left-color: #d97706; }
    .province-card.balochistan { border-left-color: #0891b2; }
    
    .province-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }
    
    /* Map Visualization */
    .pakistan-map {
      position: relative;
      background: #e9ecef;
      border-radius: 20px;
      padding: 30px;
      margin: 40px 0;
    }
    
    .map-province {
      display: inline-block;
      padding: 10px 20px;
      border-radius: 8px;
      margin: 5px;
      color: white;
      font-weight: 600;
    }
    
    .map-province.punjab { background: #4f46e5; }
    .map-province.sindh { background: #059669; }
    .map-province.kpk { background: #d97706; }
    .map-province.balochistan { background: #0891b2; }
    
    /* Coverage Stats */
    .coverage-stats {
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
    
    /* Search Box */
    .search-box {
      position: relative;
      margin-bottom: 30px;
    }
    
    .search-box .form-control {
      border-radius: 50px;
      padding: 15px 25px;
      border: 2px solid #e9ecef;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .search-box .btn {
      position: absolute;
      right: 5px;
      top: 5px;
      border-radius: 50px;
      padding: 10px 20px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .cities-hero {
        padding: 40px 20px;
      }
      
      .coverage-stats {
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
<div class="cities-hero text-center">
  <h1 class="display-4 fw-bold">Cities We Serve</h1>
  <p class="lead mb-0">Delivering across Pakistan with extensive coverage in 250+ cities and towns</p>
</div>

<!-- Coverage Stats -->
<div class="coverage-stats text-center">
  <div class="row">
    <div class="col-md-3 col-6 mb-4">
      <div class="stat-number">250+</div>
      <div class="stat-label">Cities & Towns</div>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <div class="stat-number">4</div>
      <div class="stat-label">Provinces</div>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <div class="stat-number">100%</div>
      <div class="stat-label">Coverage in Major Cities</div>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <div class="stat-number">24-48h</div>
      <div class="stat-label">Delivery Time</div>
    </div>
  </div>
</div>

<!-- Search Box -->
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="search-box">
      <input type="text" class="form-control" placeholder="Search for your city..." id="citySearch">
      <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </div>
  </div>
</div>

<!-- Pakistan Map Visualization -->
<div class="pakistan-map text-center">
  <h3 class="section-title center">Nationwide Coverage</h3>
  <p class="mb-4">We serve all four provinces of Pakistan with comprehensive delivery networks</p>
  
  <div class="d-flex flex-wrap justify-content-center mb-4">
    <span class="map-province punjab">Punjab</span>
    <span class="map-province sindh">Sindh</span>
    <span class="map-province kpk">Khyber Pakhtunkhwa</span>
    <span class="map-province balochistan">Balochistan</span>
  </div>
  
  <p class="mb-0">QuickCourier ensures reliable delivery services across all major regions of Pakistan</p>
</div>

<!-- Punjab Cities -->
<!-- <div class="province-section mb-5">
  <h3 class="section-title" style="color: white;">
    <i class="bi bi-geo-alt-fill text-primary me-2" ></i> Punjab
  </h3>
  <p class="mb-4" style="color: white;">
    Comprehensive coverage across all major cities in Punjab with next-day delivery available
  </p> -->

  <!-- Punjab Cities -->
<div class="province-section mb-5">
  <h3 class="section-title" style="color: white;">
    <i class="bi bi-geo-alt-fill text-primary me-2"></i> Punjab
  </h3>
  <p class="mb-4" style="color: white;">
    Comprehensive coverage across all major cities in Punjab with next-day delivery available
  </p>

  <div class="row align-items-center">
    <!-- LEFT SIDE CARD -->
    <div class="col-md-6">
      <div class="card province-card punjab">
        <div class="card-body">
          <h5 class="card-title">Major Cities in Punjab</h5>
          <div class="city-list">
            <span class="city-badge">Lahore</span>
            <span class="city-badge">Faisalabad</span>
            <span class="city-badge">Rawalpindi</span>
            <span class="city-badge">Multan</span>
            <span class="city-badge">Gujranwala</span>
            <span class="city-badge">Sialkot</span>
            <span class="city-badge">Bahawalpur</span>
            <span class="city-badge">Sargodha</span>
            <span class="city-badge">Jhelum</span>
            <span class="city-badge">Kasur</span>
            <span class="city-badge">Sheikhupura</span>
            <span class="city-badge">Rahim Yar Khan</span>
            <span class="city-badge">DG Khan</span>
            <span class="city-badge">Sahiwal</span>
            <span class="city-badge">Okara</span>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT SIDE IMAGE -->
    <div class="col-md-6">
      <img src="images/the-shalimar-gardens.jpg" alt="Punjab" class="img-fluid rounded shadow" style="height:40vh ; width: 80vh;"data-aos="left">
    </div>
  </div>
</div>



<!-- Sindh Cities -->
<div class="province-section mb-5">
  <h3 class="section-title" style="color: white;">
    <i class="bi bi-geo-alt-fill text-success me-2"></i> Sindh
  </h3>
  <p class="mb-4" style="color: white;">
    Complete coverage across Sindh with special focus on Karachi and Hyderabad regions
  </p>

  <div class="row align-items-center">
    <!-- Left Side: Cities -->
    <div class="col-md-6">
      <div class="card province-card sindh">
        <div class="card-body">
          <h5 class="card-title">Major Cities in Sindh</h5>
          <div class="city-list">
            <span class="city-badge">Karachi</span>
            <span class="city-badge">Hyderabad</span>
            <span class="city-badge">Sukkur</span>
            <span class="city-badge">Larkana</span>
            <span class="city-badge">Nawabshah</span>
            <span class="city-badge">Mirpur Khas</span>
            <span class="city-badge">Thatta</span>
            <span class="city-badge">Badin</span>
            <span class="city-badge">Khairpur</span>
            <span class="city-badge">Dadu</span>
            <span class="city-badge">Jacobabad</span>
            <span class="city-badge">Shikarpur</span>
            <span class="city-badge">Umerkot</span>
            <span class="city-badge">Tando Adam</span>
            <span class="city-badge">Kotri</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Side: Image -->
    <div class="col-md-6 text-center">
      <img src="images/sindh.jpg" alt="Sindh" 
           class="img-fluid rounded shadow"
           style="height:40vh; width: 80vh;" data-aos="right">
    </div>
  </div>
</div>


<!-- KPK Cities -->
<div class="province-section mb-5">
  <h3 class="section-title" style="color: white;">
    <i class="bi bi-geo-alt-fill text-warning me-2"></i> Khyber Pakhtunkhwa
  </h3>
  <p class="mb-4" style="color: white;">
    Extensive network across KPK with reliable delivery to both urban and rural areas
  </p>

  <div class="row align-items-center">
    <!-- Left Side: Cities -->
    <div class="col-md-6">
      <div class="card province-card kpk">
        <div class="card-body">
          <h5 class="card-title">Major Cities in KPK</h5>
          <div class="city-list">
            <span class="city-badge">Peshawar</span>
            <span class="city-badge">Abbottabad</span>
            <span class="city-badge">Mardan</span>
            <span class="city-badge">Swat</span>
            <span class="city-badge">Nowshera</span>
            <span class="city-badge">Kohat</span>
            <span class="city-badge">Bannu</span>
            <span class="city-badge">Charsadda</span>
            <span class="city-badge">Haripur</span>
            <span class="city-badge">Mansehra</span>
            <span class="city-badge">Dera Ismail Khan</span>
            <span class="city-badge">Swabi</span>
            <span class="city-badge">Malakand</span>
            <span class="city-badge">Batkhela</span>
            <span class="city-badge">Timergara</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Side: Image -->
    <div class="col-md-6 text-center">
      <img src="images/Khyber.jpg" alt="Khyber Pakhtunkhwa" 
           class="img-fluid rounded shadow"
           style="height:40vh; width:100%; max-width: 80vh;" data-aos="left">
    </div>
  </div>
</div>



<!-- Balochistan Cities -->
<div class="province-section mb-5">
  <h3 class="section-title" style="color: white;">
    <i class="bi bi-geo-alt-fill text-info me-2"></i> Balochistan
  </h3>
  <p class="mb-4" style="color: white;">
    Growing network across Balochistan with focus on major population centers
  </p>

  <div class="row align-items-center">
    <!-- Left Side: Cities -->
    <div class="col-md-6">
      <div class="card province-card balochistan">
        <div class="card-body">
          <h5 class="card-title">Major Cities in Balochistan</h5>
          <div class="city-list">
            <span class="city-badge">Quetta</span>
            <span class="city-badge">Gwadar</span>
            <span class="city-badge">Turbat</span>
            <span class="city-badge">Khuzdar</span>
            <span class="city-badge">Chaman</span>
            <span class="city-badge">Sibi</span>
            <span class="city-badge">Zhob</span>
            <span class="city-badge">Loralai</span>
            <span class="city-badge">Dera Murad Jamali</span>
            <span class="city-badge">Usta Muhammad</span>
            <span class="city-badge">Pasni</span>
            <span class="city-badge">Panjgur</span>
            <span class="city-badge">Kharan</span>
            <span class="city-badge">Mastung</span>
            <span class="city-badge">Nushki</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Side: Image -->
    <div class="col-md-6 text-center">
      <img src="images/balochistan.jpg" alt="Balochistan" 
           class="img-fluid rounded shadow"
           style="height:40vh; width:100%; max-width: 80vh;" data-aos="right">
    </div>
  </div>
</div>


<!-- Service Coverage -->
<div class="row mt-5">
  <div class="col-lg-10 mx-auto">
    <h3 class="section-title center" style="color: white;">Service Coverage Details</h3>
    
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-body text-center p-4">
            <div class="card-icon">
              <i class="fas fa-truck"></i>
            </div>
            <h5>Next-Day Delivery</h5>
            <p>Available in all provincial capitals and major cities</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-body text-center p-4">
            <div class="card-icon">
              <i class="fas fa-money-bill-wave"></i>
            </div>
            <h5>Cash on Delivery</h5>
            <p>Available in 150+ cities across all provinces</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CTA Section -->
<div class="text-center mt-5 pt-4">
  <h3 class="mb-4" style="color: white;">Not sure if we serve your area?</h3>
  <p class="mb-4" style="color: white;">Contact us to verify coverage in your city or inquire about expansion plans</p>
  <a href="contact.php" class="btn btn-primary btn-lg me-3">
    <i class="bi bi-chat-dots me-2"></i> Contact Us
  </a>
  <a href="services.php" class="btn btn-outline-primary btn-lg" style="color: white;">
    <i class="bi bi-info-circle me-2"></i> View Services
  </a>
</div>

</div>
</main>

<?php include 'includes2/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // City search functionality
    const citySearch = document.getElementById('citySearch');
    const cityBadges = document.querySelectorAll('.city-badge');
    
    citySearch.addEventListener('keyup', function() {
      const searchTerm = this.value.toLowerCase();
      
      cityBadges.forEach(badge => {
        const cityName = badge.textContent.toLowerCase();
        if (cityName.includes(searchTerm)) {
          badge.style.display = 'inline-block';
          badge.style.backgroundColor = 'rgba(59, 130, 246, 0.2)';
        } else {
          badge.style.display = 'none';
        }
      });
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  });
</script>
</body>
</html>