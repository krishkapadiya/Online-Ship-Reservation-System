<?php 
include_once 'config.php'; 
include_once 'conn.php';
$conn = connect();

// Handle Search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Fetch ships with their unique routes, timings and lowest prices (only those with active routes)
$query = "SELECT b.*, 
                 GROUP_CONCAT(DISTINCT CONCAT(r.start, ' - ', r.stop) SEPARATOR ' | ') as routes,
                 GROUP_CONCAT(DISTINCT s.time SEPARATOR ' | ') as timings,
                 MIN(s.first_fee) as first_price,
                 MIN(s.second_fee) as second_price
          FROM boat b
          INNER JOIN schedule s ON b.id = s.boat_id
          INNER JOIN route r ON s.route_id = r.id
          WHERE STR_TO_DATE(s.date, '%d-%m-%Y') >= CURDATE()";

if (!empty($search)) {
    $query .= " GROUP BY b.id HAVING b.name LIKE '%$search%' OR routes LIKE '%$search%'";
} else {
    $query .= " GROUP BY b.id";
}

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Ships | Online Ship Reservation</title>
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
            --gradient-premium: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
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
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .navbar:not(.scrolled) .logo {
            color: var(--white);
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
        }

        .navbar.scrolled .nav-links a {
            color: #475569;
        }

        .btn-nav {
            padding: 10px 28px;
            border-radius: 50px;
            background: var(--gradient-premium);
            color: var(--white);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
        }

        .mobile-toggle {
            display: none;
            color: var(--white);
            font-size: 24px;
            cursor: pointer;
        }
        .navbar.scrolled .mobile-toggle {
            color: var(--dark);
        }

        /* Gallery Hero */
        .gallery-hero {
            padding: 180px 5% 100px;
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.4)), url('images/hero_bg.png');
            background-size: cover;
            background-position: center;
            color: var(--white);
            text-align: center;
            position: relative;
        }

        .gallery-hero h1 {
            font-size: clamp(35px, 6vw, 56px);
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -2px;
        }

        .gallery-hero p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 40px;
        }

        /* Search Section Styles */
        .search-container {
            max-width: 700px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 10px;
            border-radius: 100px;
            display: flex;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .search-container input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 15px 30px;
            font-family: inherit;
            font-size: 16px;
            outline: none;
            color: white;
        }
        
        .search-container input::placeholder {
            color: rgba(255,255,255,0.6);
        }

        .search-container button {
            background: var(--white);
            color: var(--primary);
            border: none;
            padding: 15px 40px;
            border-radius: 100px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s;
        }

        .search-container button:hover {
            transform: scale(1.05);
            background: var(--accent);
            color: white;
        }

        /* Gallery Section */
        .gallery-container {
            padding: 100px 5%;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 40px;
        }

        .gallery-item {
            background: var(--white);
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
        }

        .gallery-item:hover {
            transform: translateY(-20px);
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .gallery-img-container {
            position: relative;
            height: 280px;
            overflow: hidden;
            cursor: pointer;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1s;
        }

        .gallery-item:hover img {
            transform: scale(1.15);
        }

        .price-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--gradient-premium);
            color: white;
            padding: 8px 20px;
            border-radius: 100px;
            font-weight: 800;
            font-size: 13px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .gallery-content {
            padding: 35px;
        }

        .gallery-content h3 {
            font-size: 28px;
            color: var(--dark);
            margin-bottom: 25px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .route-info {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 15px;
            color: #64748b;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .route-info i {
            color: var(--primary);
            font-size: 18px;
            width: 24px;
        }

        .price-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 30px 0;
        }

        .price-card {
            background: #f8fafc;
            padding: 15px;
            border-radius: 25px;
            text-align: center;
            border: 1px solid #f1f5f9;
            transition: all 0.3s;
        }

        .gallery-item:hover .price-card {
            background: #f1f5f9;
            border-color: var(--primary);
        }

        .price-card p {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            color: #94a3b8;
            margin-bottom: 5px;
        }

        .price-card span {
            font-size: 22px;
            font-weight: 900;
            color: var(--dark);
        }

        .btn-gallery {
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

        .btn-gallery:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.4);
            letter-spacing: 1px;
        }

        /* Lightbox */
        #lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.98);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            backdrop-filter: blur(20px);
        }

        #lightbox-content {
            position: relative;
            max-width: 90%;
            max-height: 85%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        #lightbox img {
            max-width: 100%;
            max-height: 80vh;
            border-radius: 30px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5);
        }

        .close-lightbox {
            position: absolute;
            top: -60px;
            right: 0;
            color: var(--white);
            font-size: 40px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        #prev-btn, #next-btn {
            background: rgba(255,255,255,0.1);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        #prev-btn:hover, #next-btn:hover {
            background: var(--primary);
            transform: scale(1.1);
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
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s;
        }
        
        .social-icon:hover {
            background: var(--gradient-premium);
            transform: translateY(-5px);
        }

        @media (max-width: 992px) {
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .navbar { padding: 15px 25px; }
        }

        @media (max-width: 768px) {
            .navbar { top: 0; width: 100%; border-radius: 0; }
            .nav-links { display: none; }
            .mobile-toggle { display: block; }
            .gallery-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            #prev-btn, #next-btn { display: none !important; }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <a href="index.php" class="logo">
            <i class="fa fa-ship"></i>
            <span>ShipReserve</span>
        </a>
        <ul class="nav-links">
            <li><a href="index.php#home">Home</a></li>
            <li><a href="index.php#about">About</a></li>
            <li><a href="ships.php">Ships</a></li>
            <li><a href="index.php#portals">Services</a></li>
        </ul>
        <a href="pro/signin.php" class="btn-nav">Book Now</a>
        <div class="mobile-toggle">
            <i class="fa fa-bars"></i>
        </div>
    </nav>

    <!-- Gallery Hero -->
    <section class="gallery-hero">
        <div data-aos="zoom-out">
            <h1>Our Elite Fleet</h1>
            <p>Discover our diverse range of luxury vessels designed for every type of journey.</p>
            
            <form action="" method="GET" class="search-container">
                <input type="text" name="search" placeholder="Search by ship name or route..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">
                    <i class="fa fa-search"></i> Find Ships
                </button>
            </form>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="gallery-container">
        <div class="gallery-grid">
            <?php 
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $images = json_decode($row['images'], true) ?: [];
                    $firstImg = !empty($images) ? $images[0] : 'https://images.unsplash.com/photo-1712561854810-631421883c24?q=80&w=800&auto=format&fit=crop';
                    $routes = $row['routes'] ?: 'Private Charters';
                    $fPrice = $row['first_price'] ? '₹' . number_format($row['first_price']) : 'N/A';
                    $sPrice = $row['second_price'] ? '₹' . number_format($row['second_price']) : 'N/A';
                    ?>
                    <div class="gallery-item" data-aos="fade-up">
                        <div class="gallery-img-container" onclick='openLightbox(<?php echo json_encode($images); ?>, 0)'>
                            <img src="<?php echo $firstImg; ?>" alt="<?php echo $row['name']; ?>">
                            <?php if(count($images) > 1): ?>
                                <span class="price-badge"><i class="fa fa-camera" style="margin-right: 8px;"></i> <?php echo count($images); ?> Photos</span>
                            <?php endif; ?>
                        </div>
                        <div class="gallery-content">
                            <h3><?php echo $row['name']; ?></h3>
                            <div class="route-info" title="<?php echo $routes; ?>">
                                <i class="fa fa-map-marked-alt"></i>
                                <span><?php echo strlen($routes) > 40 ? substr($routes, 0, 40) . '...' : $routes; ?></span>
                            </div>
                            <?php $timings = $row['timings'] ?: '24/7 Availability'; ?>
                            <div class="route-info" title="<?php echo $timings; ?>" style="margin-top: -5px;">
                                <i class="fa fa-clock-rotate-left"></i>
                                <span><?php echo strlen($timings) > 40 ? substr($timings, 0, 40) . '...' : $timings; ?></span>
                            </div>
                            <div class="price-grid">
                                <div class="price-card">
                                    <p>First Class</p>
                                    <span><?php echo $fPrice; ?></span>
                                </div>
                                <div class="price-card">
                                    <p>Second Class</p>
                                    <span><?php echo $sPrice; ?></span>
                                </div>
                            </div>
                            <a href="pro/signin.php" class="btn-gallery">Reserve Now <i class="fa fa-arrow-right" style="margin-left: 10px;"></i></a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                $msg = !empty($search) ? "No ships found matching '" . htmlspecialchars($search) . "'" : "No ships available in the fleet yet.";
                echo "<div style='grid-column: 1/-1; text-align: center; padding: 100px 0; color: #64748b;'>
                        <i class='fa fa-ship-slash fa-5x mb-4' style='opacity: 0.1;'></i>
                        <h2 style='margin-bottom: 20px;'>$msg</h2>
                        " . (!empty($search) ? "<a href='ships.php' class='btn-gallery' style='max-width: 250px; margin: 0 auto;'>View Detailed Fleet</a>" : "") . "
                      </div>";
            }
            ?>
        </div>
    </section>

    <!-- Safety & Security Section -->
    <section id="safety" style="background: var(--dark); color: white; padding: 100px 5%; overflow: hidden;">
        <div class="container" style="max-width: 1200px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 80px;" data-aos="fade-up">
                <h2 style="font-size: 42px; font-weight: 800; margin-bottom: 20px;">Safety <span>Always</span> First</h2>
                <p style="color: #94a3b8; max-width: 600px; margin: 0 auto;">Your peace of mind is our highest priority. We adhere to the strictest international maritime safety standards.</p>
            </div>
            
            <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
                <div data-aos="fade-up" data-aos-delay="100" style="text-align: center; padding: 30px;">
                    <i class="fa fa-file-shield" style="font-size: 40px; color: var(--accent); margin-bottom: 20px;"></i>
                    <h4 style="font-size: 20px; margin-bottom: 10px;">Fully Insured</h4>
                    <p style="color: #94a3b8; font-size: 14px;">Every voyage and passenger is covered by comprehensive global maritime insurance through top-tier providers.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="200" style="text-align: center; padding: 30px;">
                    <i class="fa fa-user-shield" style="font-size: 40px; color: var(--accent); margin-bottom: 20px;"></i>
                    <h4 style="font-size: 20px; margin-bottom: 10px;">Expert Crew</h4>
                    <p style="color: #94a3b8; font-size: 14px;">Our captains and crew members undergo rigorous international safety certification and regular training sessions.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="300" style="text-align: center; padding: 30px;">
                    <i class="fa fa-satellite" style="font-size: 40px; color: var(--accent); margin-bottom: 20px;"></i>
                    <h4 style="font-size: 20px; margin-bottom: 10px;">Real-time Tracking</h4>
                    <p style="color: #94a3b8; font-size: 14px;">Advanced GPS and satellite communication systems monitor every ship 24/7 from our global operations center.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div id="lightbox">
        <div id="lightbox-content">
            <span class="close-lightbox" onclick="closeLightbox()">&times;</span>
            <img id="lightbox-img" src="" alt="Full size image">
            <div class="image-counter" id="img-counter" style="color: white; margin-top: 20px; background: rgba(255,255,255,0.1); padding: 5px 20px; border-radius: 100px;">1 / 1</div>
            
            <div style="position: absolute; width: 120%; left: -10%; top: 50%; transform: translateY(-50%); display: flex; justify-content: space-between;">
                <button id="prev-btn"><i class="fa fa-chevron-left"></i></button>
                <button id="next-btn"><i class="fa fa-chevron-right"></i></button>
            </div>
        </div>
    </div>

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
                    <li><a href="index.php#home">Home</a></li>
                    <li><a href="index.php#about">Our Story</a></li>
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
        <div style="text-align: center; padding-top: 40px; border-top: 1px solid rgba(255,255,255,0.05); color: #64748b;">
            <p>&copy; 2026 Online Ship Reservation System. Crafting Modern Maritime Experiences.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1200, once: true, offset: 50 });

        // Navbar Scroll Effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 80) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        });

        // Mobile Menu Logic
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
                navLinks.style.boxShadow = '0 20px 40px rgba(0,0,0,0.1)';
            }
        });

        let currentImages = [];
        let currentIndex = 0;

        function openLightbox(images, index) {
            currentImages = images && images.length > 0 ? images : [event.currentTarget.querySelector('img').src];
            currentIndex = index;
            updateLightbox();
            document.getElementById('lightbox').style.display = 'flex';
            document.body.style.overflow = 'hidden';
            document.getElementById('prev-btn').style.display = currentImages.length > 1 ? 'flex' : 'none';
            document.getElementById('next-btn').style.display = currentImages.length > 1 ? 'flex' : 'none';
        }

        function updateLightbox() {
            if(currentImages.length > 0) {
                document.getElementById('lightbox-img').src = currentImages[currentIndex];
                document.getElementById('img-counter').innerText = (currentIndex + 1) + " / " + currentImages.length;
            }
        }

        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        document.getElementById('prev-btn').onclick = (e) => {
            e.stopPropagation();
            currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
            updateLightbox();
        };

        document.getElementById('next-btn').onclick = (e) => {
            e.stopPropagation();
            currentIndex = (currentIndex + 1) % currentImages.length;
            updateLightbox();
        };

        document.getElementById('lightbox').onclick = (e) => {
            if (e.target.id === 'lightbox' || e.target.id === 'lightbox-content') closeLightbox();
        };
    </script>
</body>
</html>
