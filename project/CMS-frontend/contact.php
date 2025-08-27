<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us · QuickCourier</title>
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
    .contact-hero {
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
    
    /* Form Styling */
    .form-control, .form-select {
      border-radius: 10px;
      padding: 12px 16px;
      border: 2px solid #e9ecef;
      transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
    }
    
    /* Button Styling */
    .btn-primary {
      background: var(--primary);
      border: none;
      padding: 12px 24px;
      border-radius: 10px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      background: #2563eb;
      transform: translateY(-2px);
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }
    
    .btn-outline-light {
      border: 2px solid #dee2e6;
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .btn-outline-light:hover {
      border-color: var(--primary);
      background: transparent;
      color: var(--primary);
    }
    
    .btn-outline-success {
      border: 2px solid var(--success);
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .btn-outline-success:hover {
      background: var(--success);
      color: white;
    }
    
    /* Section Titles */
    .section-title {
      position: relative;
      padding-bottom: 18px;
      margin-bottom: 25px;
      font-weight: 400;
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
    
    /* Contact Methods */
    .contact-method {
      text-align: center;
      padding: 30px 20px;
      border-radius: 16px;
      background: white;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      height: 100%;
    }
    
    .contact-method:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }
    
    .contact-icon {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 15px;
    }
    
    /* Alert Styling */
    .alert {
      border-radius: 12px;
      border: none;
      padding: 16px 20px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .contact-hero {
        padding: 40px 20px;
      }
      
      .btn {
        width: 100%;
        margin-bottom: 10px;
      }
      
      .btn-group {
        display: flex;
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

<?php include 'includes2/navbar.php'?>

<main class="site-content">
<div class="container py-5">

<!-- Hero Section -->
<div class="contact-hero text-center">
  <h1 class="display-4 fw-bold">Get in Touch</h1>
  <p class="lead mb-0">We're here to help with all your courier service needs</p>
</div>

<!-- Contact Methods -->
<div class="row g-4 mb-5">
  <div class="col-md-4">
    <div class="contact-method">
      <div class="contact-icon">
        <i class="bi bi-telephone"></i>
      </div>
      <h4>Call Us</h4>
      <p>Speak directly with our support team</p>
      <a href="tel:+920000000000" class="btn btn-outline-primary">+92 000 0000000</a>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="contact-method">
      <div class="contact-icon">
        <i class="bi bi-whatsapp"></i>
      </div>
      <h4>WhatsApp</h4>
      <p>Message us for quick assistance</p>
      <a href="https://wa.me/920000000000" target="_blank" class="btn btn-outline-success">WhatsApp Now</a>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="contact-method">
      <div class="contact-icon">
        <i class="bi bi-envelope"></i>
      </div>
      <h4>Email Us</h4>
      <p>Send us your queries and requests</p>
      <a href="mailto:info@quickcourier.com" class="btn btn-outline-primary">info@quickcourier.com</a>
    </div>
  </div>
</div>

<!-- Contact Form -->
<div class="row">
  <div class="col-lg-8 mx-auto">
    <h3 class="section-title center" style="color: white;">Send us a Message</h3>
    
    <div id="contact-alert" class="alert alert-success d-none" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>
      <strong>Thank you!</strong> Your message has been recorded. We'll get back to you shortly.
    </div>
    
    <form class="row g-4" id="contact-form">
      <div class="col-md-6">
        <label class="form-label" style="color: white;">Full Name *</label>
        <input name="name" class="form-control" placeholder="Your name" required>
      </div>
      
      <div class="col-md-6">
        <label class="form-label" style="color: white;">Email Address</label>
        <input name="email" type="email" class="form-control" placeholder="your.email@example.com">
      </div>
      
      <div class="col-md-6">
        <label class="form-label" style="color: white;">Phone Number</label>
        <input name="phone" class="form-control" placeholder="+92 300 1234567">
      </div>
      
      <div class="col-md-6">
        <label class="form-label" style="color: white;">Subject</label>
        <select name="subject" class="form-select">
          <option value="">Select a subject</option>
          <option value="General Inquiry">General Inquiry</option>
          <option value="Service Quote">Service Quote</option>
          <option value="Complaint">Complaint</option>
          <option value="Partnership">Partnership Opportunity</option>
          <option value="Other">Other</option>
        </select>
      </div>
      
      <div class="col-12">
        <label class="form-label" style="color: white;">Message *</label>
        <textarea name="message" class="form-control" rows="5" placeholder="How can we help you?" required></textarea>
      </div>
      
      <div class="col-12 text-center">
        <button type="submit" class="btn btn-primary btn-lg">
          <i class="bi bi-send me-2"></i> Send Message
        </button>
      </div>
    </form>
  </div>
</div>

<hr class="my-5">

<!-- Quote Section -->
<div class="row align-items-center mb-5">
  <div class="col-lg-6">
    <h3 id="quote" class="section-title" style="color: white;">Request a Quote</h3>
    <p style="color: white;">Tell us about your shipment—origin, destination, weight—and we'll share the best option and rates.</p>
    <a class="btn btn-primary" href="#contact-form">
      <i class="bi bi-chat-dots me-2"></i> Get a Quote
    </a>
  </div>
  <div class="col-lg-6 text-center">
    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect width='400' height='300' fill='%23f8f9fa'/%3E%3Cpath d='M100,150 L300,150' stroke='%233b82f6' stroke-width='3' stroke-dasharray='5,5'/%3E%3Ccircle cx='100' cy='150' r='15' fill='%233b82f6'/%3E%3Ccircle cx='300' cy='150' r='15' fill='%23ffcc00'/%3E%3Ctext x='200' y='190' font-family='Arial' font-size='14' fill='%23333' text-anchor='middle'%3EShipment Journey%3C/text%3E%3C/svg%3E" 
         alt="Quote visualization" class="img-fluid" style="max-height: 200px;">
  </div>
</div>

<!-- Offices Section -->
<h3 class="section-title" style="color: white;">Our Offices</h3>
<div class="row g-4 mt-2">
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-body p-4">
        <div class="d-flex align-items-center mb-3">
          <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
            <i class="bi bi-geo-alt-fill text-white"></i>
          </div>
          <h5 class="card-title mb-0">Karachi HQ</h5>
        </div>
        <p class="card-text">Saddar, Karachi, Pakistan</p>
        <div class="mt-3">
          <p class="mb-1 small"><i class="bi bi-clock me-2"></i> Mon–Sat 9:00–18:00</p>
          <p class="mb-0 small"><i class="bi bi-telephone me-2"></i> +92 21 1234567</p>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-body p-4">
        <div class="d-flex align-items-center mb-3">
          <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
            <i class="bi bi-geo-alt-fill text-white"></i>
          </div>
          <h5 class="card-title mb-0">Lahore Hub</h5>
        </div>
        <p class="card-text">Gulberg, Lahore, Pakistan</p>
        <div class="mt-3">
          <p class="mb-1 small"><i class="bi bi-clock me-2"></i> Mon–Sat 9:00–18:00</p>
          <p class="mb-0 small"><i class="bi bi-telephone me-2"></i> +92 42 1234567</p>
        </div>
      </div>
    </div>
  </div>
</div>

</div>
</main>

<?php include 'includes2/footer.php'?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contact-form');
    const contactAlert = document.getElementById('contact-alert');
    
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Simulate form submission
      contactAlert.classList.remove('d-none');
      
      // Scroll to alert
      contactAlert.scrollIntoView({ behavior: 'smooth' });
      
      // Reset form after submission
      setTimeout(function() {
        contactForm.reset();
      }, 1000);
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