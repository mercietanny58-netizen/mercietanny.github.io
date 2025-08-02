<?php 
include('server.php');
if (!isset($_SESSION['username'])) {
    header('location: index.php');
    exit();
}

// Fetch user data
$username = $_SESSION['username'];
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    die("Error fetching user data: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Parlour Confidence | Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
<style>
        /* Reports Section Styles */
        .reports-section {
            padding: 40px 20px;
            background-color: #f9f9f9;
        }
        
        .reports-section h2 {
            color: #ff6b81;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .report-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
            justify-content: center;
        }
        
        .report-filters select, 
        .report-filters input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .report-filters button {
            background-color: #ff6b81;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .report-filters button:hover {
            background-color: #ff4757;
        }
        
        .report-results {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            padding: 20px;
            overflow-x: auto;
        }
        
        .report-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .report-table th, 
        .report-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .report-table th {
            background-color: #ff6b81;
            color: white;
        }
        
        .report-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .report-table tr:hover {
            background-color: #f5f5f5;
        }
        
        .report-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .summary-card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .summary-card h3 {
            color: #ff6b81;
            margin-bottom: 10px;
        }
        
        .summary-card .value {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .summary-card .label {
            color: #666;
            font-size: 14px;
        }
        
        .chart-container {
            margin-top: 30px;
            height: 400px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            padding: 20px;
        }
        
        /* Client Services Report Styles */
        .client-services-report {
            margin-top: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            padding: 20px;
        }
        
        .client-services-report h3 {
            color: #ff6b81;
            margin-bottom: 15px;
        }
        
        .client-services-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .client-services-table th, 
        .client-services-table td {
            padding: 10px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .client-services-table th {
            background-color: #ff6b81;
            color: white;
        }
        
        .client-services-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .report-filters {
                flex-direction: column;
                align-items: stretch;
            }
            
            .report-table {
                font-size: 14px;
            }
            
            .report-table th, 
            .report-table td {
                padding: 8px 10px;
            }
        }
        
        /* Existing styles remain unchanged */
        .additional-parlour, .additional-product, .additional-story {
            display: none;
        }
        .service-modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
        }
        .service-modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            width: 80%;
            max-width: 800px;
            border-radius: 10px;
        }
        .parlour-services {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .service-mini-card {
            border: 1px solid #eee;
            padding: 15px;
            border-radius: 8px;
        }
        .back-to-parlours {
            margin-top: 20px;
            display: inline-block;
        }
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .popup-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .popup-content h3 {
            color: #ff6b81;
            margin-bottom: 15px;
        }
        .popup-content p {
            margin-bottom: 20px;
            font-size: 16px;
        }
        .popup-content .ok-btn {
            background-color: #ff6b81;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .popup-content .ok-btn:hover {
            background-color: #ff4757;
        }
        /* Floating Cart Styles */
        .floating-cart {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
        }
        .cart-toggle {
            background-color: #ff6b81;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
            border: none;
            outline: none;
        }
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ff4757;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
        }
        .cart-container {
            position: absolute;
            bottom: 70px;
            right: 0;
            width: 350px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            max-height: 500px;
            overflow-y: auto;
            transform: scale(0);
            transform-origin: bottom right;
            opacity: 0;
            transition: all 0.3s ease;
        }
        .cart-container.active {
            transform: scale(1);
            opacity: 1;
        }
        .cart-header {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-header h3 {
            margin: 0;
            color: #ff6b81;
        }
        .cart-items {
            padding: 15px;
        }
        .cart-item {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f5f5f5;
        }
        .cart-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        .cart-item-image {
            width: 60px;
            height: 60px;
            border-radius: 5px;
            background-size: cover;
            background-position: center;
            margin-right: 15px;
        }
        .cart-item-details {
            flex: 1;
        }
        .cart-item-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .cart-item-price {
            color: #ff6b81;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .cart-item-type {
            font-size: 12px;
            color: #888;
            background-color: #f5f5f5;
            padding: 2px 5px;
            border-radius: 3px;
            display: inline-block;
        }
        .cart-item-remove {
            color: #ff4757;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            margin-top: 5px;
        }
        .cart-total {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            font-weight: bold;
        }
        .cart-actions {
            padding: 0 15px 15px;
            display: flex;
            justify-content: space-between;
        }
        .cart-actions .btn {
            flex: 1;
            margin: 0 5px;
            padding: 10px;
            text-align: center;
        }
        .empty-cart {
            padding: 20px;
            text-align: center;
            color: #888;
        }
        
        /* About Us and Contact Us Styles */
        .about-section, .contact-section {
            padding: 40px 20px;
        }
        .about-section h2, .contact-section h2 {
            color: #ff6b81;
            margin-bottom: 20px;
            text-align: center;
        }
        .about-content {
            max-width: 1000px;
            margin: 0 auto;
        }
        .about-section h3 {
            color: #333;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .about-section p {
            margin-bottom: 15px;
            line-height: 1.6;
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .value-card {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .value-card h4 {
            color: #ff6b81;
            margin-bottom: 10px;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .contact-form {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .contact-form .form-group {
            margin-bottom: 20px;
        }
        .contact-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .contact-form textarea {
            height: 150px;
        }
        .contact-form button {
            background-color: #ff6b81;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .contact-form button:hover {
            background-color: #ff4757;
        }
        .contact-info {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .contact-info h3 {
            color: #ff6b81;
            margin-bottom: 20px;
        }
        .info-item {
            margin-bottom: 20px;
        }
        .info-item h4 {
            margin-bottom: 5px;
            color: #333;
        }
        .info-item p {
            margin-bottom: 5px;
        }
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: #ff6b81;
            color: white;
            border-radius: 50%;
            transition: background-color 0.3s;
        }
        .social-links a:hover {
            background-color: #ff4757;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="mobile-header">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="user-info-mobile">
                <span>Hi, <?php echo htmlspecialchars($user['username']); ?></span>
                <a href="welcom.php?logout='1'" class="logout-btn"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </header>
        
        <header class="dashboard-header">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="user-details">
                    <h2>Welcome, <span><?php echo htmlspecialchars($user['username']); ?></span></h2>
                    <p>Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                </div>
                <a href="welcome.php?logout='1'" class="logout-btn">Logout</a>
            </div>
        </header>
        
        <main class="dashboard-main">
            <div class="mobile-sidebar" id="mobileSidebar">
                <nav>
                    <ul>
                        <li class="active"><a href="#dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                        <li><a href="#parlours"><i class="fas fa-store"></i> Parlours</a></li>
                        <li><a href="#services"><i class="fas fa-spa"></i> Services</a></li>
                        <li><a href="#products"><i class="fas fa-shopping-bag"></i> Products</a></li>
                        <li><a href="#gallery"><i class="fas fa-images"></i> Gallery</a></li>
                        <li><a href="#stories"><i class="fas fa-book-open"></i> Stories</a></li>
                        <li><a href="#reports"><i class="fas fa-chart-bar"></i> Reports</a></li>
                        <li><a href="#about"><i class="fas fa-info-circle"></i> About Us</a></li>
                        <li><a href="#contact"><i class="fas fa-envelope"></i> Contact Us</a></li>
                    </ul>
                </nav>
            </div>
            
            <div class="sidebar">
                <nav>
                    <ul>
                        <li class="active"><a href="#dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                        <li><a href="#parlours"><i class="fas fa-store"></i> Parlours</a></li>
                        <li><a href="#services"><i class="fas fa-spa"></i> Services</a></li>
                        <li><a href="#products"><i class="fas fa-shopping-bag"></i> Products</a></li>
                        <li><a href="#gallery"><i class="fas fa-images"></i> Gallery</a></li>
                        <li><a href="#stories"><i class="fas fa-book-open"></i> Stories</a></li>
                        <li><a href="#reports"><i class="fas fa-chart-bar"></i> Reports</a></li>
                        <li><a href="#about"><i class="fas fa-info-circle"></i> About Us</a></li>
                        <li><a href="#contact"><i class="fas fa-envelope"></i> Contact Us</a></li>
                    </ul>
                </nav>
            </div>
            
            <div class="content">
                <section id="dashboard" class="dashboard-section">
                    <div class="hero">
                        <h1>Enhancing Women's Confidence Through Beauty Services</h1>
                        <p>Discover how beauty parlours in Uasingishu are transforming self-esteem one service at a time</p>
                    </div>
                    
                    <div class="quick-stats">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-store"></i>
                            </div>
                            <div class="stat-content">
                                <h3>24</h3>
                                <p>Partner Parlours</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-smile-beam"></i>
                            </div>
                            <div class="stat-content">
                                <h3>98%</h3>
                                <p>Satisfaction Rate</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-content">
                                <h3>1,200+</h3>
                                <p>Happy Clients</p>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section id="parlours" class="section-with-cards">
                    <h2 class="section-title">Our Partner Beauty Parlours</h2>
                    <div class="cards-container">
                        <div class="parlour-card">
                            <div class="parlour-image" style="background-image: url('img/Tanny Make up2.jpg');"></div>
                            <div class="parlour-info">
                                <h3>Glamour Haven</h3>
                                <p class="location"><i class="fas fa-map-marker-alt"></i> Uasingishu Town Center</p>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <span>4.5 (120)</span>
                                </div>
                                <button class="btn view-btn" data-parlour="glamour-haven">View Services</button>
                            </div>
                        </div>
                        
                        <div class="parlour-card">
                            <div class="parlour-image" style="background-image: url('img/Gel Application.jpg');"></div>
                            <div class="parlour-info">
                                <h3>Royal Touch Spa</h3>
                                <p class="location"><i class="fas fa-map-marker-alt"></i> Uasingishu West</p>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <span>4.0 (85)</span>
                                </div>
                                <button class="btn view-btn" data-parlour="royal-touch">View Services</button>
                            </div>
                        </div>
                        
                        <div class="parlour-card">
                            <div class="parlour-image" style="background-image: url('img/Product.jpg');"></div>
                            <div class="parlour-info">
                                <h3>Bliss Beauty Lounge</h3>
                                <p class="location"><i class="fas fa-map-marker-alt"></i> Uasingishu East</p>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span>5.0 (64)</span>
                                </div>
                                <button class="btn view-btn" data-parlour="bliss-beauty">View Services</button>
                            </div>
                        </div>
                        
                        <div class="parlour-card additional-parlour">
                            <div class="parlour-image" style="background-image: url('img/Facial Treatment1.jpg');"></div>
                            <div class="parlour-info">
                                <h3>Divine Beauty Studio</h3>
                                <p class="location"><i class="fas fa-map-marker-alt"></i> Uasingishu North</p>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span>5.0 (92)</span>
                                </div>
                                <button class="btn view-btn" data-parlour="divine-beauty">View Services</button>
                            </div>
                        </div>
                        
                        <div class="parlour-card additional-parlour">
                            <div class="parlour-image" style="background-image: url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                            <div class="parlour-info">
                                <h3>Elegance Beauty Bar</h3>
                                <p class="location"><i class="fas fa-map-marker-alt"></i> Uasingishu South</p>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <span>4.0 (76)</span>
                                </div>
                                <button class="btn view-btn" data-parlour="elegance-beauty">View Services</button>
                            </div>
                        </div>
                        
                        <div class="parlour-card additional-parlour">
                            <div class="parlour-image" style="background-image: url('https://images.unsplash.com/photo-1580618864180-f6d7d39b8ff6?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                            <div class="parlour-info">
                                <h3>Serenity Spa</h3>
                                <p class="location"><i class="fas fa-map-marker-alt"></i> Uasingishu Central</p>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <span>4.7 (105)</span>
                                </div>
                                <button class="btn view-btn" data-parlour="serenity-spa">View Services</button>
                            </div>
                        </div>
                    </div>
                    <button class="btn view-all" id="viewAllParlours">View All Parlours</button>
                </section>
                
                <div class="service-modal" id="servicesModal">
                    <div class="service-modal-content">
                        <span class="close-btn">&times;</span>
                        <h2 id="modalParlourName">Parlour Services</h2>
                        <div class="parlour-services" id="parlourServicesContainer">
                        </div>
                        <button class="btn back-to-parlours" id="backToParlours">Back to Parlours</button>
                    </div>
                </div>
                
                <section id="services" class="section-with-cards">
                    <h2 class="section-title">Our Beauty Services</h2>
                    <p class="section-subtitle">Enhance your natural beauty with our professional services</p>
                    
                    <div class="services-tabs">
                        <button class="tab-btn active" data-category="all">All Services</button>
                        <button class="tab-btn" data-category="hair">Hair</button>
                        <button class="tab-btn" data-category="face">Face</button>
                        <button class="tab-btn" data-category="nails">Nails</button>
                        <button class="tab-btn" data-category="bridal">Bridal</button>
                    </div>
                    
                    <div class="cards-container">
                        <div class="service-card" data-category="face">
                            <div class="service-image" style="background-image: url('img/Facialmasking.jpg');"></div>
                            <div class="service-info">
                                <h3>Signature Facial</h3>
                                <p class="description">Deep cleansing, exfoliation, and hydration for radiant skin</p>
                                <div class="price-book">
                                    <span class="price">KSh 2,500</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="face">
                            <div class="service-image" style="background-image: url('img/Facial.jpg');"></div>
                            <div class="service-info">
                                <h3>Gold Radiance Facial</h3>
                                <p class="description">Luxury treatment with 24K gold infusion</p>
                                <div class="price-book">
                                    <span class="price">KSh 4,500</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="face">
                            <div class="service-image" style="background-image: url('img/Massage.jpg');"></div>
                            <div class="service-info">
                                <h3>Acne Clear Treatment</h3>
                                <p class="description">Specialized facial for acne-prone skin</p>
                                <div class="price-book">
                                    <span class="price">KSh 3,200</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="hair">
                            <div class="service-image" style="background-image: url('img/Hair styling and Glamlook.jpg');"></div>
                            <div class="service-info">
                                <h3>Premium Hair Styling</h3>
                                <p class="description">Professional cut, wash, and blow-dry with treatment</p>
                                <div class="price-book">
                                    <span class="price">KSh 3,500</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="hair">
                            <div class="service-image" style="background-image: url('https://images.unsplash.com/photo-1600334129128-685c5582fd35?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                            <div class="service-info">
                                <h3>Brazilian Blowout</h3>
                                <p class="description">Smoothing treatment for frizzy hair</p>
                                <div class="price-book">
                                    <span class="price">KSh 8,000</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="hair">
                            <div class="service-image" style="background-image: url('img/Hair Coloring1.jpg');"></div>
                            <div class="service-info">
                                <h3>Hair Coloring</h3>
                                <p class="description">Professional hair coloring with conditioning</p>
                                <div class="price-book">
                                    <span class="price">KSh 5,500</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="nails">
                            <div class="service-image" style="background-image: url('img/Pedicure .jpg');"></div>
                            <div class="service-info">
                                <h3>Luxury Manicure & Pedicure</h3>
                                <p class="description">Full nail care with massage and polish</p>
                                <div class="price-book">
                                    <span class="price">KSh 4,000</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="nails">
                            <div class="service-image" style="background-image: url('img/Nail Tips.jpg');"></div>
                            <div class="service-info">
                                <h3>Gel Nails Extension</h3>
                                <p class="description">Long-lasting gel nails with custom design</p>
                                <div class="price-book">
                                    <span class="price">KSh 6,500</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="nails">
                            <div class="service-image" style="background-image: url('img/Pedicure.jpg');"></div>
                            <div class="service-info">
                                <h3>Spa Pedicure</h3>
                                <p class="description">Relaxing foot treatment with paraffin wax</p>
                                <div class="price-book">
                                    <span class="price">KSh 3,800</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="bridal">
                            <div class="service-image" style="background-image: url('img/Bridal Makeup.jpg');"></div>
                            <div class="service-info">
                                <h3>Bridal Makeup Package</h3>
                                <p class="description">Full bridal makeup with trial session</p>
                                <div class="price-book">
                                    <span class="price">KSh 15,000</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="bridal">
                            <div class="service-image" style="background-image: url('img/Bridal Hairstyle.jpg');"></div>
                            <div class="service-info">
                                <h3>Bridal Hair Styling</h3>
                                <p class="description">Elegant bridal hairstyle with accessories</p>
                                <div class="price-book">
                                    <span class="price">KSh 12,000</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-card" data-category="bridal">
                            <div class="service-image" style="background-image: url('img/Fullmakeup.jpg');"></div>
                            <div class="service-info">
                                <h3>Complete Bridal Package</h3>
                                <p class="description">Makeup, hair, nails, and trial session</p>
                                <div class="price-book">
                                    <span class="price">KSh 25,000</span>
                                    <button class="btn book-btn">Book Now</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section id="products" class="section-with-cards">
                    <h2 class="section-title">Beauty Products</h2>
                    <p class="section-subtitle">Quality self-care essentials for your beauty routine</p>
                    
                    <div class="cards-container">
                        <div class="product-card">
                            <div class="product-image" style="background-image: url('img/Organic skincare set.jpg');">
                                <span class="discount-tag">-15%</span>
                            </div>
                            <div class="product-info">
                                <h3>Organic Skincare Set</h3>
                                <p class="description">Complete facial care with natural ingredients</p>
                                <div class="price-cart">
                                    <div class="prices">
                                        <span class="current-price">KSh 3,200</span>
                                        <span class="original-price">KSh 3,800</span>
                                    </div>
                                    <button class="btn cart-btn"><i class="fas fa-shopping-cart"></i> Add</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-card">
                            <div class="product-image" style="background-image: url('img/Proffesional makeup kit.jpg');"></div>
                            <div class="product-info">
                                <h3>Professional Makeup Kit</h3>
                                <p class="description">20-piece set with brushes and case</p>
                                <div class="price-cart">
                                    <div class="prices">
                                        <span class="current-price">KSh 5,500</span>
                                    </div>
                                    <button class="btn cart-btn"><i class="fas fa-shopping-cart"></i> Add</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-card">
                            <div class="product-image" style="background-image: url('img/Argan oil.jpg');">
                                <span class="discount-tag">-20%</span>
                            </div>
                            <div class="product-info">
                                <h3>Argan Hair Oil</h3>
                                <p class="description">Repair and nourish damaged hair</p>
                                <div class="price-cart">
                                    <div class="prices">
                                        <span class="current-price">KSh 1,800</span>
                                        <span class="original-price">KSh 2,250</span>
                                    </div>
                                    <button class="btn cart-btn"><i class="fas fa-shopping-cart"></i> Add</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-card">
                            <div class="product-image" style="background-image: url('img/Nailcare Essentials.jpg');"></div>
                            <div class="product-info">
                                <h3>Nail Care Essentials</h3>
                                <p class="description">Complete kit for home manicures</p>
                                <div class="price-cart">
                                    <div class="prices">
                                        <span class="current-price">KSh 2,300</span>
                                    </div>
                                    <button class="btn cart-btn"><i class="fas fa-shopping-cart"></i> Add</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-card additional-product">
                            <div class="product-image" style="background-image: url('img/Vitamin c serum.jpg');">
                                <span class="discount-tag">-10%</span>
                            </div>
                            <div class="product-info">
                                <h3>Vitamin C Serum</h3>
                                <p class="description">Brightening and anti-aging facial serum</p>
                                <div class="price-cart">
                                    <div class="prices">
                                        <span class="current-price">KSh 2,100</span>
                                        <span class="original-price">KSh 2,350</span>
                                    </div>
                                    <button class="btn cart-btn"><i class="fas fa-shopping-cart"></i> Add</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-card additional-product">
                            <div class="product-image" style="background-image: url('img/Hair treatment.jpg');"></div>
                            <div class="product-info">
                                <h3>Hair Treatment Mask</h3>
                                <p class="description">Deep conditioning for all hair types</p>
                                <div class="price-cart">
                                    <div class="prices">
                                        <span class="current-price">KSh 1,500</span>
                                    </div>
                                    <button class="btn cart-btn"><i class="fas fa-shopping-cart"></i> Add</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-card additional-product">
                            <div class="product-image" style="background-image: url('img/Makeup brushes.jpg');">
                                <span class="discount-tag">-25%</span>
                            </div>
                            <div class="product-info">
                                <h3>Makeup Brush Set</h3>
                                <p class="description">12-piece professional brush collection</p>
                                <div class="price-cart">
                                    <div class="prices">
                                        <span class="current-price">KSh 3,750</span>
                                        <span class="original-price">KSh 5,000</span>
                                    </div>
                                    <button class="btn cart-btn"><i class="fas fa-shopping-cart"></i> Add</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-card additional-product">
                            <div class="product-image" style="background-image: url('img/Body scrub.jpg');"></div>
                            <div class="product-info">
                                <h3>Body Scrub</h3>
                                <p class="description">Exfoliating scrub with natural ingredients</p>
                                <div class="price-cart">
                                    <div class="prices">
                                        <span class="current-price">KSh 1,200</span>
                                    </div>
                                    <button class="btn cart-btn"><i class="fas fa-shopping-cart"></i> Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="btn view-all" id="viewAllProducts">View All Products</button>
                </section>
                
                <section id="gallery" class="gallery-section">
                    <h2 class="section-title">Transformations Gallery</h2>
                    <p class="section-subtitle">See the confidence-boosting results from our services</p>
                    
                    <div class="gallery-tabs">
                        <button class="tab-btn active" data-gallery="transformations">Before & After</button>
                        <button class="tab-btn" data-gallery="sessions">Client Sessions</button>
                        <button class="tab-btn" data-gallery="highlights">Service Highlights</button>
                    </div>
                    
                    <div class="gallery-container">
                        <div class="gallery-item active" data-gallery="transformations">
                            <div class="before-after">
                                <div class="before">
                                    <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Before">
                                    <span>Before</span>
                                </div>
                                <div class="after">
                                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="After">
                                    <span>After</span>
                                </div>
                            </div>
                            <p class="gallery-caption">Complete bridal makeover at Glamour Haven</p>
                        </div>
                        
                        <div class="gallery-item active" data-gallery="transformations">
                            <div class="before-after">
                                <div class="before">
                                    <img src="https://images.unsplash.com/photo-1519699047748-de8e457a634e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Before">
                                    <span>Before</span>
                                </div>
                                <div class="after">
                                    <img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="After">
                                    <span>After</span>
                                </div>
                            </div>
                            <p class="gallery-caption">Hair treatment and styling at Royal Touch Spa</p>
                        </div>
                        
                        <div class="gallery-item" data-gallery="sessions">
                            <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Client Session">
                            <p class="gallery-caption">Facial treatment in progress</p>
                        </div>
                        
                        <div class="gallery-item" data-gallery="sessions">
                            <img src="https://images.unsplash.com/photo-1596704017252-7eef8b3bdf4a?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Client Session">
                            <p class="gallery-caption">Manicure session at Bliss Beauty Lounge</p>
                        </div>
                        
                        <div class="gallery-item" data-gallery="highlights">
                            <img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Service Highlight">
                            <p class="gallery-caption">Precision eyebrow shaping</p>
                        </div>
                        
                        <div class="gallery-item" data-gallery="highlights">
                            <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Service Highlight">
                            <p class="gallery-caption">Professional makeup application</p>
                        </div>
                    </div>
                </section>
                
                <section id="stories" class="stories-section">
                    <h2 class="section-title">Confidence-Building Stories</h2>
                    <p class="section-subtitle">Real experiences from women in our community</p>
                    
                    <div class="story-card">
                        <div class="story-author">
                            <div class="author-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="author-info">
                                <h4>Mary W.</h4>
                                <p class="story-date">March 15, 2023</p>
                            </div>
                        </div>
                        <div class="story-content">
                            <p>"After my makeover at Glamour Parlour, I felt like a new woman. The confidence boost helped me ace my job interview! I never realized how much a professional hairstyle and makeup could change how I feel about myself."</p>
                            <div class="story-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="story-card">
                        <div class="story-author">
                            <div class="author-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="author-info">
                                <h4>Sarah K.</h4>
                                <p class="story-date">February 28, 2023</p>
                            </div>
                        </div>
                        <div class="story-content">
                            <p>"The skincare consultation changed my life. I finally feel comfortable in my own skin after struggling with acne for years. The esthetician at Royal Touch Spa was so knowledgeable and helped me develop a routine that actually works."</p>
                            <div class="story-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="story-card additional-story">
                        <div class="story-author">
                            <div class="author-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="author-info">
                                <h4>Grace M.</h4>
                                <p class="story-date">January 10, 2023</p>
                            </div>
                        </div>
                        <div class="story-content">
                            <p>"The bridal package made me feel like royalty on my wedding day. The attention to detail was incredible, and I received so many compliments. It was worth every shilling!"</p>
                            <div class="story-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="story-card additional-story">
                        <div class="story-author">
                            <div class="author-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="author-info">
                                <h4>Lilian A.</h4>
                                <p class="story-date">December 5, 2022</p>
                            </div>
                        </div>
                        <div class="story-content">
                            <p>"After years of neglecting self-care, the team at Divine Beauty Studio helped me rediscover my confidence. Their facials and hair treatments made me look and feel 10 years younger!"</p>
                            <div class="story-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="story-card additional-story">
                        <div class="story-author">
                            <div class="author-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="author-info">
                                <h4>Esther N.</h4>
                                <p class="story-date">November 20, 2022</p>
                            </div>
                        </div>
                        <div class="story-content">
                            <p>"The Brazilian blowout transformed my unmanageable hair into smooth, shiny locks. For the first time in years, I can wear my hair down with confidence. Worth every penny!"</p>
                            <div class="story-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn view-all" id="readMoreStories">Read More Stories</button>
                </section>
                
                <!-- Reports Section -->
                <section id="reports" class="reports-section">
                    <h2>Business Reports</h2>
                    
                    <div class="report-filters">
                        <select id="reportType">
                            <option value="sales">Sales Report</option>
                            <option value="services">Services Report</option>
                            <option value="products">Products Report</option>
                            <option value="customers">Customers Report</option>
                            <option value="client-services">Client Services Report</option>
                        </select>
                        
                        <select id="timePeriod">
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month" selected>This Month</option>
                            <option value="quarter">This Quarter</option>
                            <option value="year">This Year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                        
                        <div id="customDateRange" style="display: none;">
                            <input type="date" id="startDate">
                            <span>to</span>
                            <input type="date" id="endDate">
                        </div>
                        
                        <button id="generateReport">Generate Report</button>
                    </div>
                    
                    <div class="report-summary">
                        <div class="summary-card">
                            <h3>Total Revenue</h3>
                            <div class="value">KSh 248,500</div>
                            <div class="label">This Month</div>
                        </div>
                        <div class="summary-card">
                            <h3>Completed Appointments</h3>
                            <div class="value">87</div>
                            <div class="label">This Month</div>
                        </div>
                        <div class="summary-card">
                            <h3>Products Sold</h3>
                            <div class="value">42</div>
                            <div class="label">This Month</div>
                        </div>
                        <div class="summary-card">
                            <h3>New Customers</h3>
                            <div class="value">23</div>
                            <div class="label">This Month</div>
                        </div>
                    </div>
                    
                    <div class="chart-container">
                        <canvas id="reportChart"></canvas>
                    </div>
                    
                    <div class="report-results" id="salesReport">
                        <h3>Monthly Sales Report - July 2025</h3>
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Service/Product</th>
                                    <th>Parlour</th>
                                    <th>Customer</th>
                                    <th>Amount (KSh)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2025-07-01</td>
                                    <td>Signature Facial</td>
                                    <td>Glamour Haven</td>
                                    <td>Mary W.</td>
                                    <td>2,500</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-02</td>
                                    <td>Bridal Makeup Package</td>
                                    <td>Royal Touch Spa</td>
                                    <td>Sarah K.</td>
                                    <td>15,000</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-03</td>
                                    <td>Professional Makeup Kit</td>
                                    <td>Online</td>
                                    <td>Grace M.</td>
                                    <td>5,500</td>
                                    <td>Delivered</td>
                                </tr>
                                <tr>
                                    <td>2025-07-05</td>
                                    <td>Brazilian Blowout</td>
                                    <td>Bliss Beauty Lounge</td>
                                    <td>Lilian A.</td>
                                    <td>8,000</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-08</td>
                                    <td>Complete Bridal Package</td>
                                    <td>Divine Beauty Studio</td>
                                    <td>Esther N.</td>
                                    <td>25,000</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-10</td>
                                    <td>Luxury Manicure & Pedicure</td>
                                    <td>Elegance Beauty Bar</td>
                                    <td>Jane D.</td>
                                    <td>4,000</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-12</td>
                                    <td>Organic Skincare Set</td>
                                    <td>Online</td>
                                    <td>Mercy T.</td>
                                    <td>3,200</td>
                                    <td>Delivered</td>
                                </tr>
                                <tr>
                                    <td>2025-07-15</td>
                                    <td>Gold Radiance Facial</td>
                                    <td>Serenity Spa</td>
                                    <td>Ann M.</td>
                                    <td>4,500</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-18</td>
                                    <td>Hair Coloring</td>
                                    <td>Glamour Haven</td>
                                    <td>Susan K.</td>
                                    <td>5,500</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-20</td>
                                    <td>Argan Hair Oil</td>
                                    <td>Online</td>
                                    <td>Patricia W.</td>
                                    <td>1,800</td>
                                    <td>Delivered</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="report-results" id="servicesReport" style="display: none;">
                        <h3>Monthly Services Report - July 2025</h3>
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Service</th>
                                    <th>Parlour</th>
                                    <th>Customer</th>
                                    <th>Amount (KSh)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2025-07-01</td>
                                    <td>Signature Facial</td>
                                    <td>Glamour Haven</td>
                                    <td>Mary W.</td>
                                    <td>2,500</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-02</td>
                                    <td>Bridal Makeup Package</td>
                                    <td>Royal Touch Spa</td>
                                    <td>Sarah K.</td>
                                    <td>15,000</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-05</td>
                                    <td>Brazilian Blowout</td>
                                    <td>Bliss Beauty Lounge</td>
                                    <td>Lilian A.</td>
                                    <td>8,000</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-08</td>
                                    <td>Complete Bridal Package</td>
                                    <td>Divine Beauty Studio</td>
                                    <td>Esther N.</td>
                                    <td>25,000</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-10</td>
                                    <td>Luxury Manicure & Pedicure</td>
                                    <td>Elegance Beauty Bar</td>
                                    <td>Jane D.</td>
                                    <td>4,000</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-15</td>
                                    <td>Gold Radiance Facial</td>
                                    <td>Serenity Spa</td>
                                    <td>Ann M.</td>
                                    <td>4,500</td>
                                    <td>Completed</td>
                                </tr>
                                <tr>
                                    <td>2025-07-18</td>
                                    <td>Hair Coloring</td>
                                    <td>Glamour Haven</td>
                                    <td>Susan K.</td>
                                    <td>5,500</td>
                                    <td>Completed</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="report-results" id="productsReport" style="display: none;">
                        <h3>Monthly Products Report - July 2025</h3>
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Product</th>
                                    <th>Customer</th>
                                    <th>Amount (KSh)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2025-07-03</td>
                                    <td>Professional Makeup Kit</td>
                                    <td>Grace M.</td>
                                    <td>5,500</td>
                                    <td>Delivered</td>
                                </tr>
                                <tr>
                                    <td>2025-07-12</td>
                                    <td>Organic Skincare Set</td>
                                    <td>Mercy T.</td>
                                    <td>3,200</td>
                                    <td>Delivered</td>
                                </tr>
                                <tr>
                                    <td>2025-07-20</td>
                                    <td>Argan Hair Oil</td>
                                    <td>Patricia W.</td>
                                    <td>1,800</td>
                                    <td>Delivered</td>
                                </tr>
                                <tr>
                                    <td>2025-07-22</td>
                                    <td>Hair Treatment Mask</td>
                                    <td>Joyce N.</td>
                                    <td>1,500</td>
                                    <td>Shipped</td>
                                </tr>
                                <tr>
                                    <td>2025-07-25</td>
                                    <td>Makeup Brush Set</td>
                                    <td>Ruth K.</td>
                                    <td>3,750</td>
                                    <td>Delivered</td>
                                </tr>
                                <tr>
                                    <td>2025-07-28</td>
                                    <td>Vitamin C Serum</td>
                                    <td>Naomi W.</td>
                                    <td>2,100</td>
                                    <td>Processing</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Client Services Report Section -->
                    <div class="client-services-report" id="clientServicesReport" style="display: none;">
                        <h3>Client Services Report - July 15, 2025</h3>
                        <table class="client-services-table">
                            <thead>
                                <tr>
                                    <th>Client Name</th>
                                    <th>Services Received</th>
                                    <th>Parlour</th>
                                    <th>Time</th>
                                    <th>Amount (KSh)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Mary W.</td>
                                    <td>Signature Facial, Eyebrow Shaping</td>
                                    <td>Glamour Haven</td>
                                    <td>10:00 AM</td>
                                    <td>3,200</td>
                                </tr>
                                <tr>
                                    <td>Sarah K.</td>
                                    <td>Bridal Makeup Trial</td>
                                    <td>Royal Touch Spa</td>
                                    <td>11:30 AM</td>
                                    <td>5,000</td>
                                </tr>
                                <tr>
                                    <td>Grace M.</td>
                                    <td>Hair Coloring, Blowout</td>
                                    <td>Bliss Beauty Lounge</td>
                                    <td>2:00 PM</td>
                                    <td>7,500</td>
                                </tr>
                                <tr>
                                    <td>Lilian A.</td>
                                    <td>Luxury Manicure & Pedicure</td>
                                    <td>Divine Beauty Studio</td>
                                    <td>3:30 PM</td>
                                    <td>4,000</td>
                                </tr>
                                <tr>
                                    <td>Esther N.</td>
                                    <td>Gold Radiance Facial</td>
                                    <td>Serenity Spa</td>
                                    <td>4:45 PM</td>
                                    <td>4,500</td>
                                </tr>
                                <tr>
                                    <td>Jane D.</td>
                                    <td>Brazilian Blowout</td>
                                    <td>Elegance Beauty Bar</td>
                                    <td>5:30 PM</td>
                                    <td>8,000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
                
                <!-- About Us Section -->
                <section id="about" class="about-section">
                    <h2 class="section-title">About Us</h2>
                    <div class="about-content">
                        <h3>Our Story</h3>
                        <p>Beauty Parlour Confidence was founded by Mercie Tanny in 2020 with a vision to transform women's self-esteem through quality beauty services in Uasingishu. What began as a small beauty studio has grown into a network of partner parlours across the region, all dedicated to our mission of enhancing women's confidence.</p>
                        <p>Inspired by my own journey with beauty and self-confidence, I set out to create a space where women could not only receive exceptional beauty treatments but also rediscover their self-worth. Our team of skilled professionals understands the profound impact that feeling beautiful can have on a woman's confidence in all aspects of her life.</p>
                        
                        <h3>Our Mission</h3>
                        <p>To empower women in Uasingishu by providing high-quality beauty services that enhance their natural beauty and boost their self-confidence. We believe that when a woman feels beautiful, she radiates confidence in her personal and professional life.</p>
                        
                        <h3>Our Vision</h3>
                        <p>To be the leading beauty service provider in Uasingishu, recognized for our commitment to quality, customer satisfaction, and our positive impact on women's self-esteem.</p>
                        
                        <h3>Why Choose Us</h3>
                        <div class="values-grid">
                            <div class="value-card">
                                <h4>Quality Services</h4>
                                <p>We use only premium products and the latest techniques to ensure you receive the best possible treatments. Our services are designed to deliver visible results that last.</p>
                            </div>
                            <div class="value-card">
                                <h4>Experienced Professionals</h4>
                                <p>Our team consists of certified beauty experts with years of experience in the industry. They undergo regular training to stay updated with the latest trends and techniques.</p>
                            </div>
                            <div class="value-card">
                                <h4>Premium Products</h4>
                                <p>We carefully select our product lines to include only the highest quality, professional-grade beauty products that are safe and effective for all skin and hair types.</p>
                            </div>
                            <div class="value-card">
                                <h4>Confidence Focus</h4>
                                <p>Beyond beauty services, we focus on helping you rediscover your confidence. Our consultations include personalized advice to help you maintain your look and confidence at home.</p>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Contact Us Section -->
                <section id="contact" class="contact-section">
                    <h2 class="section-title">Contact Us</h2>
                    <div class="contact-grid">
                        <div class="contact-form">
                            <h3>Send Us a Message</h3>
                            <form id="contactForm">
                                <div class="form-group">
                                    <label for="name">Your Name</label>
                                    <input type="text" id="name" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="message">Your Message</label>
                                    <textarea id="message" name="message" required></textarea>
                                </div>
                                <button type="submit" id="sendMessageBtn">Send Message</button>
                            </form>
                        </div>
                        <div class="contact-info">
                            <h3>Quick Contact</h3>
                            <div class="info-item">
                                <h4>Phone</h4>
                                <p>0728523235</p>
                            </div>
                            <div class="info-item">
                                <h4>Email</h4>
                                <p>mercietanny58@gmail.com</p>
                            </div>
                            <div class="info-item">
                                <h4>Operation Hours</h4>
                                <p>Monday - Friday: 8:00 AM - 7:00 PM</p>
                                <p>Saturday: 9:00 AM - 5:00 PM</p>
                                <p>Sunday: 10:00 AM - 3:00 PM</p>
                            </div>
                            <div class="info-item">
                                <h4>Connect With Us</h4>
                                <div class="social-links">
                                    <a href="https://www.instagram.com/invites/contact/?utm_source=ig_contact_invite&utm_medium=copy_link&utm_content=ogqvr5o" target="_blank"><i class="fab fa-instagram"></i></a>
                                    <a href="https://www.facebook.com/mercie.tanny" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://www.tiktok.com/@mercietanny?_t=ZM-8xtIQt5QkI4&_r=1" target="_blank"><i class="fab fa-tiktok"></i></a>
                                    <a href="https://wa.me/message/3I3PG5DY2WH3E1" target="_blank"><i class="fab fa-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <div class="modal" id="bookingModal">
                    <div class="modal-content">
                        <span class="close-btn">&times;</span>
                        <h2>Book Your Appointment</h2>
                        <form class="booking-form">
                            <div class="form-group">
                                <label for="service">Service</label>
                                <select id="service" name="service" required>
                                    <option value="">Select a service</option>
                                    <option value="signature-facial">Signature Facial - KSh 2,500</option>
                                    <option value="hair-styling">Premium Hair Styling - KSh 3,500</option>
                                    <option value="manicure-pedicure">Luxury Manicure & Pedicure - KSh 4,000</option>
                                    <option value="bridal-makeup">Bridal Makeup Package - KSh 15,000</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="parlour">Beauty Parlour</label>
                                <select id="parlour" name="parlour" required>
                                    <option value="">Select a parlour</option>
                                    <option value="glamour-haven">Glamour Haven - Uasingishu Town Center</option>
                                    <option value="royal-touch">Royal Touch Spa - Uasingishu West</option>
                                    <option value="bliss-beauty">Bliss Beauty Lounge - Uasingishu East</option>
                                    <option value="divine-beauty">Divine Beauty Studio - Uasingishu North</option>
                                    <option value="elegance-beauty">Elegance Beauty Bar - Uasingishu South</option>
                                    <option value="serenity-spa">Serenity Spa - Uasingishu Central</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="date">Date</label>
                                <input type="date" id="date" name="date" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="time">Time</label>
                                <input type="time" id="time" name="time" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="notes">Special Requests</label>
                                <textarea id="notes" name="notes" rows="3"></textarea>
                            </div>
                            
                            <button type="submit" class="btn submit-btn">Confirm Booking</button>
                        </form>
                    </div>
                </div>
                
                <div class="modal" id="productModal">
                    <div class="modal-content">
                        <span class="close-btn">&times;</span>
                        <h2>Product Added to Cart</h2>
                        <p>Your selected product has been added to your shopping cart.</p>
                        <div class="modal-actions">
                            <button class="btn continue-shopping">Continue Shopping</button>
                            <button class="btn checkout">Proceed to Checkout</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Floating Cart -->
    <div class="floating-cart">
        <button class="cart-toggle" id="cartToggle">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count" id="cartCount">0</span>
        </button>
        <div class="cart-container" id="cartContainer">
            <div class="cart-header">
                <h3>Your Cart</h3>
                <button class="btn" id="closeCart"><i class="fas fa-times"></i></button>
            </div>
            <div class="cart-items" id="cartItems">
                <div class="empty-cart">Your cart is empty</div>
            </div>
            <div class="cart-total" id="cartTotal" style="display: none;">
                <span>Total:</span>
                <span id="totalAmount">KSh 0</span>
            </div>
            <div class="cart-actions" id="cartActions" style="display: none;">
                <button class="btn" id="clearCart">Clear Cart</button>
                <button class="btn" id="checkoutBtn">Checkout</button>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize cart
            let cart = [];
            
            // View All Parlours
            document.getElementById('viewAllParlours').addEventListener('click', function() {
                document.querySelectorAll('.additional-parlour').forEach(el => el.style.display = 'block');
                this.style.display = 'none';
            });
            
            // View All Products
            document.getElementById('viewAllProducts').addEventListener('click', function() {
                document.querySelectorAll('.additional-product').forEach(el => el.style.display = 'block');
                this.style.display = 'none';
            });
            
            // Read More Stories
            document.getElementById('readMoreStories').addEventListener('click', function() {
                document.querySelectorAll('.additional-story').forEach(el => el.style.display = 'block');
                this.style.display = 'none';
            });
            
            // Services Modal
            const servicesModal = document.getElementById('servicesModal');
            const modalParlourName = document.getElementById('modalParlourName');
            const parlourServicesContainer = document.getElementById('parlourServicesContainer');
            
            const parlourServices = {
                'glamour-haven': [
                    { name: 'Signature Facial', price: 'KSh 2,500', image: 'img/Facialmasking.jpg' },
                    { name: 'Premium Hair Styling', price: 'KSh 3,500', image: 'img/Hair styling and Glamlook.jpg' },
                    { name: 'Bridal Makeup Package', price: 'KSh 15,000', image: 'img/Bridal Makeup.jpg' }
                ],
                'royal-touch': [
                    { name: 'Gold Radiance Facial', price: 'KSh 4,500', image: 'img/Facial.jpg' },
                    { name: 'Brazilian Blowout', price: 'KSh 8,000', image: 'https://images.unsplash.com/photo-1600334129128-685c5582fd35?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' },
                    { name: 'Luxury Manicure & Pedicure', price: 'KSh 4,000', image: 'img/Pedicure .jpg' }
                ],
                'bliss-beauty': [
                    { name: 'Acne Clear Treatment', price: 'KSh 3,200', image: 'img/Massage.jpg' },
                    { name: 'Hair Coloring', price: 'KSh 5,500', image: 'img/Hair Coloring1.jpg' },
                    { name: 'Complete Bridal Package', price: 'KSh 25,000', image: 'img/Fullmakeup.jpg' }
                ],
                'divine-beauty': [
                    { name: 'Anti-Aging Facial', price: 'KSh 3,800', image: 'img/Facial Treatment1.jpg' },
                    { name: 'Hair Spa Treatment', price: 'KSh 4,500', image: 'https://images.unsplash.com/photo-1605497788044-5a32c7078486?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' },
                    { name: 'Full Body Waxing', price: 'KSh 5,200', image: 'https://images.unsplash.com/photo-1596703269765-68aad00d85f8?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' }
                ],
                'elegance-beauty': [
                    { name: 'Luxury Spa Package', price: 'KSh 6,500', image: 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' },
                    { name: 'Professional Makeup', price: 'KSh 4,800', image: 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' },
                    { name: 'Eyebrow Microblading', price: 'KSh 7,500', image: 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' }
                ],
                'serenity-spa': [
                    { name: 'Hot Stone Massage', price: 'KSh 4,200', image: 'https://images.unsplash.com/photo-1544168212-2ca9a857720c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' },
                    { name: 'Detox Body Wrap', price: 'KSh 5,800', image: 'https://images.unsplash.com/photo-1544169081-4a68f5a0c26e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' },
                    { name: 'Aromatherapy Facial', price: 'KSh 3,600', image: 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60' }
                ]
            };
            
            const parlourNames = {
                'glamour-haven': 'Glamour Haven',
                'royal-touch': 'Royal Touch Spa',
                'bliss-beauty': 'Bliss Beauty Lounge',
                'divine-beauty': 'Divine Beauty Studio',
                'elegance-beauty': 'Elegance Beauty Bar',
                'serenity-spa': 'Serenity Spa'
            };
            
            document.querySelectorAll('.view-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const parlourId = this.getAttribute('data-parlour');
                    const parlourName = parlourNames[parlourId];
                    const services = parlourServices[parlourId];
                    
                    modalParlourName.textContent = `Services at ${parlourName}`;
                    parlourServicesContainer.innerHTML = '';
                    
                    services.forEach(service => {
                        const serviceCard = document.createElement('div');
                        serviceCard.className = 'service-mini-card';
                        serviceCard.innerHTML = `
                            <div class="service-image" style="background-image: url('${service.image}'); height: 150px; background-size: cover; border-radius: 5px;"></div>
                            <h4>${service.name}</h4>
                            <p>${service.price}</p>
                            <button class="btn book-btn" style="margin-top: 10px;">Book Now</button>
                        `;
                        parlourServicesContainer.appendChild(serviceCard);
                    });
                    
                    servicesModal.style.display = 'block';
                });
            });
            
            document.getElementById('backToParlours').addEventListener('click', function() {
                servicesModal.style.display = 'none';
            });
            
            servicesModal.querySelector('.close-btn').addEventListener('click', function() {
                servicesModal.style.display = 'none';
            });
            
            window.addEventListener('click', function(event) {
                if (event.target === servicesModal) {
                    servicesModal.style.display = 'none';
                }
            });
            
            // Cart functionality
            const cartToggle = document.getElementById('cartToggle');
            const cartContainer = document.getElementById('cartContainer');
            const cartCount = document.getElementById('cartCount');
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            const totalAmount = document.getElementById('totalAmount');
            const cartActions = document.getElementById('cartActions');
            const closeCart = document.getElementById('closeCart');
            const clearCart = document.getElementById('clearCart');
            const checkoutBtn = document.getElementById('checkoutBtn');
            
            // Toggle cart visibility
            cartToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                cartContainer.classList.toggle('active');
            });
            
            closeCart.addEventListener('click', function(e) {
                e.stopPropagation();
                cartContainer.classList.remove('active');
            });
            
            // Close cart when clicking outside
            document.addEventListener('click', function(e) {
                if (!cartContainer.contains(e.target) && e.target !== cartToggle) {
                    cartContainer.classList.remove('active');
                }
            });
            
            // Clear cart
            clearCart.addEventListener('click', function() {
                cart = [];
                updateCart();
                showPopup('Cart Cleared', 'Your cart has been cleared.');
            });
            
            // Checkout
            checkoutBtn.addEventListener('click', function() {
                if (cart.length > 0) {
                    showPopup('Checkout', 'Proceeding to checkout with ' + cart.length + ' items.');
                    cart = [];
                    updateCart();
                    cartContainer.classList.remove('active');
                }
            });
            
            // Update cart display
            function updateCart() {
                // Update count
                cartCount.textContent = cart.length;
                
                // Update items list
                if (cart.length === 0) {
                    cartItems.innerHTML = '<div class="empty-cart">Your cart is empty</div>';
                    cartTotal.style.display = 'none';
                    cartActions.style.display = 'none';
                } else {
                    cartItems.innerHTML = '';
                    let total = 0;
                    
                    cart.forEach((item, index) => {
                        const cartItem = document.createElement('div');
                        cartItem.className = 'cart-item';
                        cartItem.innerHTML = `
                            <div class="cart-item-image" style="background-image: url('${item.image}')"></div>
                            <div class="cart-item-details">
                                <div class="cart-item-title">${item.name}</div>
                                <div class="cart-item-price">${item.price}</div>
                                <div class="cart-item-type">${item.type === 'product' ? 'Product' : 'Service'}</div>
                                <button class="cart-item-remove" data-index="${index}">Remove</button>
                            </div>
                        `;
                        cartItems.appendChild(cartItem);
                        
                        // Calculate total
                        const price = parseInt(item.price.replace(/[^\d]/g, ''));
                        total += price;
                    });
                    
                    // Update total
                    totalAmount.textContent = 'KSh ' + total.toLocaleString();
                    cartTotal.style.display = 'flex';
                    cartActions.style.display = 'flex';
                    
                    // Add event listeners to remove buttons
                    document.querySelectorAll('.cart-item-remove').forEach(button => {
                        button.addEventListener('click', function() {
                            const index = parseInt(this.getAttribute('data-index'));
                            const removedItem = cart[index];
                            cart.splice(index, 1);
                            updateCart();
                            showPopup('Item Removed', `${removedItem.name} has been removed from your cart.`);
                        });
                    });
                }
            }
            
            // Add to cart functionality
            document.addEventListener('click', function(e) {
                // Handle product add to cart
                if (e.target.classList.contains('cart-btn') || e.target.closest('.cart-btn')) {
                    const productCard = e.target.closest('.product-card');
                    const product = {
                        name: productCard.querySelector('h3').textContent,
                        price: productCard.querySelector('.current-price').textContent,
                        image: productCard.querySelector('.product-image').style.backgroundImage.match(/url\(["']?(.*?)["']?\)/)[1],
                        type: 'product'
                    };
                    cart.push(product);
                    updateCart();
                    showPopup('Added to Cart', `${product.name} has been added to your cart.`);
                    cartContainer.classList.add('active');
                }
                
                // Handle service booking
                if (e.target.classList.contains('book-btn') || e.target.closest('.book-btn')) {
                    const serviceCard = e.target.closest('.service-card, .service-mini-card');
                    const service = {
                        name: serviceCard.querySelector('h3, h4').textContent,
                        price: serviceCard.querySelector('.price, p:nth-of-type(2)').textContent,
                        image: serviceCard.querySelector('.service-image').style.backgroundImage.match(/url\(["']?(.*?)["']?\)/)[1],
                        type: 'service'
                    };
                    cart.push(service);
                    updateCart();
                    showPopup('Service Booked Successfully', `${service.name} has been added to your cart.`);
                    cartContainer.classList.add('active');
                }
            });
            
            // Popup functionality
            function showPopup(title, message) {
                const popup = document.createElement('div');
                popup.className = 'popup-overlay';
                popup.innerHTML = `
                    <div class="popup-content">
                        <h3>${title}</h3>
                        <p>${message}</p>
                        <button class="btn ok-btn">OK</button>
                    </div>`;
                document.body.appendChild(popup);
                popup.querySelector('.ok-btn').addEventListener('click', () => popup.remove());
                popup.addEventListener('click', (e) => {
                    if (e.target === popup) {
                        popup.remove();
                    }
                });
            }
            
            // Reports functionality
            const timePeriodSelect = document.getElementById('timePeriod');
            const customDateRange = document.getElementById('customDateRange');
            const reportTypeSelect = document.getElementById('reportType');
            const salesReport = document.getElementById('salesReport');
            const servicesReport = document.getElementById('servicesReport');
            const productsReport = document.getElementById('productsReport');
            const clientServicesReport = document.getElementById('clientServicesReport');
            
            timePeriodSelect.addEventListener('change', function() {
                if (this.value === 'custom') {
                    customDateRange.style.display = 'flex';
                } else {
                    customDateRange.style.display = 'none';
                }
            });
            
            // Initialize chart
            const ctx = document.getElementById('reportChart').getContext('2d');
            const reportChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [{
                        label: 'Revenue (KSh)',
                        data: [185000, 210000, 198000, 225000, 240000, 248500, 260000],
                        backgroundColor: 'rgba(255, 107, 129, 0.7)',
                        borderColor: 'rgba(255, 107, 129, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
            
            // Generate report
            document.getElementById('generateReport').addEventListener('click', function() {
                const reportType = reportTypeSelect.value;
                const timePeriod = timePeriodSelect.value;
                
                // Hide all report sections first
                salesReport.style.display = 'none';
                servicesReport.style.display = 'none';
                productsReport.style.display = 'none';
                clientServicesReport.style.display = 'none';
                
                // In a real application, you would fetch this data from the server
                if (reportType === 'client-services') {
                    clientServicesReport.style.display = 'block';
                    showPopup('Client Services Report Generated', `Generated client services report for ${timePeriod}`);
                } else if (reportType === 'services') {
                    servicesReport.style.display = 'block';
                    showPopup('Services Report Generated', `Generated services report for ${timePeriod}`);
                    
                    // Update chart for services
                    reportChart.data.datasets[0].label = 'Services Revenue (KSh)';
                    reportChart.data.datasets[0].data = [120000, 145000, 130000, 155000, 165000, 175000, 185000];
                    reportChart.update();
                } else if (reportType === 'products') {
                    productsReport.style.display = 'block';
                    showPopup('Products Report Generated', `Generated products report for ${timePeriod}`);
                    
                    // Update chart for products
                    reportChart.data.datasets[0].label = 'Products Revenue (KSh)';
                    reportChart.data.datasets[0].data = [65000, 75000, 68000, 70000, 75000, 73500, 75000];
                    reportChart.update();
                } else {
                    salesReport.style.display = 'block';
                    showPopup('Sales Report Generated', `Generated sales report for ${timePeriod}`);
                    
                    // Update chart for sales
                    reportChart.data.datasets[0].label = 'Revenue (KSh)';
                    reportChart.data.datasets[0].data = [185000, 210000, 198000, 225000, 240000, 248500, 260000];
                    reportChart.update();
                }
            });
            
            // Contact form WhatsApp integration
            document.getElementById('contactForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const message = document.getElementById('message').value;
                
                const whatsappMessage = `New Message from Beauty Parlour Confidence Website:
Name: ${name}
Email: ${email}
Message: ${message}`;
                
                const encodedMessage = encodeURIComponent(whatsappMessage);
                const whatsappUrl = `https://wa.me/message/3I3PG5DY2WH3E1?text=${encodedMessage}`;
                
                // Open WhatsApp in a new tab
                window.open(whatsappUrl, '_blank');
                
                // Show success message
                showPopup('Message Sent', 'Your message has been sent successfully via WhatsApp.');
                
                // Reset form
                this.reset();
            });
        });
    </script>
</body>
</html>
