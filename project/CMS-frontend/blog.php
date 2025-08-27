<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Blog · QuickCourier</title>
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
    
    /* Brand styling */
    .bg-brand {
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
    }
    
    /* Navigation */
    .navbar {
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
      padding: 12px 0;
    }
    
    .navbar.scrolled {
      padding: 8px 0;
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
    
    /* Button styling */
    .btn-gold {
      background: linear-gradient(135deg, var(--secondary) 0%, #e6b800 100%);
      color: var(--dark);
      font-weight: 700;
      border: none;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
      border-radius: 8px;
      padding: 10px 20px;
    }
    
    .btn-gold:hover {
      background: linear-gradient(135deg, #e6b800 0%, #cc7a00 100%);
      transform: translateY(-3px);
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
      color: var(--dark);
    }
    
    /* Blog Hero Section */
    .blog-hero {
      background: linear-gradient(135deg, var(--primary) 0%, #2563eb 100%);
      border-radius: 20px;
      padding: 60px 40px;
      color: white;
      margin-bottom: 40px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    
    /* Blog Cards */
    .blog-card {
      border: none;
      border-radius: 16px;
      transition: all 0.4s ease;
      overflow: hidden;
      background: white;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      height: 30%;
    }
    
    .blog-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 30px 50px rgba(0, 0, 0, 0.15);
    }
    
    .blog-card-img {
      height: 200px;
      object-fit: cover;
      width: 100%;
    }
    
    .blog-card-body {
      padding: 25px;
    }
    
    .blog-card-title {
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 15px;
      transition: all 0.3s ease;
    }
    
    .blog-card-title a {
      color: inherit;
      text-decoration: none;
    }
    
    .blog-card-title a:hover {
      color: var(--accent);
    }
    
    .blog-date {
      font-size: 0.9rem;
      color: #6c757d;
      margin-bottom: 15px;
      display: block;
    }
    
    .blog-tag {
      display: inline-block;
      background: rgba(59, 130, 246, 0.1);
      color: var(--primary);
      padding: 5px 12px;
      border-radius: 50px;
      font-size: 0.8rem;
      font-weight: 600;
      margin-right: 8px;
    }
    
    /* Sidebar */
    .sidebar-widget {
      background: white;
      border-radius: 16px;
      padding: 25px;
      margin-bottom: 30px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
    
    .sidebar-title {
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 2px solid rgba(59, 130, 246, 0.2);
    }
    
    .categories-list {
      list-style: none;
      padding: 0;
    }
    
    .categories-list li {
      padding: 8px 0;
      border-bottom: 1px solid #eee;
    }
    
    .categories-list li:last-child {
      border-bottom: none;
    }
    
    .categories-list a {
      color: #495057;
      text-decoration: none;
      transition: all 0.3s ease;
      display: flex;
      justify-content: space-between;
    }
    
    .categories-list a:hover {
      color: var(--primary);
    }
    
    .categories-list span {
      background: rgba(59, 130, 246, 0.1);
      color: var(--primary);
      padding: 2px 8px;
      border-radius: 20px;
      font-size: 0.8rem;
    }
    
    /* Newsletter */
    .newsletter-form {
      position: relative;
    }
    
    .newsletter-form .form-control {
      border-radius: 50px;
      padding: 12px 20px;
      border: 2px solid #e9ecef;
    }
    
    .newsletter-form .btn {
      position: absolute;
      right: 5px;
      top: 5px;
      border-radius: 50px;
      padding: 7px 15px;
    }
    
    /* Footer */
    footer {
      background: var(--primary);
      margin-top: 80px;
      padding: 60px 0 30px;
      border-radius: 30px 30px 0 0;
      color: white;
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
    
    /* Responsive */
    @media (max-width: 768px) {
      .blog-hero {
        padding: 40px 20px;
      }
      
      .blog-card-img {
        height: 180px;
      }
    }
  </style>
</head>
<body>

<?php include 'includes2/navbar.php'?>

<main class="site-content">
<div class="container py-5">

<!-- Blog Hero Section -->
<div class="blog-hero text-center">
  <h1 class="display-5 fw-bold">Quick Courier Blog</h1>
  <p class="lead mb-0">Shipping tips, industry insights, and company updates</p>
</div>

<div class="row">
  <!-- Main Blog Content -->
  <div class="col-lg-8">
    <!-- Featured Post -->
    <div class="blog-card mb-5">
      <img src="images/fragile.jpg" 
           class="blog-card-img" alt="Packaging fragile items">
      <div class="blog-card-body">
        <span class="blog-tag">Packaging</span>
        <span class="blog-tag">Tips</span>
        <h2 class="blog-card-title"><a href="blog-post-1.php">How to Pack Fragile Items Safely</a></h2>
        <span class="blog-date"><i class="bi bi-calendar me-1"></i> 12 Aug 2025</span>
        <p class="card-text">Protect your fragile shipments using the right materials, padding, and labeling techniques. Learn professional packaging methods to ensure your items arrive safely.</p>
        <a href="blog-post-1.php" class="btn btn-outline-primary">Read More</a>
      </div>
    </div>

    <!-- Regular Posts -->
    <div class="blog-card mb-4">
      <img src="images/post1_2nd.png" 
           class="blog-card-img" alt="Domestic vs International shipping">
      <div class="blog-card-body">
        <span class="blog-tag">Shipping</span>
        <span class="blog-tag">Guide</span>
        <h2 class="blog-card-title"><a href="blog-post-2.php">Domestic vs. International: Choosing the Right Service</a></h2>
        <span class="blog-date"><i class="bi bi-calendar me-1"></i> 10 Aug 2025</span>
        <p class="card-text">Compare costs, timelines, and documentation to pick the best shipping option for your needs. Understand the key differences between domestic and international shipping.</p>
        <a href="blog-post-2.php" class="btn btn-outline-primary">Read More</a>
      </div>
    </div>

    <!-- Additional Blog Post -->
    <div class="blog-card mb-4">
      <img src="images/post3.png" 
           class="blog-card-img" alt="Tracking package">
      <div class="blog-card-body">
        <span class="blog-tag">Technology</span>
        <span class="blog-tag">Tips</span>
        <h2 class="blog-card-title"><a href="blog-post-3.php">How to Make the Most of Our Tracking System</a></h2>
        <span class="blog-date"><i class="bi bi-calendar me-1"></i> 5 Aug 2025</span>
        <p class="card-text">Learn how to effectively use our real-time tracking features to monitor your shipments, set up notifications, and ensure peace of mind throughout the delivery process.</p>
        <a href="blog-post-3.php" class="btn btn-outline-primary">Read More</a>
      </div>
    </div>

    <!-- Pagination -->
    <nav aria-label="Blog pagination">
      <ul class="pagination justify-content-center">
        <li class="page-item disabled">
          <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
        </li>
        <li class="page-item active" aria-current="page">
          <a class="page-link" href="#">1</a>
        </li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item">
          <a class="page-link" href="#">Next</a>
        </li>
      </ul>
    </nav>
  </div>

  <!-- Sidebar -->
  <div class="col-lg-4">
    <!-- Search Widget -->
    <div class="sidebar-widget mb-4">
      <h3 class="sidebar-title">Search</h3>
      <div class="input-group">
        <input type="text" class="form-control" placeholder="Search articles...">
        <button class="btn btn-primary" type="button"><i class="bi bi-search"></i></button>
      </div>
    </div>

    <!-- Categories Widget -->
    <div class="sidebar-widget mb-4">
      <h3 class="sidebar-title">Categories</h3>
      <ul class="categories-list">
        <li><a href="#">Packaging Tips <span>8</span></a></li>
        <li><a href="#">Shipping Guides <span>12</span></a></li>
        <li><a href="#">Industry News <span>5</span></a></li>
        <li><a href="#">Company Updates <span>7</span></a></li>
        <li><a href="#">E-commerce <span>9</span></a></li>
      </ul>
    </div>

    <!-- Recent Posts Widget -->
    <div class="sidebar-widget mb-4">
      <h3 class="sidebar-title">Recent Posts</h3>
      <div class="mb-3">
        <a href="#" class="text-dark text-decoration-none">How to Reduce Shipping Costs for Your Business</a>
        <div class="text-muted small">Aug 8, 2025</div>
      </div>
      <div class="mb-3">
        <a href="#" class="text-dark text-decoration-none">Understanding Customs Documentation</a>
        <div class="text-muted small">Aug 3, 2025</div>
      </div>
      <div class="mb-3">
        <a href="#" class="text-dark text-decoration-none">The Future of Logistics in Pakistan</a>
        <div class="text-muted small">Jul 28, 2025</div>
      </div>
    </div>

    <!-- Newsletter Widget -->
    <div class="sidebar-widget">
      <h3 class="sidebar-title">Newsletter</h3>
      <p class="small">Subscribe to get updates on new articles and shipping tips.</p>
      <form class="newsletter-form">
        <input type="email" class="form-control" placeholder="Your email address">
        <button class="btn btn-primary" type="submit">Subscribe</button>
      </form>
    </div>
  </div>
</div>

</div>
</main>

<?php include 'includes2/footer.php'?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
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