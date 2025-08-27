<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

// Generate random consignment number for demo
$random_consignment = 'CN' . strtoupper(bin2hex(random_bytes(6)));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | <?php echo htmlspecialchars($_SESSION['name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #7c3aed;
            --primary-light: #8b5cf6;
            --secondary: #ec4899;
            --dark: #0f172a;
            --darker: #020617;
            --light: #f8fafc;
            --lighter: rgba(255, 255, 255, 0.9);
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* background: linear-gradient(to bottom right, var(--darker), var(--dark)); */
            color: var(--light);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.6;
            background-color: #697992ff;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
        }

        /* Animated Background Elements */
        .bg-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-element {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.15;
        }

        .bg-1 {
            width: 600px;
            height: 600px;
            background: var(--primary);
            top: -200px;
            left: -200px;
            animation: float 12s infinite ease-in-out;
        }

        .bg-2 {
            width: 400px;
            height: 400px;
            background: var(--secondary);
            bottom: -100px;
            right: -100px;
            animation: float 8s infinite ease-in-out reverse;
        }
        .ftr {
             color: white !important;
            font-size: 15px;
}
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, 30px); }
        }

        /* Header Styles */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-top: 1rem;
        }

        .user-info h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(to right, var(--lighter), var(--light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        .user-info p {
            color: var(--light);
            opacity: 0.8;
            font-size: 1rem;
            font-weight: 400;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 2rem;
            background: linear-gradient(to right, var(--secondary), #db2777);
            color: white;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(236, 72, 153, 0.3);
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(236, 72, 153, 0.4);
        }

        /* Main Content Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Glass Card Styles */
        .glass-card {
           background: linear-gradient(to bottom right, var(--darker), var(--dark));
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            padding: 2.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .glass-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.1) 0%, transparent 70%);
            z-index: -1;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Card Header */
        .card-header {
            margin-bottom: 2rem;
            position: relative;
        }

        .card-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            color: var(--lighter);
        }

        .card-header h2 i {
            font-size: 1.8rem;
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-header p {
            color: var(--light);
            opacity: 0.7;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Form Elements */
        .tracking-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .input-group {
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 1.25rem 1.75rem;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: var(--lighter);
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(15, 23, 42, 0.8);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.3);
        }

        .input-group input::placeholder {
            color: var(--light);
            opacity: 0.5;
        }

        .submit-btn {
            padding: 1.25rem 2.5rem;
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(124, 58, 237, 0.4);
            background: linear-gradient(to right, var(--primary-light), var(--primary));
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .stat-card {
            padding: 1.5rem;
            border-radius: 16px;
            background: linear-gradient(to bottom right, rgba(124, 58, 237, 0.1), rgba(8, 145, 178, 0.1));
            border: 1px solid var(--glass-border);
        }

        .stat-card h3 {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--light);
            opacity: 0.8;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stat-card h3 i {
            font-size: 1rem;
        }

        .stat-card p {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(to right, var(--light), var(--lighter));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Footer */
        footer {
            margin-top: 5rem;
            text-align: center;
            color: var(--light);
            opacity: 0.6;
            font-size: 0.85rem;
            padding: 2rem 0;
            border-top: 1px solid var(--glass-border);
        }

        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .container {
                padding: 1.5rem;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
            }
            
            .glass-card {
                padding: 1.75rem;
            }
            
            .user-info h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background Elements -->
    <div class="bg-elements">
        <div class="bg-element bg-1"></div>
        <div class="bg-element bg-2"></div>
    </div>

    <div class="container">
        <header>
            <div class="user-info">
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
                <p>User Dashboard | <?php echo date('F j, Y'); ?></p>
            </div>
            <a href="../logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </header>
        
        <main>
            <div class="dashboard-grid">
                <div class="glass-card">
                    <div class="card-header">
                        <h2><i class="fas fa-shipping-fast"></i> Track Shipment</h2>
                        <p>Enter your consignment number to view real-time shipping status and updates</p>
                    </div>
                    
                    <form method="GET" action="track.php" class="tracking-form">
                        <div class="input-group">
                            <input type="text" name="consignment_no" placeholder="<?php echo $random_consignment; ?>" required>
                        </div>
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-search-location"></i> Track Now
                        </button>
                    </form>
                </div>

                <div class="glass-card">
                    <div class="card-header">
                        <h2><i class="fas fa-chart-line"></i> Shipping Analytics</h2>
                        <p>Your recent shipping activity and performance metrics</p>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3><i class="fas fa-box-open"></i> Total Shipments</h3>
                            <p>24</p>
                        </div>
                        <div class="stat-card">
                            <h3><i class="fas fa-check-circle"></i> Delivered</h3>
                            <p>18</p>
                        </div>
                        <div class="stat-card">
                            <h3><i class="fas fa-truck"></i> In Transit</h3>
                            <p>5</p>
                        </div>
                        <div class="stat-card">
                            <h3><i class="fas fa-clock"></i> Pending</h3>
                            <p>1</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <footer>
             <div class="ftr">&copy; <span id="year"></span>Quick Courier. All rights reserved.</div>
            
        </div>
        </footer>
    </div>
</body>
</html>