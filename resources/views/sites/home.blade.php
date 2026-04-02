<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinical Nutrition | Gulf Pharmacy UAE</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Serif+Display:ital@0;1&display=swap"
        rel="stylesheet">
    <!-- Font Awesome / Icons replacement -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    <style>
        :root {
            --primary-navy: #003366;
            --primary-teal: #007A78;
            --teal-accent: #00A99D;
            --accent-gold: #C8973A;
            --bg-light: #F5F9FC;
            --white: #FFFFFF;
            --text-main: #1A2A3A;
            --text-muted: #607080;
            --border-soft: #E0E8ED;
            --navy-dark: #001829;
            --hero-gradient: linear-gradient(135deg, #001A33 0%, #003366 100%);
            --transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text-main);
            background-color: var(--white);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3 {
            font-family: 'DM Serif Display', serif;
            font-weight: 400;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: var(--transition);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- NAVIGATION --- */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-soft);
        }

        .nav-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'DM Serif Display', serif;
            font-size: 26px;
            color: var(--primary-navy);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo span {
            color: var(--primary-teal);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            border-radius: 100px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: var(--transition);
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--primary-teal);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-navy);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 122, 120, 0.2);
        }

        /* --- INTERACTIVE PROTOCOL GENERATOR --- */
        .quiz-section {
            padding: 100px 0;
            background: var(--white);
            border-top: 1px solid var(--border-soft);
        }

        .quiz-container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--bg-light);
            border-radius: 40px;
            padding: 60px;
            border: 1px solid var(--border-soft);
            text-align: center;
        }

        .quiz-step {
            display: none;
            animation: fadeIn 0.5s ease both;
        }

        .quiz-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .quiz-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 40px 0;
        }

        .quiz-option {
            background: var(--white);
            padding: 30px;
            border-radius: 20px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: var(--transition);
            text-align: left;
        }

        .quiz-option:hover {
            border-color: var(--primary-teal);
            transform: translateY(-4px);
        }

        .quiz-option.selected {
            border-color: var(--primary-teal);
            background: rgba(0, 122, 120, 0.05);
        }

        .quiz-option h4 {
            margin-bottom: 8px;
            color: var(--primary-navy);
        }

        .quiz-option p {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* --- SUPPLEMENT CARD --- */
        #supplementCard {
            display: none;
            background: var(--white);
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 30px 60px rgba(0, 51, 102, 0.1);
            border: 1px solid var(--primary-teal);
            text-align: left;
            margin-top: 40px;
            position: relative;
            overflow: hidden;
        }

        #supplementCard::before {
            content: 'OFFICIAL PROTOCOL';
            position: absolute;
            top: 20px;
            right: -40px;
            background: var(--primary-teal);
            color: white;
            padding: 8px 100px;
            transform: rotate(45deg);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border-soft);
            padding-bottom: 20px;
        }

        .card-id {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 700;
        }

        .recommendation-list {
            list-style: none;
            margin: 24px 0;
        }

        .recommendation-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: var(--bg-light);
            border-radius: 12px;
            margin-bottom: 12px;
        }

        /* --- MARKETPLACE FEEL --- */
        .live-market-indicators {
            display: flex;
            gap: 20px;
            margin-bottom: 24px;
        }

        .market-tag {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 122, 120, 0.1);
            color: var(--primary-teal);
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 700;
        }

        /* --- HERO --- */
        .hero {
            height: 95vh;
            min-height: 800px;
            background: #001A33;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            color: var(--white);
            overflow: hidden;
            padding-top: 80px;
            text-align: center;
        }

        .mesh-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(at 0% 0%, rgba(0, 122, 120, 0.2) 0, transparent 50%),
                radial-gradient(at 100% 0%, rgba(200, 151, 58, 0.1) 0, transparent 50%),
                radial-gradient(at 50% 100%, rgba(0, 51, 102, 0.4) 0, transparent 50%);
            z-index: 1;
        }

        .hero-bg-img {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 120%;
            /* Larger to accommodate parallax movement */
            height: 120%;
            object-fit: cover;
            opacity: 0.2;
            mix-blend-mode: overlay;
            z-index: 2;
            will-change: transform;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 900px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 82px;
            margin-bottom: 24px;
            line-height: 1;
            letter-spacing: -3px;
        }

        .hero h1 i {
            color: var(--teal-accent);
            font-style: italic;
        }

        .hero p {
            font-size: 22px;
            color: rgba(255, 255, 255, 0.7);
            margin: 0 auto 48px;
            font-weight: 300;
            max-width: 650px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            padding: 10px 24px;
            border-radius: 100px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--teal-accent);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .hero-trust {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 60px;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.9);
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background: #4ADE80;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
            box-shadow: 0 0 0 rgba(74, 222, 128, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(74, 222, 128, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(74, 222, 128, 0);
            }
        }

        /* --- TRUST GRID --- */
        .trust-grid {
            padding: 80px 0;
            background: var(--white);
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .info-card {
            padding: 40px;
            border-radius: 32px;
            background: var(--bg-light);
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .info-card:hover {
            background: var(--white);
            border-color: var(--primary-teal);
            box-shadow: 0 20px 50px rgba(0, 51, 102, 0.05);
            transform: translateY(-8px);
        }

        .info-card h3 {
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            font-size: 20px;
            margin: 24px 0 12px;
            color: var(--primary-navy);
        }

        .info-card p {
            font-size: 15px;
            color: var(--text-muted);
        }

        .symbol {
            color: var(--primary-teal);
            font-size: 32px;
        }

        /* --- PRODUCT SHOWCASE --- */
        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-header h2 {
            font-size: 48px;
            color: var(--primary-navy);
            margin-bottom: 20px;
        }

        .product-card {
            background: var(--white);
            border-radius: 40px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            margin-bottom: 40px;
            border: 1px solid var(--border-soft);
            transition: var(--transition);
        }

        .product-card:hover {
            box-shadow: 0 30px 60px rgba(0, 51, 102, 0.08);
            border-color: var(--primary-teal);
        }

        .product-visual {
            background: #F0F4F7;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
        }

        .visual-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
            filter: grayscale(0.2);
            transition: var(--transition);
        }

        .product-card:hover .visual-img {
            filter: grayscale(0);
            transform: scale(1.02);
        }

        .product-details {
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .product-category {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--primary-teal);
            margin-bottom: 16px;
        }

        .product-details h3 {
            font-size: 32px;
            margin-bottom: 20px;
            color: var(--primary-navy);
        }

        .product-bullets {
            list-style: none;
            margin-bottom: 40px;
        }

        .product-bullets li {
            margin-bottom: 12px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-bullets li span {
            color: var(--teal-accent);
            font-size: 20px;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .price {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-navy);
        }

        .price span {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
        }

        /* --- LIFESTYLE BREAK --- */
        .lifestyle-section {
            padding: 120px 0;
            background: var(--primary-navy);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .lifestyle-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .lifestyle-img {
            border-radius: 40px;
            width: 100%;
            aspect-ratio: 1;
            object-fit: cover;
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.3);
        }

        /* --- FAQ --- */
        .faq-section {
            padding: 100px 0;
            background: var(--bg-light);
        }

        .faq-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .faq-item {
            background: var(--white);
            margin-bottom: 16px;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border-soft);
        }

        .faq-trigger {
            width: 100%;
            padding: 24px 32px;
            background: none;
            border: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-navy);
            text-align: left;
        }

        .faq-content {
            padding: 0 32px;
            height: 0;
            overflow: hidden;
            transition: all 0.4s ease;
            color: var(--text-muted);
            font-size: 16px;
        }

        .faq-item.open .faq-content {
            padding-bottom: 32px;
            height: auto;
        }

        .faq-item.open .faq-trigger span {
            transform: rotate(180deg);
        }

        /* --- PHARMACIST FLOAT --- */
        .pharmacist-bar {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            background: var(--white);
            padding: 8px 8px 8px 24px;
            border-radius: 100px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 15px 40px rgba(0, 51, 102, 0.15);
            border: 1px solid var(--border-soft);
            animation: floatIn 1s cubic-bezier(0.19, 1, 0.22, 1) both;
        }

        .avatar-group {
            position: relative;
            width: 44px;
            height: 44px;
        }

        .avatar-group img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .online-status {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 12px;
            height: 12px;
            background: #4ADE80;
            border: 2px solid var(--white);
            border-radius: 50%;
        }

        @keyframes floatIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* --- FOOTER --- */
        footer {
            background: var(--navy-dark);
            padding: 80px 0 40px;
            color: var(--white);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 100px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 60px;
            margin-bottom: 40px;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .hero h1 {
                font-size: 48px;
            }

            .grid-3 {
                grid-template-columns: 1fr 1fr;
            }

            .product-card {
                grid-template-columns: 1fr;
            }

            .lifestyle-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            .hero {
                text-align: center;
            }

            .hero-trust {
                justify-content: center;
                flex-wrap: wrap;
            }

            .grid-3 {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 0 24px;
            }
        }
    </style>
