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
</style>
<nav class="navbar navbar-expand-lg navbar-dark bg-brand fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand brand-pill d-flex align-items-center" href="http://localhost/2ndsemesterproject/CMS-frontend/index.php" aria-label="QuickKar">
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
                <li class="nav-item"><a class="nav-link active" href="http://localhost/2ndsemesterproject/CMS-frontend/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/2ndsemesterproject/CMS-frontend/blog.php">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/2ndsemesterproject/CMS-frontend/services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/2ndsemesterproject/CMS-frontend/cities.php">Cities</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/2ndsemesterproject/CMS-frontend/about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/2ndsemesterproject/CMS-frontend/contact.php">Contact</a></li>
            </ul>
            <div class="auth-cta d-lg-flex ms-lg-2 gap-2 my-2 my-lg-0">
                <a class="btn btn-outline-light " href="http://localhost/2ndsemesterproject/index.php"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
                <a class="btn btn-accent " href="http://localhost/2ndsemesterproject/user/register.php"><i class="bi bi-person-plus me-1"></i> Register</a>
            </div>
        </div>
    </div>
</nav>
