<?php 
include_once 'config.php'; 
include_once 'conn.php';
$conn = connect();

// Fetch 3 featured ships for home page with routes, timings and prices (only those with future/active schedules)
$query = "SELECT b.*, 
                 GROUP_CONCAT(DISTINCT CONCAT(r.start, ' - ', r.stop) SEPARATOR ' | ') as routes,
                 GROUP_CONCAT(DISTINCT s.time SEPARATOR ' | ') as timings,
                 MIN(s.first_fee) as first_price,
                 MIN(s.second_fee) as second_price
          FROM boat b
          INNER JOIN schedule s ON b.id = s.boat_id
          INNER JOIN route r ON s.route_id = r.id
          WHERE STR_TO_DATE(s.date, '%d-%m-%Y') >= CURDATE()
          GROUP BY b.id
          LIMIT 3";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Ship Reservation System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #a855f7;
            --accent: #06b6d4;
            --dark: #0f172a;
            --light: #f8fafc;
            --white: #ffffff;
            --glass: rgba(255, 255, 255, 0.7);
            --glass-dark: rgba(15, 23, 42, 0.8);
            --gradient-premium: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --gradient-glow: linear-gradient(135deg, #6366f1 0%, #06b6d4 100%);
            --shadow-premium: 0 20px 40px rgba(99, 102, 241, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            background-color: #fcfcfd;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 100px;
        }

        .navbar.scrolled {
            top: 10px;
            width: 95%;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            padding: 12px 40px;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: color 0.3s;
        }
        
        .navbar.scrolled .logo {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 35px;
            list-style: none;
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            position: relative;
            opacity: 0.9;
        }

        .nav-links a:hover {
            opacity: 1;
            color: var(--accent);
        }

        .navbar.scrolled .nav-links a {
            color: #475569;
        }
        
        .navbar.scrolled .nav-links a:hover {
            color: var(--primary);
        }

        .btn-nav {
            padding: 10px 28px;
            border-radius: 50px;
            background: var(--white);
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
        }

        .btn-nav:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.4);
        }
        
        .navbar.scrolled .btn-nav {
            background: var(--gradient-premium);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        /* Mobile Menu Toggle */
        .mobile-toggle {
            display: none;
            color: var(--white);
            font-size: 24px;
            cursor: pointer;
        }
        .navbar.scrolled .mobile-toggle {
            color: var(--dark);
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            width: 100%;
            background: linear-gradient(rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.4)), url('images/hero_bg.png');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 150px;
            background: linear-gradient(to top, #fcfcfd, transparent);
        }

        .hero-content {
            max-width: 900px;
            z-index: 10;
        }

        .hero h1 {
            font-size: clamp(40px, 8vw, 72px);
            font-weight: 800;
            margin-bottom: 25px;
            line-height: 1.1;
            letter-spacing: -2px;
            animation: floatingText 3s ease-in-out infinite;
        }
        
        @keyframes floatingText {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero h1 span {
            background: linear-gradient(to right, #22d3ee, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: clamp(16px, 2vw, 20px);
            margin-bottom: 45px;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .hero-btns {
            display: flex;
            justify-content: center;
            gap: 25px;
        }

        .btn {
            padding: 16px 45px;
            border-radius: 100px;
            font-weight: 700;
            text-decoration: none;
            font-size: 16px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: var(--gradient-premium);
            color: var(--white);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.6);
            letter-spacing: 0.5px;
        }
        
        .btn-outline {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            color: var(--white);
        }
        
        .btn-outline:hover {
            background: var(--white);
            color: var(--primary);
            transform: translateY(-5px);
        }

        /* Section Styling */
        section {
            padding: 120px 5%;
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-header h2 {
            font-size: clamp(30px, 5vw, 42px);
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 20px;
            letter-spacing: -1px;
        }
        
        .section-header h2 span {
            color: var(--primary);
        }

        .section-header p {
            color: #64748b;
            max-width: 600px;
            margin: 0 auto;
            font-size: 18px;
        }

        /* About Section */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        
        .about-img-container {
            position: relative;
            z-index: 1;
        }

        .about-img-container::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            width: 100%;
            height: 100%;
            border: 2px solid var(--primary);
            border-radius: 30px;
            z-index: -1;
            transition: all 0.5s;
        }

        .about-img-container:hover::before {
            transform: translate(10px, 10px);
        }

        .about-img {
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .about-img img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.2, 1, 0.3, 1);
        }
        
        .about-img-container:hover img {
            transform: scale(1.1);
        }
        
        .about-text h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--dark);
            line-height: 1.3;
        }
        
        .about-text p {
            margin-bottom: 25px;
            line-height: 1.8;
            color: #475569;
            font-size: 17px;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-top: 40px;
        }
        
        .feature {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px;
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.03);
            transition: all 0.3s;
        }
        
        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.1);
        }

        .feature i {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1));
            color: var(--primary);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .feature span {
            font-weight: 700;
            font-size: 15px;
            color: #334155;
        }

        /* Portals Section */
        .portals {
            background-color: #f8fafc;
            padding-bottom: 200px;
        }

        .portal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }

        .portal-card {
            background: var(--white);
            border-radius: 35px;
            padding: 50px 40px;
            text-align: center;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0,0,0,0.03);
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            position: relative;
            z-index: 1;
        }
        
        .portal-card:hover {
            transform: translateY(-15px);
            background: var(--gradient-premium);
            box-shadow: 0 30px 60px rgba(99, 102, 241, 0.25);
        }
        
        .portal-card .icon-box {
            width: 100px;
            height: 100px;
            background: #f1f5f9;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            color: var(--primary);
            margin: 0 auto 35px;
            transition: all 0.5s;
        }
        
        .portal-card:hover .icon-box {
            background: rgba(255,255,255,0.2);
            color: var(--white);
            transform: rotateY(180deg);
        }

        .portal-card h3 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--dark);
            transition: all 0.5s;
        }

        .portal-card:hover h3 {
            color: var(--white);
        }

        .portal-card p {
            color: #64748b;
            margin-bottom: 40px;
            line-height: 1.7;
            font-size: 16px;
            transition: all 0.5s;
        }

        .portal-card:hover p {
            color: rgba(255,255,255,0.9);
        }

        .btn-portal {
            padding: 14px 35px;
            border-radius: 100px;
            background: #f1f5f9;
            color: var(--dark);
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
            transition: all 0.5s;
        }

        .portal-card:hover .btn-portal {
            background: var(--white);
            color: var(--primary);
            transform: scale(1.05);
        }

        /* Ships Section */
        .ships-section {
            background: #ffffff;
            z-index: 2;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 40px;
        }

        .ship-card {
            background: var(--white);
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f1f5f9;
        }

        .ship-card:hover {
            transform: translateY(-20px) scale(1.02);
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .ship-img-box {
            height: 260px;
            width: 100%;
            position: relative;
        }

        .ship-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1s;
        }

        .ship-card:hover .ship-img-box img {
            transform: scale(1.15);
        }

        .price-tag {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--gradient-premium);
            color: white;
            padding: 8px 20px;
            border-radius: 100px;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .ship-info-body {
            padding: 35px;
        }

        .ship-card h3 {
            font-size: 28px;
            font-weight: 900;
            color: var(--dark);
            margin-bottom: 25px;
            letter-spacing: -1px;
        }

        .info-list {
            margin-bottom: 30px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            color: #64748b;
            font-size: 15px;
            font-weight: 500;
        }

        .info-item i {
            color: var(--primary);
            font-size: 18px;
            width: 24px;
        }

        .price-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 35px;
        }

        .price-box {
            background: #f8fafc;
            padding: 15px;
            border-radius: 25px;
            text-align: center;
            border: 1px solid #f1f5f9;
            transition: all 0.3s;
        }

        .ship-card:hover .price-box {
            background: #f1f5f9;
            border-color: var(--primary);
        }

        .price-box .label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 5px;
            display: block;
        }

        .price-box .amount {
            font-size: 22px;
            font-weight: 900;
            color: var(--dark);
        }

        .btn-book {
            width: 100%;
            padding: 20px;
            background: var(--gradient-premium);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 800;
            font-size: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        .btn-book:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.4);
            letter-spacing: 1px;
        }

        /* Wave Separator */
        .wave-container {
            position: absolute;
            width: 100%;
            bottom: -5px;
            left: 0;
            line-height: 0;
            z-index: 5;
        }

        .wave-container svg {
            width: 100%;
            height: 100px;
            fill: #ffffff;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 100px 5% 40px;
            position: relative;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 60px;
            margin-bottom: 60px;
        }
        
        .footer-col h4 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--white);
        }
        
        .footer-col p {
            color: #94a3b8;
            line-height: 1.8;
            font-size: 16px;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 15px;
        }
        
        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 16px;
        }
        
        .footer-links a:hover {
            color: var(--accent);
            padding-left: 8px;
        }
        
        .social-box {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .social-icon {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .social-icon:hover {
            background: var(--gradient-premium);
            border-color: transparent;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: #64748b;
            font-size: 15px;
        }

        /* Mobile Responsive */
        @media (max-width: 992px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
            .navbar {
                padding: 15px 25px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                top: 0;
                width: 100%;
                border-radius: 0;
                padding: 15px 20px;
            }
            .nav-links {
                display: none;
            }
            .mobile-toggle {
                display: block;
            }
            .about-content {
                grid-template-columns: 1fr;
                gap: 50px;
            }
            .hero h1 {
                font-size: 42px;
            }
            .hero-btns {
                flex-direction: column;
                padding: 0 40px;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <a href="#" class="logo">
            <i class="fa fa-ship"></i>
            <span>ShipReserve</span>
        </a>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="ships.php">Ships</a></li>
            <li><a href="#portals">Services</a></li>
            <li><a href="pro/superadmin/login.php">Admin</a></li>
        </ul>
        <div class="nav-actions">
            <a href="pro/signin.php" class="btn-nav">Book Now</a>
        </div>
        <div class="mobile-toggle">
            <i class="fa fa-bars"></i>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content" data-aos="zoom-out" data-aos-duration="1500">
            <h1>Online Ship <br><span>Reservation Platform</span></h1>
            <p>Experience the epitome of luxury and comfort on the open sea. Your journey to unforgettable memories starts with a single click.</p>
            <div class="hero-btns">
                <a href="pro/signin.php" class="btn btn-primary">
                    Start Your Bookings <i class="fa fa-chevron-right" style="font-size: 12px;"></i>
                </a>
                <a href="#about" class="btn btn-outline">Explore More</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2>Our <span>Legacy</span></h2>
                <p>Redefining maritime travel since 2010. We bring you the world's most sophisticated ship reservation platform.</p>
            </div>
            
            <div class="about-content">
                <div class="about-img-container" data-aos="fade-right">
                    <div class="about-img">
                        <img src="images/boat.jpg" alt="Luxury Ship">
                    </div>
                </div>
                <div class="about-text" data-aos="fade-left">
                    <h3>Where Luxury Meets the Infinite Sea</h3>
                    <p>We are dedicated to providing an unparalleled travel experience. Our fleet combines cutting-edge technology with timeless elegance, ensuring every journey is as smooth as it is memorable.</p>
                    
                    <div class="features">
                        <div class="feature">
                            <i class="fa fa-crown"></i>
                            <span>First Class Experience</span>
                        </div>
                        <div class="feature">
                            <i class="fa fa-anchor"></i>
                            <span>Trusted Fleet</span>
                        </div>
                        <div class="feature">
                            <i class="fa fa-shield-halved"></i>
                            <span>Certified Safety</span>
                        </div>
                        <div class="feature">
                            <i class="fa fa-map-location-dot"></i>
                            <span>Global Routes</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portals / Services Section -->
    <section id="portals" class="portals">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2>Portal <span>Gateway</span></h2>
                <p>Whether you're looking to sail or manage a fleet, our specialized portals offer the tools you need.</p>
            </div>
            
            <div class="portal-grid">
                <div class="portal-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-box">
                        <i class="fa fa-user-tie"></i>
                    </div>
                    <h3>Travelers</h3>
                    <p>Book luxury suites, track your voyage in real-time, and manage your travel history with ease through our passenger portal.</p>
                    <a href="pro/signin.php" class="btn-portal">Enter Portal</a>
                </div>
                
                <div class="portal-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-box">
                        <i class="fa fa-ship"></i>
                    </div>
                    <h3>Owners</h3>
                    <p>Command your fleet with data-driven insights. Manage schedules, occupancy, and revenue through our fleet management system.</p>
                    <a href="pro/owner-login.php" class="btn-portal">Enter Portal</a>
                </div>

                <div class="portal-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon-box">
                        <i class="fa fa-user-shield"></i>
                    </div>
                    <h3>Security</h3>
                    <p>Administrative control center for platform security, user verification, and global operations management.</p>
                    <a href="pro/superadmin/login.php" class="btn-portal">Enter Portal</a>
                </div>
            </div>
        </div>

        <div class="wave-container">
            <svg viewBox="0 0 1440 120" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 30L60 40C120 50 240 70 360 81.7C480 93 600 97 720 86.7C840 77 960 53 1080 43.3C1200 33 1320 37 1380 38.3L1440 40V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0V30Z"></path>
            </svg>
        </div>
    </section>

    <!-- Ships Section -->
    <section id="ships" class="ships-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2>The <span>Fleet</span></h2>
                <p>Discover our curated selection of ultra-luxury vessels currently available for booking.</p>
            </div>
            
            <div class="gallery-grid">
                <?php 
                if ($result && $result->num_rows > 0) {
                    $delay = 0;
                    while($row = $result->fetch_assoc()) {
                        $routes = $row['routes'] ?: 'Private Charters';
                        $timings = $row['timings'] ?: '24/7 Availability';
                        $fPrice = $row['first_price'] ? '₹' . number_format($row['first_price']) : 'N/A';
                        $sPrice = $row['second_price'] ? '₹' . number_format($row['second_price']) : 'N/A';
                        ?>
                        <div class="ship-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                            <?php 
                            $images = json_decode($row['images'], true) ?: [];
                            $firstImg = !empty($images) ? $images[0] : 'https://images.unsplash.com/photo-1712561854810-631421883c24?q=80&w=800&auto=format&fit=crop';
                            ?>
                            <div class="ship-img-box">
                                <img src="<?php echo $firstImg; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                                <div class="price-tag">Starting from <?php echo $sPrice; ?></div>
                            </div>
                            <div class="ship-info-body">
                                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                
                                <div class="info-list">
                                    <div class="info-item">
                                        <i class="fa fa-map-marked-alt"></i>
                                        <span><?php echo strlen($routes) > 35 ? substr($routes, 0, 35) . '...' : $routes; ?></span>
                                    </div>
    
                                    <div class="info-item">
                                        <i class="fa fa-clock-rotate-left"></i>
                                        <span><?php echo strlen($timings) > 35 ? substr($timings, 0, 35) . '...' : $timings; ?></span>
                                    </div>
                                </div>

                                <div class="price-grid">
                                    <div class="price-box">
                                        <span class="label">First Class</span>
                                        <div class="amount"><?php echo $fPrice; ?></div>
                                    </div>
                                    <div class="price-box">
                                        <span class="label">Second Class</span>
                                        <div class="amount"><?php echo $sPrice; ?></div>
                                    </div>
                                </div>

                                <a href="pro/signin.php" class="btn-book">
                                    Reserve Seat <i class="fa fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <?php
                        $delay += 100;
                    }
                } else {
                    ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                        <i class="fa fa-ship-slash" style="font-size: 50px; color: #cbd5e1; margin-bottom: 20px;"></i>
                        <h3 style="color: #64748b;">No Ships Available</h3>
                        <p style="color: #94a3b8;">Our elite fleet is currently on voyage. Please check back shortly.</p>
                    </div>
                    <?php
                }
                ?>
            </div>

            <div style="text-align: center; margin-top: 60px;" data-aos="fade-up">
                <a href="ships.php" class="btn btn-primary">Discover Full Fleet</a>
            </div>
        </div>
    </section>

    <!-- Safety & Security Section -->
    <section id="safety" style="background: var(--dark); color: white; overflow: hidden;">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 style="color: white;">Safety <span>Always</span> First</h2>
                <p style="color: #94a3b8;">Your peace of mind is our highest priority. We adhere to the strictest international maritime safety standards.</p>
            </div>
            
            <div class="portal-grid">
                <div class="feature-minimal" data-aos="fade-up" data-aos-delay="100" style="text-align: center; padding: 30px;">
                    <i class="fa fa-file-shield" style="font-size: 40px; color: var(--accent); margin-bottom: 20px;"></i>
                    <h4 style="font-size: 20px; margin-bottom: 10px;">Fully Insured</h4>
                    <p style="color: #94a3b8; font-size: 14px;">Every voyage and passenger is covered by comprehensive global maritime insurance.</p>
                </div>
                <div class="feature-minimal" data-aos="fade-up" data-aos-delay="200" style="text-align: center; padding: 30px;">
                    <i class="fa fa-user-shield" style="font-size: 40px; color: var(--accent); margin-bottom: 20px;"></i>
                    <h4 style="font-size: 20px; margin-bottom: 10px;">Expert Crew</h4>
                    <p style="color: #94a3b8; font-size: 14px;">Our captains and crew members undergo rigorous international safety certification.</p>
                </div>
                <div class="feature-minimal" data-aos="fade-up" data-aos-delay="300" style="text-align: center; padding: 30px;">
                    <i class="fa fa-satellite" style="font-size: 40px; color: var(--accent); margin-bottom: 20px;"></i>
                    <h4 style="font-size: 20px; margin-bottom: 10px;">Real-time Tracking</h4>
                    <p style="color: #94a3b8; font-size: 14px;">Advanced GPS and satellite communication systems monitor every ship 24/7.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <a href="#" class="logo" style="margin-bottom: 25px; color: white;">
                    <i class="fa fa-ship"></i> <span>ShipReserve</span>
                </a>
                <p>The global leader in luxury maritime reservations. Connecting discerning travelers with the world's most exquisite shipping experiences.</p>
                <div class="social-box">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Discovery</h4>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">Our Story</a></li>
                    <li><a href="ships.php">Fleet View</a></li>
                    <li><a href="pro/signin.php">Bookings</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Access</h4>
                <ul class="footer-links">
                    <li><a href="pro/signin.php">Passenger Login</a></li>
                    <li><a href="pro/owner-login.php">Owner Login</a></li>
                    <li><a href="pro/superadmin/login.php">Super Administrator</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Concierge</h4>
                <p style="margin-bottom: 15px;"><i class="fa fa-map-marker-alt" style="margin-right: 10px; color: var(--accent);"></i> 123 Harbor Front, Ocean City</p>
                <p style="margin-bottom: 15px;"><i class="fa fa-phone" style="margin-right: 10px; color: var(--accent);"></i> +1 234 567 8900</p>
                <p><i class="fa fa-envelope" style="margin-right: 10px; color: var(--accent);"></i> vip@shipreserve.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Online Ship Reservation System. Crafting Modern Maritime Experiences.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Init AOS Animation
        AOS.init({
            duration: 1200,
            once: true,
            offset: 100
        });

        // Navbar Scroll Effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 80) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile Menu Toggle Logic
        const mobileToggle = document.querySelector('.mobile-toggle');
        const navLinks = document.querySelector('.nav-links');
        
        mobileToggle.addEventListener('click', () => {
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
            if (navLinks.style.display === 'flex') {
                navLinks.style.flexDirection = 'column';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '100%';
                navLinks.style.left = '0';
                navLinks.style.width = '100%';
                navLinks.style.background = 'white';
                navLinks.style.padding = '30px';
                navLinks.style.borderRadius = '0 0 30px 30px';
                navLinks.style.boxShadow = '0 20px 40px rgba(0,0,0,0.1)';
            }
        });
    </script>
</body>
</html>