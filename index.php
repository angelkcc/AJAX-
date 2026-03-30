<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Angel — Premium Lifestyle Store</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300&display=swap" rel="stylesheet" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #ffffff;
      color: #1a1a1a;
      line-height: 1.4;
    }

    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 32px;
    }

    /* Announcement Bar */
    .announcement-bar {
      background: #1a1a1a;
      color: #f5f5f5;
      text-align: center;
      padding: 10px 16px;
      font-size: 0.85rem;
      letter-spacing: 0.3px;
    }

    /* Header */
    .site-header {
      background: white;
      border-bottom: 1px solid #eaeef2;
      padding: 16px 0;
      position: sticky;
      top: 0;
      z-index: 100;
      background-color: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(2px);
    }

    .header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }

    .header-logo {
      text-decoration: none;
      flex-shrink: 0;
    }

    .logo-text {
      font-size: 1.8rem;
      font-weight: 600;
      letter-spacing: -0.02em;
      color: #1a1a1a;
    }

    .logo-text span {
      color: #c49a6c;
    }

    .logo-tagline {
      font-size: 0.7rem;
      font-weight: 400;
      color: #6c6f78;
      display: block;
      letter-spacing: 0.8px;
      margin-top: -4px;
    }

    /* Search */
    .header-search {
      flex: 1;
      max-width: 440px;
      position: relative;
    }

    .search-input-wrap {
      position: relative;
      width: 100%;
    }

    .search-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      width: 18px;
      height: 18px;
      color: #8f939b;
      pointer-events: none;
    }

    #search-input {
      width: 100%;
      padding: 12px 40px 12px 42px;
      border-radius: 48px;
      border: 1px solid #e2e6ea;
      background: #fefefe;
      font-size: 0.9rem;
      transition: all 0.2s ease;
      font-family: inherit;
    }

    #search-input:focus {
      outline: none;
      border-color: #c49a6c;
      box-shadow: 0 0 0 3px rgba(196, 154, 108, 0.1);
    }

    .search-clear-btn {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: #8f939b;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 4px;
    }

    .search-clear-btn.visible {
      display: flex;
    }

    /* Search Dropdown */
    .search-dropdown {
      position: absolute;
      top: calc(100% + 8px);
      left: 0;
      width: 100%;
      background: white;
      border-radius: 24px;
      box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(0, 0, 0, 0.02);
      z-index: 200;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-6px);
      transition: all 0.2s ease;
    }

    .search-dropdown.active {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .dropdown-header {
      padding: 14px 18px;
      border-bottom: 1px solid #f0f2f4;
      display: flex;
      justify-content: space-between;
      font-size: 0.8rem;
      color: #6c6f78;
    }

    .dropdown-list {
      list-style: none;
      max-height: 380px;
      overflow-y: auto;
    }

    .dropdown-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 18px;
      cursor: pointer;
      transition: background 0.15s;
      border-bottom: 1px solid #f8f9fa;
    }

    .dropdown-item:hover {
      background: #faf7f2;
    }

    .dropdown-item.active {
      background: #f5efe8;
    }

    .dropdown-item-img {
      width: 48px;
      height: 48px;
      background: #f3f4f6;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      flex-shrink: 0;
    }

    .dropdown-item-info {
      flex: 1;
    }

    .dropdown-item-name {
      font-weight: 500;
      font-size: 0.9rem;
      margin-bottom: 4px;
    }

    .dropdown-item-category {
      font-size: 0.7rem;
      color: #8b8f98;
    }

    .dropdown-item-price {
      font-weight: 600;
      color: #1a1a1a;
      font-size: 0.9rem;
    }

    .dropdown-empty {
      padding: 40px 20px;
      text-align: center;
      color: #8f939b;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
    }

    .dropdown-footer {
      padding: 12px 18px;
      border-top: 1px solid #f0f2f4;
      text-align: right;
    }

    .dropdown-footer-link {
      font-size: 0.8rem;
      color: #c49a6c;
      text-decoration: none;
      font-weight: 500;
    }

    /* Header Actions */
    .header-actions {
      display: flex;
      gap: 18px;
      align-items: center;
    }

    .header-action-btn {
      color: #2c2e33;
      transition: color 0.2s;
      display: flex;
      text-decoration: none;
    }

    .header-action-btn svg {
      width: 22px;
      height: 22px;
    }

    .cart-badge {
      position: absolute;
      top: -8px;
      right: -12px;
      background: #c49a6c;
      color: white;
      font-size: 0.65rem;
      font-weight: 600;
      border-radius: 30px;
      padding: 2px 6px;
      min-width: 18px;
      text-align: center;
    }

    /* Navigation */
    .site-nav {
      border-bottom: 1px solid #edf0f2;
      background: white;
      padding: 0 0;
    }

    .nav-inner {
      display: flex;
      gap: 28px;
      overflow-x: auto;
      padding: 14px 0;
    }

    .nav-link {
      text-decoration: none;
      color: #4a4d55;
      font-weight: 500;
      font-size: 0.9rem;
      white-space: nowrap;
    }

    .nav-link.active {
      color: #c49a6c;
    }

    /* Hero */
    .hero {
      padding: 60px 0 80px;
      background: #fefaf5;
      position: relative;
    }

    .hero-inner {
      display: flex;
      align-items: center;
      gap: 48px;
      flex-wrap: wrap;
    }

    .hero-content {
      flex: 1;
    }

    .hero-eyebrow {
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      color: #c49a6c;
      margin-bottom: 16px;
    }

    .hero-title {
      font-size: 3.4rem;
      font-weight: 500;
      line-height: 1.2;
      margin-bottom: 20px;
    }

    .hero-title em {
      font-style: italic;
      font-weight: 300;
      color: #c49a6c;
    }

    .hero-subtitle {
      color: #5a5e68;
      margin-bottom: 32px;
      max-width: 460px;
    }

    .hero-cta-group {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
    }

    .btn-primary {
      background: #1a1a1a;
      color: white;
      padding: 12px 28px;
      border-radius: 40px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.2s;
    }

    .btn-ghost {
      border: 1px solid #ccc;
      padding: 12px 28px;
      border-radius: 40px;
      text-decoration: none;
      color: #1a1a1a;
      font-weight: 500;
    }

    .hero-image-area {
      flex: 1;
      display: flex;
      gap: 20px;
      justify-content: center;
    }

    .hero-card {
      background: white;
      border-radius: 28px;
      padding: 16px;
      width: 130px;
      box-shadow: 0 15px 30px -12px rgba(0,0,0,0.08);
    }

    .hero-card-img {
      background: #ede6dd;
      height: 120px;
      border-radius: 20px;
      margin-bottom: 12px;
    }

    .hero-card-label {
      font-size: 0.7rem;
      color: #c49a6c;
      font-weight: 500;
    }

    .hero-card-name {
      font-weight: 600;
      margin: 4px 0;
    }

    /* Trust Bar */
    .trust-bar {
      background: white;
      border-top: 1px solid #f0f0f0;
      border-bottom: 1px solid #f0f0f0;
      padding: 28px 0;
    }

    .trust-inner {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 24px;
    }

    .trust-item {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .trust-icon {
      width: 28px;
      height: 28px;
      color: #c49a6c;
    }

    .trust-text {
      display: flex;
      flex-direction: column;
    }

    .trust-text strong {
      font-size: 0.9rem;
    }

    .trust-text span {
      font-size: 0.75rem;
      color: #7a7e89;
    }

    /* Sections */
    .section {
      padding: 70px 0;
    }

    .section-alt {
      background: #fefcf9;
    }

    .section-header {
      text-align: center;
      margin-bottom: 48px;
    }

    .section-eyebrow {
      color: #c49a6c;
      font-size: 0.8rem;
      letter-spacing: 1px;
      margin-bottom: 8px;
    }

    .section-title {
      font-size: 2.2rem;
      font-weight: 500;
      margin-bottom: 12px;
    }

    .section-subtitle {
      color: #6c6f78;
    }

    /* Categories Grid */
    .categories-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 24px;
      justify-content: center;
    }

    .category-card {
      background: #faf8f5;
      padding: 28px 24px;
      border-radius: 32px;
      text-align: center;
      min-width: 150px;
      transition: 0.2s;
    }

    .category-icon {
      font-size: 2.8rem;
      margin-bottom: 12px;
    }

    .category-name {
      font-weight: 600;
      margin-bottom: 6px;
    }

    .category-count {
      font-size: 0.7rem;
      color: #8f939b;
    }

    /* Products Grid */
    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 32px;
    }

    .product-card {
      background: white;
      border-radius: 28px;
      overflow: hidden;
      transition: 0.25s;
      box-shadow: 0 2px 12px rgba(0,0,0,0.02);
    }

    .product-img-wrap {
      position: relative;
      background: #f7f3ee;
      padding: 24px;
      text-align: center;
    }

    .product-img-placeholder {
      font-size: 4rem;
    }

    .product-badge {
      position: absolute;
      top: 16px;
      left: 16px;
      background: white;
      padding: 4px 12px;
      border-radius: 40px;
      font-size: 0.7rem;
      font-weight: 600;
    }

    .product-badge.new {
      background: #c49a6c;
      color: white;
    }

    .product-badge.sale {
      background: #1a1a1a;
      color: white;
    }

    .product-wishlist-btn {
      position: absolute;
      top: 16px;
      right: 16px;
      background: white;
      border: none;
      border-radius: 40px;
      width: 32px;
      height: 32px;
      cursor: pointer;
    }

    .product-quick-add {
      position: absolute;
      bottom: 12px;
      left: 20px;
      right: 20px;
      background: rgba(0,0,0,0.7);
      color: white;
      text-align: center;
      padding: 8px;
      border-radius: 60px;
      font-size: 0.75rem;
      opacity: 0;
      transition: 0.2s;
    }

    .product-img-wrap:hover .product-quick-add {
      opacity: 1;
    }

    .product-info {
      padding: 20px;
    }

    .product-category {
      font-size: 0.7rem;
      color: #9b9ea8;
      margin-bottom: 6px;
    }

    .product-name {
      font-weight: 600;
      margin-bottom: 8px;
    }

    .product-price-row {
      display: flex;
      gap: 12px;
      align-items: baseline;
      margin-bottom: 8px;
    }

    .product-price {
      font-weight: 700;
    }

    .product-price-old {
      text-decoration: line-through;
      font-size: 0.8rem;
      color: #8f939b;
    }

    .product-rating {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.7rem;
    }

    .stars {
      color: #f5b342;
    }

    /* Banners */
    .banner-section {
      padding: 40px 0;
    }

    .banner-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }

    .banner-card {
      position: relative;
      border-radius: 28px;
      overflow: hidden;
      min-height: 280px;
      display: flex;
      align-items: flex-end;
    }

    .banner-bg {
      position: absolute;
      inset: 0;
      background-size: cover;
      background-position: center;
    }

    .banner-card-1 .banner-bg {
      background: #e2dcd2;
    }
    .banner-card-2 .banner-bg {
      background: #d9d2c6;
    }

    .banner-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(0deg, rgba(0,0,0,0.2), transparent);
    }

    .banner-content {
      position: relative;
      padding: 32px;
      color: #1a1a1a;
    }

    .banner-eyebrow {
      font-size: 0.7rem;
      letter-spacing: 1px;
    }

    .banner-title {
      font-size: 1.8rem;
      font-weight: 500;
      margin: 8px 0;
    }

    .banner-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #1a1a1a;
      text-decoration: none;
      font-weight: 500;
    }

    /* Testimonials */
    .testimonials-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 32px;
    }

    .testimonial-card {
      background: #fefcf9;
      padding: 28px;
      border-radius: 28px;
    }

    .testimonial-stars {
      color: #f5b342;
      margin-bottom: 18px;
    }

    .testimonial-text {
      font-size: 0.9rem;
      line-height: 1.5;
      margin-bottom: 24px;
    }

    .testimonial-author {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .author-avatar {
      width: 44px;
      height: 44px;
      background: #e9e2d8;
      border-radius: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
    }

    .author-name {
      font-weight: 600;
      font-size: 0.85rem;
    }

    .author-location {
      font-size: 0.7rem;
      color: #8f939b;
    }

    /* Newsletter */
    .newsletter-section {
      background: #faf7f2;
      padding: 70px 0;
      text-align: center;
    }

    .newsletter-inner {
      max-width: 580px;
      margin: 0 auto;
    }

    .newsletter-eyebrow {
      color: #c49a6c;
      margin-bottom: 12px;
    }

    .newsletter-title {
      font-size: 2rem;
      margin-bottom: 16px;
    }

    .newsletter-subtitle {
      color: #5a5e68;
      margin-bottom: 32px;
    }

    .newsletter-form {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .newsletter-input {
      flex: 1;
      padding: 14px 20px;
      border-radius: 60px;
      border: 1px solid #ddd;
      font-family: inherit;
    }

    .newsletter-btn {
      background: #1a1a1a;
      color: white;
      border: none;
      padding: 14px 32px;
      border-radius: 60px;
      font-weight: 500;
      cursor: pointer;
    }

    /* Footer */
    .site-footer {
      background: #0f0f0f;
      color: #e5e5e5;
      padding: 60px 0 30px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.5fr 1fr 1fr 1fr;
      gap: 40px;
      margin-bottom: 48px;
    }

    .footer-brand .logo-text {
      color: white;
    }

    .footer-brand p {
      margin: 18px 0;
      font-size: 0.85rem;
      opacity: 0.7;
    }

    .footer-social {
      display: flex;
      gap: 16px;
    }

    .social-btn {
      color: white;
      background: #232323;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
    }

    .footer-heading {
      font-weight: 600;
      margin-bottom: 20px;
      font-size: 1rem;
    }

    .footer-links {
      list-style: none;
    }

    .footer-links li {
      margin-bottom: 12px;
    }

    .footer-links a {
      color: #bcbcbc;
      text-decoration: none;
      font-size: 0.85rem;
    }

    .footer-bottom {
      border-top: 1px solid #2a2a2a;
      padding-top: 28px;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
    }

    .footer-payment {
      display: flex;
      gap: 12px;
    }

    .payment-badge {
      background: #232323;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.7rem;
    }

    @media (max-width: 880px) {
      .hero-inner { flex-direction: column; }
      .testimonials-grid { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
      .banner-grid { grid-template-columns: 1fr; }
      .categories-grid { gap: 12px; }
    }
  </style>
</head>
<body>

  <!-- Announcement Bar -->
  <div class="announcement-bar">
    Free shipping on orders over $75 &nbsp;&middot;&nbsp; Use code ANGEL20 for 20% off your first order
  </div>

  <!-- Header -->
  <header class="site-header">
    <div class="container">
      <div class="header-inner">

        <!-- Logo -->
        <a href="#" class="header-logo">
          <div>
            <span class="logo-text">angel<span>.</span></span>
            <span class="logo-tagline">Premium Shop</span>
          </div>
        </a>

        <!-- Search Bar -->
        <div class="header-search">
          <div class="search-input-wrap" >
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="search-input" placeholder="Search for products, brands, categories..." autocomplete="off" />
            <button class="search-clear-btn" id="search-clear" aria-label="Clear search">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
              </svg>
            </button>
          </div>

          <!-- Search Dropdown -->
          <div class="search-dropdown" id="search-dropdown">
           
            <div class="dropdown-header">
              <span class="dropdown-label">Results</span>
              <span class="dropdown-count" id="dropdown-count">0 products</span>
            </div>
            <ul class="dropdown-list" id="dropdown-list"></ul>
            <div class="dropdown-footer">
              <a href="#" class="dropdown-footer-link" id="dropdown-view-all">View all results &rarr;</a>
            </div>
          </div>
        </div>

        </div>
        <!-- Actions -->
        <div class="header-actions">
          <a href="#" class="header-action-btn" title="Account">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
          </a>
          <a href="#" class="header-action-btn" title="Wishlist">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
          </a>
          <a href="#" class="header-action-btn" title="Cart" style="position:relative;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
            <span class="cart-badge">3</span>
          </a>
        </div>

      </div>
    </div>
  </header>

  <!-- Navigation -->
  <nav class="site-nav">
    <div class="container">
      <div class="nav-inner">
        <a href="#" class="nav-link active">New Arrivals</a>
        <a href="#" class="nav-link">Women</a>
        <a href="#" class="nav-link">Men</a>
        <a href="#" class="nav-link">Accessories</a>
        <a href="#" class="nav-link">Home &amp; Living</a>
        <a href="#" class="nav-link">Beauty</a>
        <a href="#" class="nav-link">Sale</a>
        <a href="#" class="nav-link">Brands</a>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <div class="container">
      <div class="hero-inner">
        <div class="hero-content">
          <p class="hero-eyebrow">New Season Collection</p>
          <h1 class="hero-title">Dress with<br/><em>intention.</em><br/>Live with grace.</h1>
          <p class="hero-subtitle">Curated pieces for the modern wardrobe — timeless style meets everyday ease.</p>
          <div class="hero-cta-group">
            <a href="#" class="btn-primary">Shop Collection</a>
            <a href="#" class="btn-ghost">See Lookbook</a>
          </div>
        </div>
        <div class="hero-image-area">
          <div class="hero-card">
            <div class="hero-card-img"></div>
            <div class="hero-card-label">Featured</div>
            <div class="hero-card-name">Linen Summer Dress</div>
            <div class="hero-card-price">$128.00</div>
          </div>
          <div class="hero-card">
            <div class="hero-card-img"></div>
            <div class="hero-card-label">Trending</div>
            <div class="hero-card-name">Silk Blouse</div>
            <div class="hero-card-price">$89.00</div>
          </div>
          <div class="hero-card">
            <div class="hero-card-img"></div>
            <div class="hero-card-label">New</div>
            <div class="hero-card-name">Tailored Blazer</div>
            <div class="hero-card-price">$210.00</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Trust Bar -->
  <div class="trust-bar">
    <div class="container">
      <div class="trust-inner">
        <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg><div class="trust-text"><strong>Free Delivery</strong><span>On orders over $75</span></div></div>
        <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg><div class="trust-text"><strong>Easy Returns</strong><span>30-day free returns</span></div></div>
        <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg><div class="trust-text"><strong>Secure Payments</strong><span>SSL encrypted checkout</span></div></div>
        <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg><div class="trust-text"><strong>24/7 Support</strong><span>We're always here</span></div></div>
      </div>
    </div>
  </div>

  <!-- Categories -->
  <section class="section">
    <div class="container">
      <div class="section-header"><p class="section-eyebrow">Browse by Category</p><h2 class="section-title">Shop your style</h2><p class="section-subtitle">Explore our carefully curated collections</p></div>
      <div class="categories-grid">
        <div class="category-card"><div class="category-icon">👗</div><div class="category-name">Women</div><div class="category-count">482 products</div></div>
        <div class="category-card"><div class="category-icon">👔</div><div class="category-name">Men</div><div class="category-count">316 products</div></div>
        <div class="category-card"><div class="category-icon">👜</div><div class="category-name">Accessories</div><div class="category-count">204 products</div></div>
        <div class="category-card"><div class="category-icon">🏡</div><div class="category-name">Home &amp; Living</div><div class="category-count">138 products</div></div>
        <div class="category-card"><div class="category-icon">✨</div><div class="category-name">Beauty</div><div class="category-count">91 products</div></div>
      </div>
    </div>
  </section>

  <!-- New Arrivals -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header"><p class="section-eyebrow">Handpicked for you</p><h2 class="section-title">New Arrivals</h2><p class="section-subtitle">The latest additions to our collection</p></div>
      <div class="products-grid">
        <div class="product-card"><div class="product-img-wrap"><div class="product-img-placeholder">🧥</div><span class="product-badge new">New</span><button class="product-wishlist-btn"><svg width="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="product-quick-add">Quick Add</div></div><div class="product-info"><div class="product-category">Women / Outerwear</div><div class="product-name">Camel Wool Trench Coat</div><div class="product-price-row"><span class="product-price">$348.00</span></div><div class="product-rating"><div class="stars">★★★★★</div><span>(124)</span></div></div></div>
        <div class="product-card"><div class="product-img-wrap"><div class="product-img-placeholder">👗</div><span class="product-badge sale">Sale</span><button class="product-wishlist-btn"><svg width="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="product-quick-add">Quick Add</div></div><div class="product-info"><div class="product-category">Women / Dresses</div><div class="product-name">Midi Wrap Linen Dress</div><div class="product-price-row"><span class="product-price">$96.00</span><span class="product-price-old">$140.00</span></div><div class="product-rating"><div class="stars">★★★★★</div><span>(89)</span></div></div></div>
        <div class="product-card"><div class="product-img-wrap"><div class="product-img-placeholder">👔</div><button class="product-wishlist-btn"><svg width="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="product-quick-add">Quick Add</div></div><div class="product-info"><div class="product-category">Men / Shirts</div><div class="product-name">Oxford Button-Down Shirt</div><div class="product-price-row"><span class="product-price">$85.00</span></div><div class="product-rating"><div class="stars">★★★★☆</div><span>(62)</span></div></div></div>
        <div class="product-card"><div class="product-img-wrap"><div class="product-img-placeholder">👜</div><span class="product-badge new">New</span><button class="product-wishlist-btn"><svg width="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="product-quick-add">Quick Add</div></div><div class="product-info"><div class="product-category">Accessories / Bags</div><div class="product-name">Structured Leather Tote</div><div class="product-price-row"><span class="product-price">$224.00</span></div><div class="product-rating"><div class="stars">★★★★★</div><span>(201)</span></div></div></div>
      </div>
    </div>
  </section>

  <!-- Banners -->
  <section class="banner-section"><div class="container"><div class="banner-grid"><div class="banner-card banner-card-1"><div class="banner-bg"></div><div class="banner-overlay"></div><div class="banner-content"><p class="banner-eyebrow">Limited Time</p><h3 class="banner-title">End of Season<br/>Sale — Up to 50%</h3><a href="#" class="banner-link">Shop Sale →</a></div></div><div class="banner-card banner-card-2"><div class="banner-bg"></div><div class="banner-content"><p class="banner-eyebrow">Just In</p><h3 class="banner-title">Summer<br/>Lookbook 2025</h3><a href="#" class="banner-link">Explore →</a></div></div></div></div></section>

  <!-- Bestsellers -->
  <section class="section section-alt"><div class="container"><div class="section-header"><p class="section-eyebrow">Most Loved</p><h2 class="section-title">Bestsellers</h2><p class="section-subtitle">What our customers can't stop buying</p></div><div class="products-grid"><div class="product-card"><div class="product-img-wrap"><div class="product-img-placeholder">🧣</div><button class="product-wishlist-btn"><svg width="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="product-quick-add">Quick Add</div></div><div class="product-info"><div class="product-category">Accessories</div><div class="product-name">Cashmere Knit Scarf</div><div class="product-price-row"><span class="product-price">$74.00</span></div><div class="product-rating"><div class="stars">★★★★★</div><span>(318)</span></div></div></div><div class="product-card"><div class="product-img-wrap"><div class="product-img-placeholder">👟</div><button class="product-wishlist-btn"><svg width="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="product-quick-add">Quick Add</div></div><div class="product-info"><div class="product-category">Women / Footwear</div><div class="product-name">Minimalist Leather Loafers</div><div class="product-price-row"><span class="product-price">$162.00</span></div><div class="product-rating"><div class="stars">★★★★★</div><span>(447)</span></div></div></div><div class="product-card"><div class="product-img-wrap"><div class="product-img-placeholder">🕯️</div><span class="product-badge new">New</span><button class="product-wishlist-btn"><svg width="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="product-quick-add">Quick Add</div></div><div class="product-info"><div class="product-category">Home &amp; Living</div><div class="product-name">Amber Soy Wax Candle Set</div><div class="product-price-row"><span class="product-price">$48.00</span></div><div class="product-rating"><div class="stars">★★★★★</div><span>(184)</span></div></div></div><div class="product-card"><div class="product-img-wrap"><div class="product-img-placeholder">🧴</div><button class="product-wishlist-btn"><svg width="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></button><div class="product-quick-add">Quick Add</div></div><div class="product-info"><div class="product-category">Beauty</div><div class="product-name">Vitamin C Brightening Serum</div><div class="product-price-row"><span class="product-price">$56.00</span></div><div class="product-rating"><div class="stars">★★★★★</div><span>(529)</span></div></div></div></div></div></section>

  <!-- Testimonials -->
  <section class="section"><div class="container"><div class="section-header"><p class="section-eyebrow">Our Community</p><h2 class="section-title">What customers say</h2></div><div class="testimonials-grid"><div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><p class="testimonial-text">"The quality is incredible — I ordered a linen dress and it arrived beautifully packaged. Fits perfectly and the fabric feels so luxurious."</p><div class="testimonial-author"><div class="author-avatar">SL</div><div><div class="author-name">Sarah L.</div><div class="author-location">New York, USA</div></div></div></div><div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><p class="testimonial-text">"Fastest delivery I've experienced. The trench coat is exactly as shown — structured, elegant, and worth every penny."</p><div class="testimonial-author"><div class="author-avatar">MC</div><div><div class="author-name">Marco C.</div><div class="author-location">London, UK</div></div></div></div><div class="testimonial-card"><div class="testimonial-stars">★★★★★</div><p class="testimonial-text">"I've been shopping at Angel for two years now. The curation is always on point and the customer service team is genuinely helpful."</p><div class="testimonial-author"><div class="author-avatar">AK</div><div><div class="author-name">Aiko K.</div><div class="author-location">Tokyo, Japan</div></div></div></div></div></div></section>

  <!-- Newsletter -->
  <section class="newsletter-section"><div class="container"><div class="newsletter-inner"><p class="newsletter-eyebrow">Stay in the loop</p><h2 class="newsletter-title">Curated style, delivered to your inbox</h2><p class="newsletter-subtitle">Get exclusive access to new arrivals, private sales, and style inspiration — no spam, ever.</p><div class="newsletter-form"><input type="email" class="newsletter-input" placeholder="Your email address" /><button class="newsletter-btn">Subscribe</button></div></div></div></section>

  <!-- Footer -->
  <footer class="site-footer"><div class="container"><div class="footer-grid"><div class="footer-brand"><span class="logo-text">angel<span>.</span></span><p>A carefully curated destination for modern fashion and lifestyle — where every piece is chosen with intention and quality in mind.</p><div class="footer-social"><a href="#" class="social-btn">📷</a><a href="#" class="social-btn">📌</a><a href="#" class="social-btn">🐦</a></div></div><div><div class="footer-heading">Shop</div><ul class="footer-links"><li><a href="#">New Arrivals</a></li><li><a href="#">Women's Collection</a></li><li><a href="#">Men's Collection</a></li><li><a href="#">Accessories</a></li><li><a href="#">Sale</a></li></ul></div><div><div class="footer-heading">Help</div><ul class="footer-links"><li><a href="#">Shipping</a></li><li><a href="#">Returns</a></li><li><a href="#">Size Guide</a></li><li><a href="#">Contact Us</a></li></ul></div><div><div class="footer-heading">Company</div><ul class="footer-links"><li><a href="#">About</a></li><li><a href="#">Sustainability</a></li><li><a href="#">Privacy</a></li><li><a href="#">Terms</a></li></ul></div></div><div class="footer-bottom"><p>&copy; 2025 Angel. All rights reserved.</p><div class="footer-payment"><span>VISA</span><span>MC</span><span>AMEX</span></div></div></div></footer>
  <script>
    const searchInput = document.getElementById('search-input');
    searchInput.addEventListener("input",function(event){
        let searchText=searchInput.value;
        document.getElementById("dropdown-list").innerHTML="<p>Searching...</p>";
        document.getElementById("dropdown-list").style.display="block";
        //ajax request
        const xhr= new XMLHttpRequest();
        xhr.open("GET","/api/search.php?q=" + searchText,true);
        xhr.send();

        xhr.onreadystatechange=function(){
          
            
            if(this.readyState==4 && this.status==200){
               // console.log(this.responseText); 
                const res=JSON.parse(this.responseText); //to change into object so now each product is an object and we can access its properties
                console.log(res);
                let allItemsHtml="";
                res.forEach(function(item){
                    const itemHTML=` 
                    <div class="dropdown-item">
                    <img class="dropdown-item-img" src="${item.image_url}" alt="">
                    <div class="dropdown-info">
                        <div class="dropdown-name">${item.name}</div>
                        <div class="product-price">${item.price}</div>
                        <div class="product-category">${item.category}</div>
                    </div>
                 </div>`;
                 allItemsHtml+=itemHTML;
                 document.getElementById("dropdown-list").innerHTML=allItemsHtml;
                 document.getElementById("search-dropdown").classList.add("active");
                 //to remove the focus on the search input after getting the results


                })
            }
        }
        
    });
  </script>
  </body>
</html>