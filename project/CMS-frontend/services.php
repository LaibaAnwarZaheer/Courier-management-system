<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Services with Image Overlay</title>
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
      font-family: 'Poppins', sans-serif;
      padding-top: 80px;
      background-color: #f8f9fa;
      color: #333;
      line-height: 1.6;
    }
    
    .service-card {
      height: 400px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: all 0.4s ease;
      margin-bottom: 25px;
    }
    
    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }
    
    .service-image-container {
      position: relative;
      width: 100%;
      height: 100%;
      overflow: hidden;
    }
    
    .service-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .service-card:hover .service-img {
      transform: scale(1.05);
    }
    
    .service-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      text-align: center;
      padding: 20px;
      opacity: 0;
      transition: opacity 0.5s ease;
    }
    
    .service-card:hover .service-overlay {
      opacity: 1;
    }
    
    .service-icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
      color: var(--secondary);
    }
    
    .service-title {
      font-weight: 700;
      margin-bottom: 10px;
      font-size: 1.8rem;
    }
    
    .service-description {
      margin-bottom: 20px;
      font-size: 1.1rem;
    }
    
    /* Button styling */
    .btn-gold {
      background: linear-gradient(135deg, var(--secondary) 0%, #e6b800 100%);
      color: var(--dark);
      font-weight: 700;
      border: none;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      border-radius: 8px;
      padding: 10px 20px;
      transition: all 0.3s ease;
    }
    
    .btn-gold:hover {
      background: linear-gradient(135deg, #e6b800 0%, #cc7a00 100%);
      transform: translateY(-3px);
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
      color: var(--dark);
    }
    
    .page-title {
      text-align: center;
      margin: 30px 0;
      color: var(--primary);
      font-weight: 700;
    }
    
    /* List styling */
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
    
    /* Table styling */
    .rates-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin: 20px 0;
    }
    
    .rates-table th {
      background: var(--primary);
      color: white;
      border: none;
      padding: 15px;
      font-weight: 600;
    }
    
    .rates-table td {
      vertical-align: middle;
      padding: 15px;
      background: rgba(59, 130, 246, 0.05);
      border: 1px solid rgba(59, 130, 246, 0.1);
      color: #333;
    }
    
    .rates-table tr:hover td {
      background: rgba(59, 130, 246, 0.1);
    }
    
    /* Section title */
    .section-title {
      position: relative;
      padding-bottom: 18px;
      margin-bottom: 25px;
      font-weight: 800;
      font-size: 1.8rem;
      color: var(--primary);
      text-align: center;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 4px;
      background: var(--secondary);
      border-radius: 2px;
    }
    
    /* Card styling */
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
    
    /* Service highlight */
    .service-highlight {
      background: linear-gradient(135deg, var(--primary) 0%, #2563eb 100%);
      border-radius: 20px;
      padding: 40px;
      color: white;
      margin: 40px 0;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    
    /* Additional spacing */
    .content-section {
      padding: 30px 0;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .service-highlight {
        padding: 25px;
        margin: 30px 0;
      }
      
      .service-card {
        height: 350px;
      }
      
      .service-title {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
<?php include 'includes2/navbar.php'?>

<div class="container">
  <h1 class="page-title" style="color: white;">Our Services</h1>
  
  <div class="row">
    <!-- Cash on Delivery Service -->
    <div class="col-md-6 col-lg-4">
      <div class="service-card">
        <div class="service-image-container">
          <img src="images/cod.png" 
               class="service-img" alt="Cash on Delivery Service">
          <div class="service-overlay">
            <div class="service-icon">
              <i class="fas fa-money-bill-wave"></i>
            </div>
            <h3 class="service-title">Cash on Delivery</h3>
            <p class="service-description">Secure payment solution for e-commerce businesses</p>
            <a href="contact.php#quote" class="btn btn-gold">Get Quote</a>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Next-Day Delivery Service -->
    <div class="col-md-6 col-lg-4">
      <div class="service-card">
        <div class="service-image-container">
          <img src="images/ndd.jpg" 
               class="service-img" alt="Next Day Delivery Service">
          <div class="service-overlay">
            <div class="service-icon">
              <i class="fas fa-shuttle-van"></i>
            </div>
            <h3 class="service-title">Next-Day Delivery</h3>
            <p class="service-description">Fast delivery across major cities</p>
            <a href="contact.php#quote" class="btn btn-gold">Get Rates</a>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Same-Day Service -->
    <div class="col-md-6 col-lg-4">
      <div class="service-card">
        <div class="service-image-container">
          <img src="images/images.jpeg" 
               class="service-img" alt="Same Day Delivery Service">
          <div class="service-overlay">
            <div class="service-icon">
              <i class="fas fa-bolt"></i>
            </div>
            <h3 class="service-title">Same-Day Delivery</h3>
            <p class="service-description">Urgent within-city deliveries</p>
            <a href="contact.php#quote" class="btn btn-gold">Request Now</a>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Bulk Logistics Service -->
    <div class="col-md-6 col-lg-4">
      <div class="service-card">
        <div class="service-image-container">
          <img src="images/bulk.webp" 
               class="service-img" alt="Bulk Logistics Service">
          <div class="service-overlay">
            <div class="service-icon">
              <i class="fas fa-truck-loading"></i>
            </div>
            <h3 class="service-title">Bulk Logistics</h3>
            <p class="service-description">For businesses with large volumes</p>
            <a href="contact.php#quote" class="btn btn-gold">Contact Sales</a>
          </div>
        </div>
      </div>
    </div>
    
    <!-- International Service -->
    <div class="col-md-6 col-lg-4">
      <div class="service-card">
        <div class="service-image-container">
          <img src="images/international.jpg" 
               class="service-img" alt="International Shipping Service">
          <div class="service-overlay">
            <div class="service-icon">
              <i class="fas fa-globe-americas"></i>
            </div>
            <h3 class="service-title">International</h3>
            <p class="service-description">Worldwide shipping solutions</p>
            <a href="contact.php#quote" class="btn btn-gold">Inquire Now</a>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Warehouse Service -->
    <div class="col-md-6 col-lg-4">
      <div class="service-card">
        <div class="service-image-container">
          <img src="images/6.webp" 
               class="service-img" alt="Warehouse Service">
          <div class="service-overlay">
            <div class="service-icon">
              <i class="fas fa-warehouse"></i>
            </div>
            <h3 class="service-title">Warehousing</h3>
            <p class="service-description">Secure storage solutions</p>
            <a href="contact.php#quote" class="btn btn-gold">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Service Comparison -->
<div class="container content-section">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <h3 class="section-title" style="color: white;">Service Comparison</h3>
      <p class="text-center mb-4" style="color: white;">Compare our services to find the perfect solution for your shipping needs</p>
      
      <div class="table-responsive">
        <table class="table table-bordered rates-table">
          <thead>
            <tr>
              <th>Service</th>
              <th>Speed</th>
              <th>Coverage</th>
              <th>POD</th>
              <th>Tracking</th>
              <th>Best for</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Same‑Day</strong></td>
              <td>2-6 Hours</td>
              <td>In‑city</td>
              <td>Photo/Signature</td>
              <td>Live GPS</td>
              <td>Urgent docs, gifts</td>
            </tr>
            <tr>
              <td><strong>Next‑Day</strong></td>
              <td>Next business day</td>
              <td>Major routes</td>
              <td>Signature</td>
              <td>Real-time</td>
              <td>E‑commerce, parcels</td>
            </tr>
            <tr>
              <td><strong>COD</strong></td>
              <td>1-2 Days</td>
              <td>Nationwide</td>
              <td>Signature + Cash</td>
              <td>Real-time</td>
              <td>E-commerce, retail</td>
            </tr>
            <tr>
              <td><strong>Bulk Logistics</strong></td>
              <td>Custom</td>
              <td>Nationwide</td>
              <td>Digital</td>
              <td>Advanced</td>
              <td>Business shipments</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Additional Services Section -->
<div class="container content-section">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <h3 class="section-title" style="color: white;">Additional Services</h3>
      
      <div class="row g-4 mt-2">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
              <div class="card-icon">
                <i class="fas fa-lock"></i>
              </div>
              <h5>Secure Handling</h5>
              <p>Special care for sensitive documents and valuable items with tamper-proof packaging.</p>
            </div>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
              <div class="card-icon">
                <i class="fas fa-shield-alt"></i>
              </div>
              <h5>Insurance</h5>
              <p>Protect your shipments against loss or damage with our comprehensive insurance options.</p>
            </div>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
              <div class="card-icon">
                <i class="fas fa-phone-volume"></i>
              </div>
              <h5>24/7 Support</h5>
              <p>Round-the-clock customer support to address your queries and track your shipments.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CTA Section -->
<div class="container content-section">
  <div class="service-highlight text-center">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h3 class="text-white">Ready to Ship?</h3>
        <p class="text-white mb-4">New to QuickCourier? Register now to get started with our reliable courier services</p>
        
        <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
          <a href="../user/register.php" class="btn btn-accent btn-lg">
            <i class="bi bi-person-plus me-2"></i> Register Now
          </a>
          <a href="../index.php" class="btn btn-outline-light btn-lg">
            <i class="bi bi-box-arrow-in-right me-2"></i> Existing User Login
          </a>
          <a href="contact.php#quote" class="btn btn-light btn-lg">
            <i class="bi bi-card-checklist me-2"></i> Get Quote
          </a>
        </div>
        
        <div class="mt-4">
          <p class="text-white mb-2 small">Or speak to our customer support</p>
          <a href="tel:+92211234567" class="btn btn-outline-light btn-sm">
            <i class="bi bi-telephone me-1"></i> +92-21-123-4567
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include 'includes2/footer.php';
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scrolling for anchor links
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