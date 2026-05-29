<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Pusat Kursi Kantor Jakarta - Furniture Kantor Premium</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --primary: #2A5CAA;
            --primary-dark: #1A407A;
            --secondary: #FF6B35;
            --secondary-dark: #e55a2b;
            --light: #F8FAFF;
            --dark: #2C3E50;
            --gray: #7F8C8D;
            --light-gray: #ECF0F1;
            --success: #27AE60;
            --success-dark: #219a52;
            --shadow-sm: 0 4px 12px rgba(0,0,0,0.05);
            --shadow-md: 0 8px 24px rgba(0,0,0,0.08);
            --shadow-lg: 0 16px 40px rgba(0,0,0,0.12);
            --shadow-xl: 0 24px 56px rgba(0,0,0,0.16);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--light) 0%, #eef2f8 100%);
            color: var(--dark);
            min-height: 100vh;
            padding-bottom: 80px;
        }
        
        /* Header */
        header {
            background: rgba(42, 92, 170, 0.95);
            backdrop-filter: blur(10px);
            color: white;
            padding: 1rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-lg);
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo-text { cursor: pointer; transition: transform 0.2s; }
        .logo-text:hover { transform: scale(1.02); }
        .logo-text .brand { font-size: 1.4rem; font-weight: 800; }
        .logo-text .tagline { font-size: 0.7rem; opacity: 0.9; }
        
        .nav-toggler {
            background: rgba(255,255,255,0.15);
            border: none;
            color: white;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 1.3rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .nav-toggler:hover { background: rgba(255,255,255,0.25); transform: rotate(90deg); }
        
        .nav-menu {
            position: fixed;
            top: 70px;
            left: 0;
            width: 100%;
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-lg);
            border-radius: 0 0 24px 24px;
            display: none;
            flex-direction: column;
            padding: 0.5rem 0;
            z-index: 999;
        }
        .nav-menu.active { display: flex; }
        
        .nav-item {
            padding: 1rem 1.8rem;
            color: var(--dark);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            font-size: 1rem;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .nav-item i { width: 24px; color: var(--primary); }
        .nav-item:hover, .nav-item.active {
            background: linear-gradient(90deg, rgba(42,92,170,0.08), transparent);
            color: var(--primary);
            border-left: 4px solid var(--secondary);
        }
        
        /* Pages */
        .page { display: none; padding: 2rem 1.5rem; max-width: 1400px; margin: 0 auto; animation: fadeInUp 0.5s ease-out; }
        .page.active { display: block; }
        
        /* Hero */
        .hero {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 32px;
            padding: 3rem 2.5rem;
            color: white;
            margin-bottom: 2.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 60%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.15), transparent 70%);
        }
        .hero h1 { font-size: 2.5rem; margin-bottom: 1rem; font-weight: 800; position: relative; z-index: 1; }
        .hero p { font-size: 1.1rem; margin-bottom: 1.8rem; max-width: 550px; position: relative; z-index: 1; }
        
        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: var(--secondary);
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 60px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(255,107,53,0.35);
        }
        .cta-button:hover { background: var(--secondary-dark); transform: translateY(-3px); }
        
        .page-title {
            font-size: 2rem;
            margin-bottom: 1.8rem;
            color: var(--dark);
            position: relative;
            padding-bottom: 0.8rem;
            font-weight: 700;
        }
        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--secondary), var(--primary));
            border-radius: 4px;
        }
        
        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }
        .feature-item {
            background: white;
            border-radius: 24px;
            padding: 1.8rem;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }
        .feature-item:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); }
        .feature-icon {
            background: linear-gradient(135deg, rgba(42,92,170,0.1), rgba(42,92,170,0.05));
            color: var(--primary);
            width: 65px;
            height: 65px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            font-size: 1.8rem;
        }
        .feature-item h3 { font-size: 1.2rem; margin-bottom: 0.5rem; }
        .feature-item p { font-size: 0.9rem; color: var(--gray); }
        
        /* Category Filter */
        .category-filter {
            display: flex;
            gap: 0.8rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .category-btn {
            background: white;
            border: 2px solid var(--light-gray);
            color: var(--gray);
            padding: 0.7rem 1.5rem;
            border-radius: 60px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .category-btn.active, .category-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.8rem;
        }
        .product-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.4s ease;
            position: relative;
        }
        .product-card:hover { transform: translateY(-10px); box-shadow: var(--shadow-xl); }
        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
            color: white;
            padding: 0.3rem 0.9rem;
            border-radius: 60px;
            font-size: 0.7rem;
            font-weight: 700;
            z-index: 2;
        }
        .product-img-container { height: 220px; width: 100%; overflow: hidden; background: #f5f5f5; }
        .product-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .product-card:hover .product-img { transform: scale(1.08); }
        .product-info { padding: 1.2rem; }
        .product-name { font-size: 1rem; font-weight: 700; margin-bottom: 0.3rem; }
        .product-price { font-size: 1.3rem; font-weight: 800; color: var(--primary); margin: 10px 0; }
        .product-actions { display: flex; gap: 10px; margin-top: 10px; }
        .view-detail-btn, .add-to-cart-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0.7rem;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            border: none;
            font-size: 0.85rem;
        }
        .view-detail-btn { flex: 2; background: var(--primary); color: white; }
        .view-detail-btn:hover { background: var(--primary-dark); transform: translateY(-2px); }
        .add-to-cart-btn { flex: 1; background: var(--success); color: white; }
        .add-to-cart-btn:hover { background: var(--success-dark); transform: translateY(-2px); }
        
        /* Search Bar */
        .search-container { margin-bottom: 1.8rem; position: relative; }
        .search-box {
            width: 100%;
            padding: 1rem 1rem 1rem 3.5rem;
            border: 2px solid var(--light-gray);
            border-radius: 60px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            background: white;
        }
        .search-box:focus { outline: none; border-color: var(--primary); }
        .search-icon { position: absolute; left: 1.3rem; top: 50%; transform: translateY(-50%); color: var(--gray); }
        .clear-search { position: absolute; right: 1.3rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--gray); cursor: pointer; display: none; }
        
        /* Detail Page */
        .detail-container { background: white; border-radius: 28px; overflow: hidden; box-shadow: var(--shadow-lg); }
        .detail-img-container { height: 350px; width: 100%; overflow: hidden; }
        .detail-img { width: 100%; height: 100%; object-fit: cover; }
        .detail-content { padding: 2rem; }
        .detail-name { font-size: 1.8rem; font-weight: 800; margin-bottom: 0.5rem; }
        .detail-price { font-size: 1.8rem; font-weight: 800; color: var(--primary); margin-bottom: 1rem; }
        .detail-description { color: var(--gray); line-height: 1.7; margin-bottom: 1.5rem; }
        .detail-actions { display: flex; gap: 15px; }
        .whatsapp-btn, .add-to-cart-detail {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 1rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 16px;
            cursor: pointer;
            border: none;
        }
        .whatsapp-btn { flex: 2; background: #25D366; color: white; }
        .whatsapp-btn:hover { background: #128C7E; transform: translateY(-2px); }
        .add-to-cart-detail { flex: 1; background: var(--success); color: white; }
        .add-to-cart-detail:hover { background: var(--success-dark); transform: translateY(-2px); }
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
            padding: 0.7rem 1.5rem;
            border-radius: 60px;
            cursor: pointer;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }
        .back-btn:hover { background: var(--primary); color: white; transform: translateX(-5px); }
        
        /* Contact Page */
        .contact-info { background: white; border-radius: 28px; padding: 2rem; box-shadow: var(--shadow-md); }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 1.2rem 0;
            border-bottom: 1px solid var(--light-gray);
            cursor: pointer;
            transition: all 0.3s;
        }
        .contact-item:hover { transform: translateX(8px); background: linear-gradient(90deg, rgba(42,92,170,0.05), transparent); }
        .contact-item:last-child { border-bottom: none; }
        .contact-icon {
            background: linear-gradient(135deg, rgba(42,92,170,0.1), rgba(42,92,170,0.05));
            color: var(--primary);
            width: 55px;
            height: 55px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .contact-text h4 { margin-bottom: 0.3rem; font-weight: 700; }
        .contact-text p { color: var(--gray); font-size: 0.9rem; }
        
        /* About Page */
        .about-content { background: white; border-radius: 28px; padding: 2rem; box-shadow: var(--shadow-md); }
        .about-text { line-height: 1.8; color: var(--gray); margin-bottom: 1.5rem; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.2rem;
            margin-top: 1.5rem;
        }
        .stat-item {
            background: linear-gradient(135deg, var(--light), #f0f4fa);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .stat-item:hover { transform: translateY(-5px); background: white; box-shadow: var(--shadow-md); }
        .stat-number { font-size: 2rem; font-weight: 800; color: var(--primary); margin-bottom: 0.3rem; }
        .stat-label { font-size: 0.85rem; color: var(--gray); font-weight: 600; }
        
        /* Promo Banner */
        .promo-banner {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
            padding: 1.8rem;
            border-radius: 24px;
            text-align: center;
            color: white;
            margin-bottom: 2rem;
        }
        .promo-banner h3 { font-size: 1.4rem; margin-bottom: 0.5rem; }
        
        /* Testimonials */
        .testimonials {
            margin-top: 3rem;
            padding: 2rem;
            background: white;
            border-radius: 28px;
            box-shadow: var(--shadow-md);
        }
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .testimonial-card {
            background: linear-gradient(135deg, var(--light), #f0f4fa);
            padding: 1.5rem;
            border-radius: 20px;
            transition: all 0.3s;
        }
        .testimonial-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
        .testimonial-stars { color: #FFD700; margin-bottom: 0.8rem; }
        .testimonial-text { font-style: italic; color: var(--gray); margin-bottom: 1rem; line-height: 1.6; }
        .testimonial-author { font-weight: 700; color: var(--primary); }
        
        /* Cart Sidebar */
        .cart-toggle {
            position: fixed;
            right: 24px;
            bottom: 100px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            z-index: 998;
            transition: all 0.3s ease;
        }
        .cart-toggle:hover { transform: scale(1.1); background: var(--secondary); }
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -420px;
            width: 100%;
            max-width: 400px;
            height: 100vh;
            background: white;
            box-shadow: -8px 0 40px rgba(0,0,0,0.2);
            z-index: 1001;
            transition: right 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .cart-sidebar.active { right: 0; }
        .cart-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .close-cart {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
        }
        .cart-items { flex: 1; overflow-y: auto; padding: 1rem; }
        .cart-item { display: flex; gap: 1rem; padding: 1rem; border-bottom: 1px solid var(--light-gray); }
        .cart-item-img { width: 70px; height: 70px; object-fit: cover; border-radius: 12px; }
        .cart-item-info { flex: 1; }
        .cart-item-name { font-size: 0.9rem; font-weight: 700; }
        .cart-item-price { font-size: 0.85rem; color: var(--primary); font-weight: 700; }
        .cart-item-qty { display: flex; align-items: center; gap: 10px; margin-top: 8px; }
        .qty-btn { width: 28px; height: 28px; border-radius: 50%; border: 1px solid var(--light-gray); background: white; cursor: pointer; }
        .qty-btn:hover { background: var(--primary); color: white; }
        .remove-item { color: #e74c3c; cursor: pointer; font-size: 0.75rem; display: inline-block; margin-top: 5px; }
        .cart-footer { padding: 1.5rem; border-top: 2px solid var(--light-gray); }
        .cart-total { display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 800; margin-bottom: 1rem; }
        .checkout-btn {
            width: 100%;
            padding: 1rem;
            background: var(--success);
            color: white;
            border: none;
            border-radius: 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .checkout-btn:hover { background: var(--success-dark); transform: translateY(-2px); }
        .empty-cart { text-align: center; padding: 3rem; color: var(--gray); }
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            display: none;
        }
        .cart-overlay.active { display: block; }
        
        /* Floating WhatsApp */
        .floating-wa {
            position: fixed;
            left: 24px;
            bottom: 100px;
            background: #25D366;
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            z-index: 998;
            transition: all 0.3s ease;
        }
        .floating-wa:hover { transform: scale(1.1); }
        
        /* Admin Panel */
        .admin-toggle {
            position: fixed;
            bottom: 100px;
            right: 100px;
            background: var(--dark);
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            z-index: 997;
            transition: all 0.3s ease;
        }
        .admin-toggle:hover { transform: scale(1.1); background: var(--primary); }
        .admin-panel {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: var(--shadow-xl);
            z-index: 999;
            width: 320px;
            display: none;
            border: 1px solid var(--light-gray);
        }
        .admin-panel.active { display: block; animation: fadeInUp 0.3s ease; }
        .admin-panel h3 { margin-bottom: 1rem; color: var(--primary); }
        .admin-select, .admin-input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--light-gray);
            border-radius: 12px;
            margin-bottom: 0.8rem;
            font-family: 'Poppins', sans-serif;
        }
        .admin-input:focus { outline: none; border-color: var(--primary); }
        .admin-save {
            background: var(--success);
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        .close-admin {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--gray);
        }
        
        /* Mobile Navigation */
        .mobile-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-around;
            padding: 0.8rem 0;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.08);
            z-index: 1000;
        }
        .nav-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--gray);
            transition: all 0.2s ease;
            padding: 0.3rem;
            border-radius: 30px;
            width: 70px;
            cursor: pointer;
            background: none;
            border: none;
        }
        .nav-icon.active, .nav-icon:hover {
            color: var(--primary);
            background: rgba(42,92,170,0.1);
            transform: translateY(-3px);
        }
        .nav-label { font-size: 0.7rem; font-weight: 600; margin-top: 4px; }
        
        /* Toast */
        .toast {
            position: fixed;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--dark);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 60px;
            font-size: 0.85rem;
            z-index: 1002;
            opacity: 0;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }
        
        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @media (max-width: 768px) {
            .page { padding: 1rem; }
            .hero h1 { font-size: 1.6rem; }
            .hero { padding: 2rem 1.5rem; }
            .detail-actions { flex-direction: column; }
            .admin-panel { width: 90%; right: 5%; }
            .admin-toggle { right: 20px; bottom: 100px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo-text" data-page="home">
                <div class="brand">Pusat Kursi Kantor</div>
                <div class="tagline">Jakarta • Furniture Kantor Premium</div>
            </div>
            <button class="nav-toggler" id="navToggler"><i class="fas fa-bars"></i></button>
        </div>
        <nav class="nav-menu" id="navMenu">
            <button class="nav-item active" data-page="home"><i class="fas fa-home"></i><span>Home</span></button>
            <button class="nav-item" data-page="products"><i class="fas fa-chair"></i><span>Katalog Produk</span></button>
            <button class="nav-item" data-page="contact"><i class="fas fa-phone-alt"></i><span>Kontak & Lokasi</span></button>
            <button class="nav-item" data-page="about"><i class="fas fa-info-circle"></i><span>Tentang Kami</span></button>
        </nav>
    </header>
    
    <main>
        <!-- Home Page -->
        <section class="page active" id="home-page">
            <div class="hero">
                <h1>Solusi Lengkap Furniture Kantor di Jakarta</h1>
                <p>Kursi, meja, bangku meeting berkualitas premium dengan desain ergonomis. Tersedia pilihan harga kompetitif, custom ukuran & warna.</p>
                <button class="cta-button" data-page="products"><i class="fas fa-shopping-cart"></i> Lihat Katalog Produk</button>
            </div>
            
            <div class="promo-banner">
                <h3><i class="fas fa-gift"></i> PROMO AKHIR TAHUN!</h3>
                <p>Diskon hingga 20% + Gratis ongkir Jabodetabek</p>
            </div>
            
            <h2 class="page-title">Keunggulan Kami</h2>
            <div class="features">
                <div class="feature-item"><div class="feature-icon"><i class="fas fa-award"></i></div><h3>Garansi 3 Tahun</h3><p>Garansi rangka & busa</p></div>
                <div class="feature-item"><div class="feature-icon"><i class="fas fa-truck"></i></div><h3>Gratis Kirim Jakarta</h3><p>Minimal 4 unit</p></div>
                <div class="feature-item"><div class="feature-icon"><i class="fas fa-paint-brush"></i></div><h3>Custom Desain</h3><p>Sesuai kebutuhan</p></div>
                <div class="feature-item"><div class="feature-icon"><i class="fas fa-headset"></i></div><h3>Konsultasi Gratis</h3><p>Tim ahli siap membantu</p></div>
            </div>
            
            <div class="testimonials">
                <h3 style="margin-bottom: 1rem; color: var(--primary);">Apa Kata Klien Kami?</h3>
                <div class="testimonial-grid">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">"Kursinya sangat nyaman, karyawan lebih produktif. Pengiriman cepat!"</p>
                        <p class="testimonial-author">- Bapak Andi, PT Maju Bersama</p>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">"Kualitas premium dengan harga bersaing. Recommended!"</p>
                        <p class="testimonial-author">- Ibu Sarah, Startup Creative</p>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                        <p class="testimonial-text">"Custom sesuai keinginan, hasilnya sangat memuaskan."</p>
                        <p class="testimonial-author">- Bpk Rudi, PT Sentosa Jaya</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Products Page -->
        <section class="page" id="products-page">
            <h2 class="page-title">Katalog Produk</h2>
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="searchInput" class="search-box" placeholder="Cari produk...">
                <button class="clear-search" id="clearSearch"><i class="fas fa-times"></i></button>
            </div>
            <div class="category-filter">
                <button class="category-btn active" data-category="all">Semua Produk</button>
                <button class="category-btn" data-category="kursi">Kursi Kantor</button>
                <button class="category-btn" data-category="meja">Meja Kantor</button>
                <button class="category-btn" data-category="bangku">Bangku Meeting</button>
                <button class="category-btn" data-category="aksesoris">Aksesoris</button>
            </div>
            <div class="products-grid" id="productsGrid"></div>
        </section>
        
        <!-- Detail Page -->
        <section class="page" id="detail-page"></section>
        
        <!-- Contact Page -->
        <section class="page" id="contact-page">
            <h2 class="page-title">Hubungi Kami</h2>
            <div class="contact-info">
                <div class="contact-item" onclick="window.open('https://maps.google.com/?q=Jl.+Gatot+Subroto+Kav.+56+Kuningan+Jakarta+Selatan', '_blank')">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-text"><h4>Showroom</h4><p>Jl. Gatot Subroto Kav. 56, Kuningan, Jakarta Selatan</p></div>
                </div>
                <div class="contact-item" onclick="window.open('https://wa.me/6281380002803', '_blank')">
                    <div class="contact-icon"><i class="fab fa-whatsapp"></i></div>
                    <div class="contact-text"><h4>WhatsApp</h4><p><strong>0813-8000-2803</strong></p></div>
                </div>
                <div class="contact-item" onclick="window.location.href='mailto:sales@pusatkursikantor.id'">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-text"><h4>Email</h4><p>sales@pusatkursikantor.id</p></div>
                </div>
            </div>
            <h2 class="page-title">Lokasi Showroom</h2>
            <div class="map-container" onclick="window.open('https://maps.google.com/?q=Jl.+Gatot+Subroto+Kav.+56+Kuningan+Jakarta+Selatan', '_blank')" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 28px; padding: 2.5rem; text-align: center; color: white; cursor: pointer;">
                <i class="fas fa-map-marked-alt" style="font-size: 2.5rem; margin-bottom: 0.8rem;"></i>
                <h3>Kunjungi Showroom Kami</h3>
                <p>Lihat dan coba langsung 50+ varian kursi kantor</p>
            </div>
        </section>
        
        <!-- About Page -->
        <section class="page" id="about-page">
            <h2 class="page-title">Tentang Kami</h2>
            <div class="about-content">
                <div class="about-text"><strong>Pusat Kursi Kantor Jakarta</strong> berdiri sejak 2011, fokus menyediakan solusi furniture kantor yang ergonomis dan tahan lama. Kami percaya bahwa lingkungan kerja yang nyaman meningkatkan produktivitas hingga 40%. Telah mendukung lebih dari 750 korporasi.</div>
                <h3 style="color: var(--primary); margin-bottom: 0.8rem;">Visi & Misi</h3>
                <p class="about-text"><strong>Visi:</strong> Menjadi pusat solusi furniture kantor terintegrasi dengan layanan after-sales terbaik di Indonesia.</p>
                <ul class="mission-list" style="padding-left: 1.5rem; margin: 1rem 0;">
                    <li><i class="fas fa-check-circle" style="color: var(--success); margin-right: 8px;"></i> Produk berstandar SNI & ergonomi internasional</li>
                    <li><i class="fas fa-check-circle" style="color: var(--success); margin-right: 8px;"></i> Solusi lengkap dari desain hingga instalasi</li>
                    <li><i class="fas fa-check-circle" style="color: var(--success); margin-right: 8px;"></i> Layanan garansi & perbaikan cepat</li>
                </ul>
                <div class="stats">
                    <div class="stat-item" data-page="products"><div class="stat-number">14+</div><div class="stat-label">Tahun Pengalaman</div></div>
                    <div class="stat-item" data-page="contact"><div class="stat-number">780+</div><div class="stat-label">Klien Aktif</div></div>
                    <div class="stat-item" data-page="products"><div class="stat-number">135+</div><div class="stat-label">Varian Produk</div></div>
                    <div class="stat-item" onclick="window.open('https://wa.me/6281380002803', '_blank')"><div class="stat-number">98%</div><div class="stat-label">Kepuasan Pelanggan</div></div>
                </div>
            </div>
        </section>
    </main>
    
    <!-- Mobile Navigation -->
    <div class="mobile-nav">
        <button class="nav-icon active" data-page="home"><i class="fas fa-home"></i><span class="nav-label">Home</span></button>
        <button class="nav-icon" data-page="products"><i class="fas fa-chair"></i><span class="nav-label">Produk</span></button>
        <button class="nav-icon" data-page="contact"><i class="fas fa-phone-alt"></i><span class="nav-label">Kontak</span></button>
        <button class="nav-icon" data-page="about"><i class="fas fa-info-circle"></i><span class="nav-label">Tentang</span></button>
    </div>
    
    <!-- Floating WhatsApp -->
    <div class="floating-wa" onclick="window.open('https://wa.me/6281380002803', '_blank')">
        <i class="fab fa-whatsapp fa-2x"></i>
    </div>
    
    <!-- Cart Button -->
    <div class="cart-toggle" id="cartToggle">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-count" id="cartCount">0</span>
    </div>
    
    <!-- Cart Sidebar -->
    <div class="cart-overlay" id="cartOverlay"></div>
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h3>
            <button class="close-cart" id="closeCart"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="empty-cart">Keranjang masih kosong</div>
        </div>
        <div class="cart-footer" id="cartFooter" style="display: none;">
            <div class="cart-total"><span>Total:</span><span id="cartTotal">Rp 0</span></div>
            <button class="checkout-btn" id="checkoutBtn"><i class="fab fa-whatsapp"></i> Checkout via WhatsApp</button>
        </div>
    </div>
    
    <!-- Admin Panel -->
    <div class="admin-toggle" id="adminToggle"><i class="fas fa-edit"></i></div>
    <div class="admin-panel" id="adminPanel">
        <button class="close-admin" id="closeAdmin"><i class="fas fa-times"></i></button>
        <h3><i class="fas fa-edit"></i> Edit Produk</h3>
        <select class="admin-select" id="productSelect"></select>
        <input type="text" id="editName" class="admin-input" placeholder="Nama Produk">
        <input type="text" id="editPrice" class="admin-input" placeholder="Harga (contoh: 3895000)">
        <input type="text" id="editImage" class="admin-input" placeholder="URL Foto">
        <button class="admin-save" id="saveProductBtn"><i class="fas fa-save"></i> Simpan Perubahan</button>
    </div>
    
    <div class="toast" id="toast">Item ditambahkan ke keranjang</div>
    
    <script>
        // Data Produk
        let products = [
            { id:1, name:"Kursi Direktur Highback PU Leather", price:3895000, priceFormatted:"Rp 3.895.000", image:"https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600", category:"kursi", badge:"Best Seller" },
            { id:2, name:"Meja Kerja Eksekutif L-Shape", price:5450000, priceFormatted:"Rp 5.450.000", image:"https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=600", category:"meja", badge:"Garansi 5th" },
            { id:3, name:"Kursi Kantor Mesh Ergonomic", price:2250000, priceFormatted:"Rp 2.250.000", image:"https://images.unsplash.com/photo-1592078615290-033ee584e267?w=600", category:"kursi", badge:"Paling Laris" },
            { id:4, name:"Bangku Tunggu Meeting 4-Seater", price:3290000, priceFormatted:"Rp 3.290.000", image:"https://images.unsplash.com/photo-1503602642458-232111445657?w=600", category:"bangku", badge:"Ready Stock" },
            { id:5, name:"Meja Rapat Oval 6-8 Orang", price:9950000, priceFormatted:"Rp 9.950.000", image:"https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=600", category:"meja", badge:"Custom" },
            { id:6, name:"Kursi Staff Operasional", price:1395000, priceFormatted:"Rp 1.395.000", image:"https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?w=600", category:"kursi", badge:"Hemat" },
            { id:7, name:"Meja Kantor Minimalis", price:2850000, priceFormatted:"Rp 2.850.000", image:"https://images.unsplash.com/photo-1554412933-514a83d2f3c8?w=600", category:"meja", badge:"Promo" },
            { id:8, name:"Desk Organizer Set", price:425000, priceFormatted:"Rp 425.000", image:"https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600", category:"aksesoris", badge:"Limited" },
            { id:9, name:"Kursi Gaming Eksekutif", price:4250000, priceFormatted:"Rp 4.250.000", image:"https://images.unsplash.com/photo-1596162954151-cdcb4c0f70c8?w=600", category:"kursi", badge:"New" },
            { id:10, name:"Meja Stand Up Elektrik", price:7850000, priceFormatted:"Rp 7.850.000", image:"https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?w=600", category:"meja", badge:"Premium" }
        ];
        
        let activeCategory = 'all';
        let searchQuery = '';
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        function formatPrice(p) { return "Rp " + p.toLocaleString('id-ID'); }
        
        function saveProducts() { localStorage.setItem('products_data', JSON.stringify(products)); }
        function loadProducts() { let saved = localStorage.getItem('products_data'); if(saved) products = JSON.parse(saved); }
        loadProducts();
        
        function showToast(msg) { let t = document.getElementById('toast'); t.textContent = msg; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 2000); }
        
        function updateCartUI() {
            let totalItems = cart.reduce((s,i)=>s+i.quantity,0);
            document.getElementById('cartCount').innerText = totalItems;
            let itemsDiv = document.getElementById('cartItems'), footer = document.getElementById('cartFooter'), totalSpan = document.getElementById('cartTotal');
            if(cart.length === 0) {
                itemsDiv.innerHTML = '<div class="empty-cart"><i class="fas fa-shopping-cart" style="font-size: 3rem;"></i><p>Keranjang masih kosong</p></div>';
                footer.style.display = 'none';
                return;
            }
            itemsDiv.innerHTML = '';
            let total = 0;
            cart.forEach((item, idx) => {
                let itemTotal = item.price * item.quantity;
                total += itemTotal;
                itemsDiv.innerHTML += `
                    <div class="cart-item">
                        <img src="${item.image}" class="cart-item-img">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">${formatPrice(item.price)}</div>
                            <div class="cart-item-qty">
                                <button class="qty-btn" data-idx="${idx}" data-change="-1">-</button>
                                <span>${item.quantity}</span>
                                <button class="qty-btn" data-idx="${idx}" data-change="1">+</button>
                            </div>
                            <span class="remove-item" data-idx="${idx}"><i class="fas fa-trash"></i> Hapus</span>
                        </div>
                    </div>
                `;
            });
            footer.style.display = 'block';
            totalSpan.innerText = formatPrice(total);
            
            document.querySelectorAll('.qty-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    let idx = parseInt(btn.dataset.idx), change = parseInt(btn.dataset.change);
                    cart[idx].quantity += change;
                    if(cart[idx].quantity <= 0) cart.splice(idx, 1);
                    localStorage.setItem('cart', JSON.stringify(cart));
                    updateCartUI();
                    showToast(change > 0 ? 'Jumlah ditambah' : 'Jumlah dikurang');
                });
            });
            document.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', () => {
                    let idx = parseInt(btn.dataset.idx);
                    cart.splice(idx, 1);
                    localStorage.setItem('cart', JSON.stringify(cart));
                    updateCartUI();
                    showToast('Item dihapus');
                });
            });
        }
        
        function addToCart(product) {
            let exist = cart.find(i => i.id === product.id);
            if(exist) exist.quantity++;
            else cart.push({ id: product.id, name: product.name, price: product.price, priceFormatted: product.priceFormatted, image: product.image, quantity: 1 });
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartUI();
            showToast(`${product.name} ditambahkan ke keranjang`);
        }
        
        function renderProducts() {
            let grid = document.getElementById('productsGrid');
            if(!grid) return;
            grid.innerHTML = '';
            let filtered = products.filter(p => {
                let matchCat = activeCategory === 'all' || p.category === activeCategory;
                let matchSearch = searchQuery === '' || p.name.toLowerCase().includes(searchQuery.toLowerCase());
                return matchCat && matchSearch;
            });
            if(filtered.length === 0) {
                grid.innerHTML = '<div style="grid-column:1/-1; text-align:center; padding:3rem;">Produk tidak ditemukan</div>';
                return;
            }
            filtered.forEach(p => {
                let card = document.createElement('div');
                card.className = 'product-card';
                card.innerHTML = `
                    ${p.badge ? `<div class="product-badge">${p.badge}</div>` : ''}
                    <div class="product-img-container"><img src="${p.image}" class="product-img" loading="lazy"></div>
                    <div class="product-info">
                        <h3 class="product-name">${p.name}</h3>
                        <p class="product-price">${formatPrice(p.price)}</p>
                        <div class="product-actions">
                            <button class="view-detail-btn" data-id="${p.id}"><i class="fas fa-eye"></i> Detail</button>
                            <button class="add-to-cart-btn" data-id="${p.id}"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
            
            document.querySelectorAll('.view-detail-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    let id = parseInt(btn.dataset.id);
                    let product = products.find(p => p.id === id);
                    if(product) showDetail(product);
                });
            });
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    let id = parseInt(btn.dataset.id);
                    let product = products.find(p => p.id === id);
                    if(product) addToCart(product);
                });
            });
        }
        
        function showDetail(product) {
            let detailPage = document.getElementById('detail-page');
            detailPage.innerHTML = `
                <button class="back-btn" id="backBtn"><i class="fas fa-arrow-left"></i> Kembali ke Katalog</button>
                <div class="detail-container">
                    <div class="detail-img-container"><img src="${product.image}" class="detail-img"></div>
                    <div class="detail-content">
                        ${product.badge ? `<span class="product-badge" style="position:relative; top:0; left:0; display:inline-block; margin-bottom:12px;">${product.badge}</span>` : ''}
                        <h2 class="detail-name">${product.name}</h2>
                        <p class="detail-price">${formatPrice(product.price)}</p>
                        <p class="detail-description">${product.name} merupakan produk berkualitas premium yang dirancang untuk kenyamanan dan produktivitas kerja maksimal. Tersedia dalam berbagai pilihan warna dan ukuran.</p>
                        <div class="detail-actions">
                            <button class="whatsapp-btn" id="waDetail"><i class="fab fa-whatsapp"></i> Pesan via WhatsApp</button>
                            <button class="add-to-cart-detail" id="cartDetail"><i class="fas fa-cart-plus"></i> Keranjang</button>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('backBtn').onclick = () => showPage('products');
            document.getElementById('waDetail').onclick = () => {
                let msg = `Halo, saya tertarik dengan produk *${product.name}* (${formatPrice(product.price)}). Apakah masih tersedia?`;
                window.open(`https://wa.me/6281380002803?text=${encodeURIComponent(msg)}`, '_blank');
            };
            document.getElementById('cartDetail').onclick = () => { addToCart(product); showToast(`${product.name} ditambahkan ke keranjang`); };
            showPage('detail');
        }
        
        function showPage(pageName) {
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            let target = document.getElementById(`${pageName}-page`);
            if(target) target.classList.add('active');
            
            document.querySelectorAll('.nav-item, .nav-icon, .logo-text').forEach(el => {
                if(el.getAttribute && el.getAttribute('data-page') === pageName) el.classList.add('active');
                else if(el.classList) el.classList.remove('active');
            });
            
            if(pageName === 'products') renderProducts();
            document.getElementById('navMenu')?.classList.remove('active');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        // Admin Panel
        function updateProductSelect() {
            let select = document.getElementById('productSelect');
            if(select) select.innerHTML = products.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
        }
        
        document.getElementById('adminToggle')?.addEventListener('click', () => {
            let panel = document.getElementById('adminPanel');
            panel.classList.toggle('active');
            if(panel.classList.contains('active')) updateProductSelect();
        });
        document.getElementById('closeAdmin')?.addEventListener('click', () => document.getElementById('adminPanel').classList.remove('active'));
        document.getElementById('saveProductBtn')?.addEventListener('click', () => {
            let id = parseInt(document.getElementById('productSelect').value);
            let product = products.find(p => p.id === id);
            let newName = document.getElementById('editName').value;
            let newPrice = parseInt(document.getElementById('editPrice').value);
            let newImage = document.getElementById('editImage').value;
            if(product) {
                if(newName) product.name = newName;
                if(newPrice && !isNaN(newPrice)) { product.price = newPrice; product.priceFormatted = formatPrice(newPrice); }
                if(newImage) product.image = newImage;
                saveProducts();
                renderProducts();
                showToast('Produk berhasil diperbarui!');
                document.getElementById('editName').value = '';
                document.getElementById('editPrice').value = '';
                document.getElementById('editImage').value = '';
                document.getElementById('adminPanel').classList.remove('active');
            }
        });
        
        // Event Listeners
        document.getElementById('navToggler').addEventListener('click', () => document.getElementById('navMenu').classList.toggle('active'));
        document.querySelectorAll('.nav-item, .nav-icon, .logo-text').forEach(el => {
            el.addEventListener('click', (e) => {
                let page = el.getAttribute('data-page');
                if(page) showPage(page);
            });
        });
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeCategory = btn.dataset.category;
                renderProducts();
            });
        });
        document.querySelectorAll('.cta-button').forEach(btn => {
            btn.addEventListener('click', () => {
                let page = btn.getAttribute('data-page');
                if(page) showPage(page);
            });
        });
        document.querySelectorAll('.stat-item').forEach(el => {
            if(el.dataset.page) el.addEventListener('click', () => showPage(el.dataset.page));
        });
        
        let searchInput = document.getElementById('searchInput'), clearBtn = document.getElementById('clearSearch');
        if(searchInput) {
            searchInput.addEventListener('input', (e) => {
                searchQuery = e.target.value;
                if(clearBtn) clearBtn.style.display = searchQuery ? 'block' : 'none';
                renderProducts();
            });
        }
        if(clearBtn) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchQuery = '';
                clearBtn.style.display = 'none';
                renderProducts();
            });
        }
        
        // Cart Event Listeners
        document.getElementById('cartToggle').addEventListener('click', () => {
            document.getElementById('cartSidebar').classList.add('active');
            document.getElementById('cartOverlay').classList.add('active');
        });
        document.getElementById('closeCart').addEventListener('click', () => {
            document.getElementById('cartSidebar').classList.remove('active');
            document.getElementById('cartOverlay').classList.remove('active');
        });
        document.getElementById('cartOverlay').addEventListener('click', () => {
            document.getElementById('cartSidebar').classList.remove('active');
            document.getElementById('cartOverlay').classList.remove('active');
        });
        document.getElementById('checkoutBtn').addEventListener('click', () => {
            if(cart.length === 0) { showToast('Keranjang masih kosong'); return; }
            let msg = 'Halo, saya ingin melakukan pemesanan:\n\n';
            let total = 0;
            cart.forEach(i => {
                let itemTotal = i.price * i.quantity;
                total += itemTotal;
                msg += `• ${i.name} x${i.quantity} = ${formatPrice(itemTotal)}\n`;
            });
            msg += `\n*Total: ${formatPrice(total)}*\n\nMohon info stok dan estimasi pengiriman.`;
            window.open(`https://wa.me/6281380002803?text=${encodeURIComponent(msg)}`, '_blank');
        });
        
        updateCartUI();
        renderProducts();
    </script>
</body>
</html>