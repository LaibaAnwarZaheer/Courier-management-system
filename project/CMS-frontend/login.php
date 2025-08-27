<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login · QuickCourier</title>
  <meta name="description" content="Reliable courier services in Pakistan with real-time tracking.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-brand fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand brand-pill d-flex align-items-center" href="index.php" aria-label="QuickCourier">
      <span class="brand-pill-bg" aria-hidden="true"></span>
      <svg class="brand-mark" viewBox="0 0 64 64" width="28" height="28" role="img" aria-hidden="true">
        <circle cx="28" cy="32" r="12" fill="none" stroke="#ffffff" stroke-width="5"></circle>
        <path d="M36 40 L48 52" stroke="var(--gold)" stroke-width="5" stroke-linecap="round"></path>
        <path d="M48 52 l-6 -2 l2 -6 z" fill="var(--gold)"></path>
      </svg>
      <span class="brand-text ms-2">QuickCourier</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
      aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav mx-lg-auto my-2 my-lg-0 gap-lg-1 align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="track.php">Track</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
      <div class="auth-cta d-lg-flex ms-lg-2 gap-2 my-2 my-lg-0">
        <a class="btn btn-outline-light btn-sm px-3" href="../index.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
        <a class="btn btn-gold btn-sm px-3" href="../user/register.php"><i class="bi bi-person-plus"></i> Register</a>
      </div>
    </div>
  </div>
</nav>

<main class="site-content">
<div class="container py-4">

<h2>Login</h2>
<div id="login-alert" class="alert alert-info d-none"></div>
<form id="login-form" class="row g-3" autocomplete="on">
  <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" required></div>
  <div class="col-12 d-flex align-items-center justify-content-between">
    <div class="form-check"><input class="form-check-input" type="checkbox" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
    <a href="#" class="small">Forgot password?</a>
  </div>
  <div class="col-12">
    <button class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Login</button>
    <a class="btn btn-outline-dark ms-2" href="registerphp"><i class="bi bi-person-plus"></i> Register</a>
  </div>
</form>
<!-- <p class="text-muted small mt-3">Demo only: no backend is connected.</p> -->
</div>
</main>
<footer class="bg-brand text-light py-4 mt-auto">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>&copy; <span id="year"></span> QuickCourier</div>
    <div class="small">
      <a class="link-light me-3" href="terms.php">Terms</a>
      <a class="link-light me-3" href="privacy.php">Privacy</a>
      <a class="link-light" href="contact.php#quote">Get a Quote</a>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>