</head>

<body>

    <!-- NAV -->
    <nav>
        <div class="container nav-inner">
            <a href="#" class="logo">
                Gulf <span>Pharmacy</span>
            </a>
            <div class="nav-links" style="display: flex; gap: 40px;">
                <a href="#solutions"
                    style="text-decoration: none; color: var(--text-main); font-weight: 500; font-size: 15px;">Clinical
                    Solutions</a>
                <a href="#faq"
                    style="text-decoration: none; color: var(--text-main); font-weight: 500; font-size: 15px;">Resources</a>
            </div>
            <a href="#solutions" class="btn btn-primary">Shop Medical Nutrition</a>
        </div>
    </nav>

    <!-- HERO -->
    <header class="hero">
        <div class="mesh-gradient"></div>
        <img src="assets/recovery.png" class="hero-bg-img" alt="Dubai Modern Recovery">
        <div class="container">
            <div class="hero-content reveal parallax" data-speed="-0.1">
                <div class="hero-badge">
                    <span class="pulse-dot"></span> 24/7 Dubai Marketplace Active
                </div>
                <h1>Advanced Nutrition. <i>Personalized</i> & Instant.</h1>
                <p>Gulf Pharmacy is your 24/7 dedicated nutrition marketplace. Get your personalized clinical protocol
                    generated by our experts and verified for your specific nutritional requirements.</p>
                <div style="display: flex; gap: 24px; justify-content: center;">
                    <a href="#protocol" class="btn btn-primary" style="padding: 18px 48px; font-size: 17px;">Generate My
                        Protocol</a>
                    <a href="#solutions" class="btn"
                        style="background: rgba(255,255,255,0.1); color: var(--white); padding: 18px 48px;">Browse
                        Marketplace</a>
                </div>
                <div class="hero-trust">
                    <div class="trust-item"><span class="material-symbols-outlined"
                            style="color:var(--teal-accent);">verified</span> MOHAP Registered</div>
                    <div class="trust-item"><span class="material-symbols-outlined"
                            style="color:var(--teal-accent);">support_agent</span> Expert Clinical Support</div>
                    <div class="trust-item"><span class="material-symbols-outlined"
                            style="color:var(--teal-accent);">health_and_safety</span> Certified Dubai Hub</div>
                </div>
            </div>
        </div>
    </header>

    <!-- INTERACTIVE PROTOCOL SECTION -->
    <section id="protocol" class="quiz-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="product-category">Interactive Clinical Advisor</span>
                <h2>Find Your Specialized Solution</h2>
                <p>Answer 3 quick clinical questions to generate your personalized Clinical Nutrition Supplement Card.
                </p>
                </p>
            </div>

            <div class="quiz-container reveal">
                <!-- Step 1: Health Goal -->
                <div id="step-1" class="quiz-step active">
                    <h3>What is your primary clinical need?</h3>
                    <div class="quiz-options">
                        <div class="quiz-option" onclick="selectQuizOption(1, 'recovery')">
                            <span class="material-symbols-outlined symbol">healing</span>
                            <h4>Post-Surgery Recovery</h4>
                            <p>Fast-track tissue repair and energy restoration.</p>
                        </div>
                        <div class="quiz-option" onclick="selectQuizOption(1, 'oncology')">
                            <span class="material-symbols-outlined symbol">vital_signs</span>
                            <h4>Oncology Support</h4>
                            <p>Maintain weight and strength during treatments.</p>
                        </div>
                        <div class="quiz-option" onclick="selectQuizOption(1, 'diabetes')">
                            <span class="material-symbols-outlined symbol">bloodtype</span>
                            <h4>Diabetes Management</h4>
                            <p>Control blood sugar with specialized nutrition.</p>
                        </div>
                        <div class="quiz-option" onclick="selectQuizOption(1, 'elderly')">
                            <span class="material-symbols-outlined symbol">family_history</span>
                            <h4>Elderly Vitality</h4>
                            <p>Combat age-related appetite loss and frailty.</p>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Patient Form -->
                <div id="step-2" class="quiz-step">
                    <h3>Confirm your details</h3>
                    <p>This information helps us tailor the protocol for Dubai's clinical guidelines.</p>
                    <div style="margin-top: 30px; display: grid; gap: 20px; text-align: left;">
                        <div>
                            <label style="display:block; margin-bottom:8px; font-weight:600; font-size:14px;">Full
                                Name</label>
                            <input type="text" id="quizName" placeholder="Enter your name"
                                style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--border-soft); outline:none;">
                        </div>
                        <div>
                            <label style="display:block; margin-bottom:8px; font-weight:600; font-size:14px;">Contact
                                Email for Report</label>
                            <input type="email" id="quizEmail" placeholder="you@example.com"
                                style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--border-soft); outline:none;">
                        </div>
                    </div>
                    <div style="margin-top:40px;">
                        <button class="btn btn-primary" style="width:100%" onclick="generateSupplementCard()">Generate
                            My Protocol Card</button>
                    </div>
                </div>

                <!-- Step 3: Result -->
                <div id="step-3" class="quiz-step">
                    <div id="supplementCard">
                        <div class="card-header">
                            <div>
                                <h3 id="cardTitle" style="color:var(--primary-navy); font-size:24px;">Nutrition Protocol
                                </h3>
                                <p class="card-id">ID: GULF-CLINICAL-<span id="cardID">0000</span></p>
                            </div>
                            <div style="text-align:right;">
                                <div
                                    style="display:flex; align-items:center; gap:8px; color:var(--primary-teal); font-weight:700;">
                                    <span class="material-symbols-outlined" style="font-size:20px;">verified</span>
                                    Pharmacist Verified
                                </div>
                            </div>
                        </div>

                        <div id="cardContent">
                            <p style="font-size:15px; margin-bottom:20px;">Based on your assessment, here is your
                                specialized nutrition plan from the Gulf Pharmacy 24/7 Marketplace:</p>

                            <div class="recommendation-list" id="recommendations">
                                <!-- Dynamic items here -->
                            </div>

                            <div style="background:var(--bg-light); padding:20px; border-radius:16px; margin-top:30px;">
                                <h5 style="margin-bottom:8px;">Marketplace Instructions:</h5>
                                <p style="font-size:13px; color:var(--text-muted);">Use for minimum 4 weeks. Order via
                                    your Marketplace ID to receive expert-verified clinical supplements. Available 24/7
                                    across UAE.</p>
                            </div>

                            <div style="margin-top:30px; display:flex; gap:16px;">
                                <button class="btn btn-primary"
                                    onclick="alert('Proceeding to bulk checkout with your protocol...')">Order My
                                    Protocol Now</button>
                                <button class="btn" onclick="window.print()"
                                    style="background:var(--bg-light); color:var(--primary-navy);">Download PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CORE BENEFITS -->
    <section class="trust-grid">
        <div class="container">
            <div class="grid-3">
                <div class="info-card reveal">
                    <span class="material-symbols-outlined symbol">shield_with_heart</span>
                    <h3>Specialist Formulas</h3>
                    <p>Evidence-based nutrition systems tailored for complex clinical requirements and rapid recovery.
                    </p>
                </div>
                <div class="info-card reveal" style="transition-delay: 0.1s;">
                    <span class="material-symbols-outlined symbol">verified_user</span>
                    <h3>Certified Genuine</h3>
                    <p>Every product is sourced directly from manufacturers and stored in controlled clinical
                        facilities.</p>
                </div>
                <div class="info-card reveal" style="transition-delay: 0.2s;">
                    <span class="material-symbols-outlined symbol">ac_unit</span>
                    <h3>Cold-Chain Integrity</h3>
                    <p>Temperature-sensitive nutrition is stored and handled under strict clinical conditions to ensure
                        potency.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SOLUTIONS GRID -->
    <section id="solutions" style="padding: 100px 0;">
        <div class="container">
            <div class="section-header reveal">
                <h2>Precision Nutrition Range</h2>
                <p>Targeted solutions for specific clinical needs, recommended by leading UAE clinicians.</p>
            </div>

            <!-- Product 1 -->
            <div class="product-card reveal">
                <div class="product-visual">
                    <img src="https://images.unsplash.com/photo-1579152276503-68fe2830c9bb?auto=format&fit=crop&q=80&w=800"
                        class="visual-img" alt="Fresubin 2Kcal">
                </div>
                <div class="product-details">
                    <span class="product-category">Recovery & Vitality</span>
                    <h3>Fresubin 2Kcal Drink</h3>
                    <p style="color: var(--text-muted); margin-bottom: 30px;">High energy density (400kcal/bottle)
                        designed for patients with high energy needs or fluid restriction.</p>
                    <ul class="product-bullets">
                        <li><span class="material-symbols-outlined">check_circle</span> 20g Protein for muscle
                            maintenance</li>
                        <li><span class="material-symbols-outlined">check_circle</span> 2Kcal/ml formulation</li>
                        <li><span class="material-symbols-outlined">check_circle</span> Vitamin D & Calcium enriched
                        </li>
                    </ul>
                    <div class="product-footer">
                        <div class="price">25.00 <span>AED / Unit</span></div>
                        <button class="btn btn-primary" onclick="alert('Proceeding to Gulf Pharmacy Checkout...')">Add
                            to Protocol</button>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card reveal">
                <div class="product-details">
                    <span class="product-category">Specialized Oncology Care</span>
                    <h3>Supportan Drink</h3>
                    <p style="color: var(--text-muted); margin-bottom: 30px;">Unique oncology-focused nutrition with
                        high protein and EPA (Omega-3) to combat treatment-related weight loss.</p>
                    <ul class="product-bullets">
                        <li><span class="material-symbols-outlined">check_circle</span> Enriched with Fish Oil (EPA+DHA)
                        </li>
                        <li><span class="material-symbols-outlined">check_circle</span> Low Carbohydrate profile</li>
                        <li><span class="material-symbols-outlined">check_circle</span> Complete anti-oxidant blend</li>
                    </ul>
                    <div class="product-footer">
                        <div class="price">35.00 <span>AED / Unit</span></div>
                        <button class="btn btn-primary" onclick="alert('Proceeding to Gulf Pharmacy Checkout...')">Add
                            to Protocol</button>
                    </div>
                </div>
                <div class="product-visual">
                    <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&q=80&w=800"
                        class="visual-img" alt="Supportan Drink">
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card reveal">
                <div class="product-visual">
                    <img src="https://images.unsplash.com/photo-1512069772995-ec65ed45afd6?auto=format&fit=crop&q=80&w=800"
                        class="visual-img" alt="Glucerna SR">
                </div>
                <div class="product-details">
                    <span class="product-category">Advanced Glycemic Control</span>
                    <h3>Glucerna SR Powder</h3>
                    <p style="color: var(--text-muted); margin-bottom: 30px;">Scientifically designed slow-release
                        carbohydrate system to manage blood sugar responses effectively.</p>
                    <ul class="product-bullets">
                        <li><span class="material-symbols-outlined">check_circle</span> Low Glycemic Index formula</li>
                        <li><span class="material-symbols-outlined">check_circle</span> Chronic care management</li>
                        <li><span class="material-symbols-outlined">check_circle</span> 26 Essential vitamins & minerals
                        </li>
                    </ul>
                    <div class="product-footer">
                        <div class="price">68.00 <span>AED / Tin</span></div>
                        <button class="btn btn-primary" onclick="alert('Proceeding to Gulf Pharmacy Checkout...')">Add
                            to Protocol</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- LIFESTYLE / PERSON SECTION -->
    <section class="lifestyle-section" style="overflow: hidden;">
        <div class="container lifestyle-grid">
            <div class="reveal">
                <div style="overflow:hidden; border-radius:40px;">
                    <img src="assets/lifestyle.png" class="lifestyle-img parallax" data-speed="0.15"
                        alt="Premium Care in Dubai" style="transform:scale(1.1); will-change:transform;">
                </div>
            </div>
            <div class="reveal">
                <h2 style="font-size: 44px; margin-bottom: 24px;">Care That Feels Like <i>Home</i>.</h2>
                <p style="font-size: 18px; color: rgba(255,255,255,0.8); margin-bottom: 40px;">Recovery in the UAE
                    deserves a standard of care that matches our lifestyle. We bridge the gap between hospital protocols
                    and home comfort with premium nutrition delivered on your schedule.</p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div>
                        <h4 style="color: var(--teal-accent); margin-bottom: 10px;">98%</h4>
                        <p style="font-size: 14px; opacity: 0.7;">Satisfaction rate from Dubai home-care patients.</p>
                    </div>
                    <div>
                        <h4 style="color: var(--teal-accent); margin-bottom: 10px;">24/7</h4>
                        <p style="font-size: 14px; opacity: 0.7;">Expert pharmacist support for nutritional guidance.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="faq-section">
        <div class="container">
            <div class="section-header reveal">
                <h2>Guidance & Resources</h2>
            </div>
            <div class="faq-container">
                <div class="faq-item reveal">
                    <button class="faq-trigger" onclick="this.parentElement.classList.toggle('open')">
                        Do I need a doctor's prescription for these?
                        <span class="material-symbols-outlined">expand_more</span>
                    </button>
                    <div class="faq-content">
                        While these are clinical-grade supplements, they are classified as Specialized Nutrition
                        products in the UAE. No prescription is required for purchase, though consulting with your
                        dietitian is recommended for long-term protocols.
                    </div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-trigger" onclick="this.parentElement.classList.toggle('open')">
                        How do I know which supplement is right for me?
                        <span class="material-symbols-outlined">expand_more</span>
                    </button>
                    <div class="faq-content">
                        Our Interactive clinical advisor (found at the top of this page) is designed to provide
                        initial guidance. However, for a detailed clinical plan, you can chat with our licensed
                        pharmacists 24/7 via the expert bar below.
                    </div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-trigger" onclick="this.parentElement.classList.toggle('open')">
                        Can I return these products if the patient doesn't like the flavor?
                        <span class="material-symbols-outlined">expand_more</span>
                    </button>
                    <div class="faq-content">
                        Due to the specialized nature and strict environmental storage requirements for these
                        nutritional
                        products, once they leave our climate-controlled pharmacy, we cannot accept returns. We suggest
                        starting with a single bottle to test flavor preferences.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section style="padding: 120px 0; text-align: center; background: var(--white);">
        <div class="container reveal">
            <h2 style="font-size: 52px; color: var(--primary-navy); margin-bottom: 24px;">Start Your <i>Personalized</i>
                Recovery Today.</h2>
            <p style="max-width: 600px; margin: 0 auto 40px; color: var(--text-muted);">Trusted by healthcare
                professionals across the UAE for over 50 years.</p>
            <div style="display: flex; justify-content: center; gap: 20px;">
                <button class="btn btn-primary" style="padding: 18px 48px; font-size: 17px;">Shop Medical
                    Nutrition</button>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="#" class="logo" style="color: white; font-size: 32px; margin-bottom: 24px;">Gulf
                        <span>Pharmacy</span></a>
                    <p style="opacity: 0.6; font-size: 14px;">The leading clinical nutrition provider in the UAE since
                        1970. Delivering trust and healing to your doorstep.</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px;">
                    <div>
                        <h5 style="margin-bottom: 20px;">Solutions</h5>
                        <ul
                            style="list-style: none; opacity: 0.7; font-size: 14px; display: flex; flex-direction: column; gap: 10px;">
                            <li>Oncology Support</li>
                            <li>Post-Surgery Care</li>
                            <li>Diabetes Management</li>
                        </ul>
                    </div>
                    <div>
                        <h5 style="margin-bottom: 20px;">Support</h5>
                        <ul
                            style="list-style: none; opacity: 0.7; font-size: 14px; display: flex; flex-direction: column; gap: 10px;">
                            <li>Pharmacist Chat</li>
                            <li>Delivery Areas</li>
                            <li>Quality Standards</li>
                        </ul>
                    </div>
                    <div>
                        <h5 style="margin-bottom: 20px;">Legal</h5>
                        <ul
                            style="list-style: none; opacity: 0.7; font-size: 14px; display: flex; flex-direction: column; gap: 10px;">
                            <li>Privacy Policy</li>
                            <li>Terms of Use</li>
                            <li>Return Policy</li>
                        </ul>
                    </div>
                </div>
            </div>
            <p style="text-align: center; opacity: 0.4; font-size: 12px;">© 2026 Gulf Pharmacy UAE. All products are
                MOHAP registered. Same-day delivery applies to Dubai and Abu Dhabi only.</p>
        </div>
    </footer>

    <!-- PHARMACIST FLOAT -->
    <div class="pharmacist-bar">
        <div style="margin-right: 12px; border-right: 1px solid var(--border-soft); padding-right: 16px;">
            <p style="font-size: 11px; font-weight: 700; color: var(--primary-teal); letter-spacing: 1px;">EXPERT ONLINE
            </p>
            <p style="font-size: 13px; font-weight: 600; color: var(--primary-navy);">Chat with Pharmacist</p>
        </div>
        <div class="avatar-group">
            <img src="assets/pharmacist.png" alt="Clinical Expert">
            <div class="online-status"></div>
        </div>
    </div>

    <script>
        // Intersection Observer for Scroll Animations
        const observerOptions = {
            threshold: 0.15
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Interactive Quiz Logic
        let quizData = { need: '', name: '' };

        function selectQuizOption(step, value) {
            quizData.need = value;
            document.querySelectorAll(`.quiz-step[id="step-${step}"] .quiz-option`).forEach(opt => opt.classList.remove('selected'));
            event.currentTarget.classList.add('selected');

            setTimeout(() => {
                document.getElementById('step-1').classList.remove('active');
                document.getElementById('step-2').classList.add('active');
            }, 300);
        }

        function generateSupplementCard() {
            const name = document.getElementById('quizName').value;
            const email = document.getElementById('quizEmail').value;

            if (!name || !email) {
                alert('Please provide your name and email to generate the card.');
                return;
            }

            quizData.name = name;
            document.getElementById('step-2').classList.remove('active');
            document.getElementById('step-3').classList.add('active');
            document.getElementById('supplementCard').style.display = 'block';

            // Fill card data
            document.getElementById('cardTitle').innerText = `${name}'s Clinical Protocol`;
            document.getElementById('cardID').innerText = Math.floor(1000 + Math.random() * 9000);

            const recs = document.getElementById('recommendations');
            recs.innerHTML = '';

            let items = [];
            if (quizData.need === 'recovery') items = ['Fresubin 2Kcal Vanilla (2/day)', 'Vitamin C 500mg Support'];
            else if (quizData.need === 'oncology') items = ['Supportan Drink Tropical (3/day)', 'Omega-3 EPA High Dose'];
            else if (quizData.need === 'diabetes') items = ['Glucerna SR Powder (1 glass/day)', 'Low GI Snack Bars'];
            else items = ['Fresubin 2Kcal Cappuccino (1/day)', 'Multivitamin Senior Support'];

            items.forEach(text => {
                recs.innerHTML += `
                    <div class="recommendation-item">
                        <span class="material-symbols-outlined" style="color:var(--primary-teal);">health_metrics</span>
                        <span style="font-weight:600; font-size:15px;">${text}</span>
                    </div>
                `;
            });
        }

        // Parallax Effect
        const parallaxElements = document.querySelectorAll('.parallax');
        const heroImg = document.querySelector('.hero-bg-img');

        window.addEventListener('scroll', () => {
            const scrollY = window.scrollY;

            // Hero Image Parallax
            if (heroImg) {
                heroImg.style.transform = `translate(-50%, calc(-50% + ${scrollY * 0.3}px))`;
            }

            // General Parallax Elements
            parallaxElements.forEach(el => {
                const speed = el.getAttribute('data-speed') || 0.1;
                const rect = el.getBoundingClientRect();
                const visible = rect.top < window.innerHeight && rect.bottom > 0;

                if (visible) {
                    const movement = (window.innerHeight / 2 - rect.top) * speed;
                    el.style.transform = `translateY(${movement}px)`;
                }
            });

            // Navbar scroll effect
            const nav = document.querySelector('nav');
            if (scrollY > 50) {
                nav.style.padding = '14px 0';
                nav.style.boxShadow = '0 10px 30px rgba(0, 51, 102, 0.08)';
            } else {
                nav.style.padding = '20px 0';
                nav.style.boxShadow = 'none';
            }
        });
    </script>
</body>

</html>