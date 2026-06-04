<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emma Spa | Belleza y Bienestar</title>
    @vite(['resources/css/app.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --gold: #c9a84c;
            --gold-light: #e8cc80;
            --gold-dark: #9a7a2e;
            --cream: #faf8f4;
            --dark: #0e0d0b;
            --dark2: #1a1815;
            --text: #3a3530;
            --muted: #8a8178;
            --serif: 'Cormorant Garamond', Georgia, serif;
            --sans: 'Jost', sans-serif;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--sans);
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ─── CURSOR ─── */
        .cursor {
            width: 8px; height: 8px;
            background: var(--gold);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            transition: width .3s, height .3s, background .3s;
        }
        .cursor-ring {
            width: 36px; height: 36px;
            border: 1px solid rgba(201,168,76,.4);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%, -50%);
            transition: transform .12s ease-out, width .3s, height .3s, border-color .3s;
        }
        body:hover .cursor { opacity: 1; }

        /* ─── NAVBAR ─── */
        nav {
            position: fixed;
            top: 0; width: 100%;
            z-index: 1000;
            padding: 28px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: padding .4s ease, background .4s ease, box-shadow .4s ease;
        }
        nav.scrolled {
            padding: 18px 6%;
            background: rgba(250,248,244,.95);
            backdrop-filter: blur(12px);
            box-shadow: 0 1px 0 rgba(201,168,76,.15);
        }
        .nav-logo {
            font-family: var(--serif);
            font-size: 28px;
            font-weight: 300;
            color: var(--dark);
            letter-spacing: 2px;
            text-decoration: none;
        }
        .nav-logo span { color: var(--gold); }
        .nav-links { display: flex; align-items: center; gap: 32px; }
        .nav-links a {
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--text);
            position: relative;
            transition: color .3s;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0;
            width: 0; height: 1px;
            background: var(--gold);
            transition: width .4s ease;
        }
        .nav-links a:hover { color: var(--gold); }
        .nav-links a:hover::after { width: 100%; }

        /* ─── BUTTONS ─── */
        .btn-gold {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 36px;
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            font-family: var(--sans);
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: color .4s;
        }
        .btn-gold::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gold);
            transform: translateX(-101%);
            transition: transform .4s cubic-bezier(.76,0,.24,1);
        }
        .btn-gold:hover { color: var(--dark); }
        .btn-gold:hover::before { transform: translateX(0); }
        .btn-gold span { position: relative; z-index: 1; }
        .btn-gold-solid {
            background: var(--gold);
            color: var(--dark);
        }
        .btn-gold-solid::before { background: var(--dark2); }
        .btn-gold-solid:hover { color: white; }

        /* ─── HERO ─── */
        .hero {
            height: 100vh;
            min-height: 700px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: var(--dark);
        }
        .hero-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 60% at 70% 50%, rgba(201,168,76,.06) 0%, transparent 70%),
                radial-gradient(ellipse 40% 80% at 20% 80%, rgba(201,168,76,.04) 0%, transparent 60%);
        }
        .hero-lines {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(201,168,76,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,168,76,.04) 1px, transparent 1px);
            background-size: 80px 80px;
            animation: gridMove 20s linear infinite;
        }
        @keyframes gridMove {
            from { transform: translateY(0); }
            to { transform: translateY(80px); }
        }
        .hero-content {
            text-align: center;
            position: relative;
            z-index: 2;
            padding: 0 20px;
        }
        .hero-eyebrow {
            font-family: var(--sans);
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--gold);
            display: block;
            margin-bottom: 28px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .8s ease .3s forwards;
        }
        .hero-title {
            font-family: var(--serif);
            font-size: clamp(72px, 12vw, 140px);
            font-weight: 300;
            line-height: .9;
            color: white;
            margin-bottom: 32px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 1s ease .5s forwards;
        }
        .hero-title em {
            font-style: italic;
            color: var(--gold-light);
        }
        .hero-subtitle {
            font-size: 15px;
            font-weight: 300;
            letter-spacing: 2px;
            color: rgba(255,255,255,.5);
            margin-bottom: 50px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .8s ease .8s forwards;
        }
        .hero-cta {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp .8s ease 1s forwards;
        }
        .hero-scroll {
            position: absolute;
            bottom: 40px; left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,.3);
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            animation: fadeIn 1s ease 1.5s both;
        }
        .scroll-line {
            width: 1px;
            height: 50px;
            background: linear-gradient(to bottom, transparent, var(--gold));
            animation: scrollLine 2s ease-in-out infinite;
        }
        @keyframes scrollLine {
            0% { transform: scaleY(0); transform-origin: top; }
            50% { transform: scaleY(1); transform-origin: top; }
            51% { transform: scaleY(1); transform-origin: bottom; }
            100% { transform: scaleY(0); transform-origin: bottom; }
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            to { opacity: 1; }
        }

        /* ─── MARQUEE ─── */
        .marquee-wrap {
            background: var(--gold);
            padding: 16px 0;
            overflow: hidden;
        }
        .marquee-track {
            display: flex;
            gap: 0;
            animation: marquee 18s linear infinite;
            white-space: nowrap;
        }
        .marquee-item {
            font-family: var(--serif);
            font-size: 15px;
            font-weight: 300;
            font-style: italic;
            color: var(--dark);
            padding: 0 40px;
            border-right: 1px solid rgba(0,0,0,.15);
        }
        @keyframes marquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        /* ─── SECTION BASE ─── */
        section { overflow: hidden; }
        .section-label {
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            display: block;
            margin-bottom: 20px;
        }
        .section-title {
            font-family: var(--serif);
            font-size: clamp(38px, 6vw, 62px);
            font-weight: 300;
            line-height: 1.1;
            color: var(--dark);
        }
        .section-title em {
            font-style: italic;
            color: var(--gold);
        }

        /* ─── ABOUT ─── */
        .about {
            padding: 120px 6%;
            background: white;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        .about-image-wrap {
            position: relative;
        }
        .about-image-frame {
            position: absolute;
            top: -20px; left: -20px;
            right: 20px; bottom: 20px;
            border: 1px solid var(--gold);
            opacity: .3;
            border-radius: 2px;
            pointer-events: none;
        }
        .about-image-frame2 {
            position: absolute;
            top: 20px; left: 20px;
            right: -20px; bottom: -20px;
            border: 1px solid var(--gold);
            opacity: .15;
            border-radius: 2px;
            pointer-events: none;
        }
        .about-img {
            width: 100%;
            aspect-ratio: 4/5;
            object-fit: cover;
            display: block;
            filter: sepia(.1) contrast(1.02);
        }
        .about-text { padding: 20px 0; }
        .about-text p {
            font-size: 16px;
            font-weight: 300;
            line-height: 1.9;
            color: var(--muted);
            margin-top: 24px;
            margin-bottom: 40px;
        }
        .about-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 40px;
        }
        .stat-item { border-left: 2px solid var(--gold); padding-left: 20px; }
        .stat-num {
            font-family: var(--serif);
            font-size: 42px;
            font-weight: 300;
            color: var(--dark);
            line-height: 1;
        }
        .stat-label {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin-top: 6px;
        }

        /* ─── SERVICES ─── */
        .services {
            padding: 120px 6%;
            background: var(--cream);
        }
        .services-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 70px;
        }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2px;
        }
        .service-card {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            background: var(--dark);
        }
        .service-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                transparent 40%,
                rgba(14,13,11,.85) 100%
            );
            transition: opacity .4s;
        }
        .service-img {
            width: 100%;
            aspect-ratio: 3/4;
            object-fit: cover;
            display: block;
            transition: transform .7s cubic-bezier(.25,.46,.45,.94), filter .5s;
            filter: sepia(.2) brightness(.9);
        }
        .service-card:hover .service-img {
            transform: scale(1.06);
            filter: sepia(0) brightness(.95);
        }
        .service-card-content {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            padding: 36px 32px;
            z-index: 2;
            transform: translateY(0);
            transition: transform .4s ease;
        }
        .service-num {
            font-family: var(--serif);
            font-size: 13px;
            color: var(--gold);
            letter-spacing: 2px;
            display: block;
            margin-bottom: 10px;
        }
        .service-card-title {
            font-family: var(--serif);
            font-size: 28px;
            font-weight: 300;
            color: white;
            line-height: 1.2;
        }
        .service-desc {
            font-size: 14px;
            font-weight: 300;
            color: rgba(255,255,255,.7);
            margin-top: 12px;
            line-height: 1.7;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height .4s ease, opacity .3s ease .1s;
        }
        .service-card:hover .service-desc {
            max-height: 100px;
            opacity: 1;
        }
        .service-arrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gold);
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 20px;
            opacity: 0;
            transform: translateX(-10px);
            transition: opacity .3s ease .15s, transform .3s ease .15s;
        }
        .service-arrow::after {
            content: '→';
            font-size: 16px;
        }
        .service-card:hover .service-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        /* ─── BENEFITS ─── */
        .benefits {
            padding: 120px 6%;
            background: var(--dark);
            color: white;
        }
        .benefits-header { margin-bottom: 70px; }
        .benefits-header .section-title { color: white; }
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: rgba(255,255,255,.06);
        }
        .benefit-item {
            padding: 50px 36px;
            background: var(--dark);
            border: 1px solid rgba(201,168,76,.1);
            transition: background .4s, border-color .4s;
            cursor: default;
        }
        .benefit-item:hover {
            background: var(--dark2);
            border-color: rgba(201,168,76,.3);
        }
        .benefit-icon {
            font-size: 32px;
            margin-bottom: 24px;
            display: block;
        }
        .benefit-title {
            font-family: var(--serif);
            font-size: 22px;
            font-weight: 300;
            color: white;
            margin-bottom: 14px;
            line-height: 1.3;
        }
        .benefit-text {
            font-size: 14px;
            font-weight: 300;
            color: rgba(255,255,255,.45);
            line-height: 1.8;
        }
        .benefit-line {
            width: 30px;
            height: 1px;
            background: var(--gold);
            margin-top: 24px;
            transition: width .4s;
        }
        .benefit-item:hover .benefit-line { width: 60px; }

        /* ─── CTA ─── */
        .cta-section {
            padding: 160px 6%;
            background: var(--cream);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }
        .cta-text .section-title { margin-bottom: 24px; }
        .cta-text p {
            font-size: 16px;
            font-weight: 300;
            line-height: 1.9;
            color: var(--muted);
            margin-bottom: 40px;
        }
        .cta-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cta-circle {
            width: 380px;
            height: 380px;
            border-radius: 50%;
            border: 1px solid rgba(201,168,76,.2);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            animation: rotateSlow 30s linear infinite;
        }
        .cta-circle::before {
            content: '';
            position: absolute;
            inset: 20px;
            border-radius: 50%;
            border: 1px dashed rgba(201,168,76,.15);
        }
        .cta-circle-inner {
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            animation: rotateSlow 30s linear infinite reverse;
            box-shadow: 0 20px 60px rgba(201,168,76,.3);
        }
        .cta-circle-text {
            font-family: var(--serif);
            font-size: 36px;
            font-weight: 300;
            color: var(--dark);
            line-height: 1.1;
            text-align: center;
        }
        .cta-circle-sub {
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--dark);
            opacity: .6;
            margin-top: 8px;
        }
        @keyframes rotateSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ─── FOOTER ─── */
        footer {
            background: var(--dark);
            padding: 70px 6% 40px;
        }
        .footer-top {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 60px;
            padding-bottom: 50px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            margin-bottom: 40px;
        }
        .footer-brand-name {
            font-family: var(--serif);
            font-size: 38px;
            font-weight: 300;
            color: white;
            letter-spacing: 2px;
            margin-bottom: 16px;
        }
        .footer-brand-name span { color: var(--gold); }
        .footer-brand-tag {
            font-size: 13px;
            font-weight: 300;
            letter-spacing: 2px;
            color: rgba(255,255,255,.3);
        }
        .footer-col-title {
            font-size: 10px;
            font-weight: 400;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 24px;
        }
        .footer-link {
            display: block;
            font-size: 14px;
            font-weight: 300;
            color: rgba(255,255,255,.5);
            text-decoration: none;
            margin-bottom: 12px;
            transition: color .3s, padding-left .3s;
        }
        .footer-link:hover { color: white; padding-left: 8px; }
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .footer-copy {
            font-size: 13px;
            font-weight: 300;
            color: rgba(255,255,255,.25);
        }

        /* ─── WHATSAPP FLOAT ─── */
        .wa-float {
            position: fixed;
            right: 30px; bottom: 30px;
            width: 58px; height: 58px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 26px;
            text-decoration: none;
            box-shadow: 0 8px 30px rgba(37,211,102,.4);
            transition: transform .3s ease, box-shadow .3s ease;
            z-index: 500;
            animation: waPulse 3s ease-in-out infinite;
        }
        .wa-float:hover {
            transform: scale(1.1) rotate(-5deg);
            box-shadow: 0 14px 40px rgba(37,211,102,.5);
        }
        @keyframes waPulse {
            0%, 100% { box-shadow: 0 8px 30px rgba(37,211,102,.4), 0 0 0 0 rgba(37,211,102,.2); }
            50% { box-shadow: 0 8px 30px rgba(37,211,102,.4), 0 0 0 14px rgba(37,211,102,0); }
        }

        /* ─── REVEAL ─── */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity .8s ease, transform .8s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-left {
            opacity: 0;
            transform: translateX(-40px);
            transition: opacity .9s ease, transform .9s ease;
        }
        .reveal-left.visible { opacity: 1; transform: translateX(0); }
        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: opacity .9s ease, transform .9s ease;
        }
        .reveal-right.visible { opacity: 1; transform: translateX(0); }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 1024px) {
            .about { grid-template-columns: 1fr; gap: 50px; }
            .services-grid { grid-template-columns: 1fr 1fr; }
            .benefits-grid { grid-template-columns: 1fr 1fr; }
            .cta-section { grid-template-columns: 1fr; }
            .cta-visual { display: none; }
        }
        @media (max-width: 768px) {
            nav { padding: 20px 5%; }
            nav.scrolled { padding: 14px 5%; }
            .nav-links { gap: 16px; }
            .services-grid { grid-template-columns: 1fr; }
            .services-header { flex-direction: column; align-items: flex-start; gap: 20px; }
            .benefits-grid { grid-template-columns: 1fr; }
            .footer-top { grid-template-columns: 1fr; gap: 40px; }
            .footer-bottom { flex-direction: column; gap: 12px; text-align: center; }
            .hero-title { font-size: clamp(52px, 18vw, 100px); }
            .about-stats { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

    <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <!-- NAVBAR -->
    <!-- NAVBAR -->
<nav id="navbar">

    <a href="#" class="nav-logo">
        <img src="/images/Logo.jpg" alt="Emma Spa" class="logo-navbar">
    </a>

    <div class="nav-links">

        <a href="#about">Nosotros</a>

        <a href="#services">Servicios</a>

        @auth

            <a href="{{ route('dashboard') }}" class="btn-gold">
                <span>Mi Panel</span>
            </a>

        @else

            <a href="{{ route('login') }}" class="btn-gold">
                <span>Iniciar Sesión</span>
            </a>

            @if(Route::has('register'))
                <a href="{{ route('register') }}" class="btn-gold btn-gold-solid">
                    <span>Registrarse</span>
                </a>
            @endif

        @endauth

    </div>

</nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-lines"></div>
        <div class="hero-content">
            <span class="hero-eyebrow">Bienvenida a tu espacio</span>
            <h1 class="hero-title">Emma<br><em>Spa</em></h1>
            <p class="hero-subtitle">Belleza · Bienestar · Confianza</p>
            <div class="hero-cta">
                <a href="#services" class="btn-gold btn-gold-solid"><span>Descubrir Servicios</span></a>
            </div>
        </div>
        <div class="hero-scroll">
            <div class="scroll-line"></div>
            Scroll
        </div>
    </section>

    <!-- MARQUEE -->
    <div class="marquee-wrap">
        <div class="marquee-track" id="marquee">
            <span class="marquee-item">Uñas Artísticas</span>
            <span class="marquee-item">Extensión de Pestañas</span>
            <span class="marquee-item">Diseños Premium</span>
            <span class="marquee-item">Manicure & Pedicure</span>
            <span class="marquee-item">Tratamientos Especiales</span>
            <span class="marquee-item">Uñas Artísticas</span>
            <span class="marquee-item">Extensión de Pestañas</span>
            <span class="marquee-item">Diseños Premium</span>
            <span class="marquee-item">Manicure & Pedicure</span>
            <span class="marquee-item">Tratamientos Especiales</span>
        </div>
    </div>

    <!-- ABOUT -->
    <section class="about" id="about">
        <div class="about-image-wrap reveal-left">
            <div class="about-image-frame"></div>
            <div class="about-image-frame2"></div>
            <img src="/images/Logo.jpg" alt="Emma Spa" class="about-img">
        </div>
        <div class="about-text reveal-right">
            <span class="section-label">Sobre Nosotros</span>
            <h2 class="section-title">Tu belleza es<br>nuestra <em>prioridad</em></h2>
            <p>En Emma Spa nos especializamos en brindar experiencias únicas de belleza y bienestar. Nuestro objetivo es ayudarte a sentirte segura, cómoda y radiante mediante tratamientos profesionales de uñas, pestañas y cuidado personal.</p>
            <a href="https://wa.me/573219281720" target="_blank" class="btn-gold"><span>Agendar cita</span></a>
            <div class="about-stats">
                <div class="stat-item">
                    <div class="stat-num">500+</div>
                    <div class="stat-label">Clientas felices</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">5★</div>
                    <div class="stat-label">Calificación</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">3+</div>
                    <div class="stat-label">Años de experiencia</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">100%</div>
                    <div class="stat-label">Productos seguros</div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="services" id="services">
        <div class="services-header">
            <div class="reveal">
                <span class="section-label">Lo que ofrecemos</span>
                <h2 class="section-title">Nuestros<br><em>Servicios</em></h2>
            </div>
            <a href="https://wa.me/573219281720" target="_blank" class="btn-gold reveal"><span>Ver todos</span></a>
        </div>
        <div class="services-grid">
            <div class="service-card reveal">
                <img src="/images/uñas.PNG" alt="Uñas" class="service-img">
                <div class="service-card-content">
                    <span class="service-num">01</span>
                    <h3 class="service-card-title">Uñas<br>Artísticas</h3>
                    <p class="service-desc">Diseños modernos, elegantes y completamente personalizados para cada clienta.</p>
                    <span class="service-arrow">Ver servicio</span>
                </div>
            </div>
            <div class="service-card reveal" style="transition-delay:.1s">
                <img src="/images/pestañas.PNG" alt="Pestañas" class="service-img">
                <div class="service-card-content">
                    <span class="service-num">02</span>
                    <h3 class="service-card-title">Extensión de<br>Pestañas</h3>
                    <p class="service-desc">Extensiones con volumen profesional que realzan tu mirada naturalmente.</p>
                    <span class="service-arrow">Ver servicio</span>
                </div>
            </div>
            <div class="service-card reveal" style="transition-delay:.2s">
                <img src="/images/premium.PNG" alt="Premium" class="service-img">
                <div class="service-card-content">
                    <span class="service-num">03</span>
                    <h3 class="service-card-title">Diseños<br>Premium</h3>
                    <p class="service-desc">Trabajos exclusivos y únicos, creados especialmente para ti.</p>
                    <span class="service-arrow">Ver servicio</span>
                </div>
            </div>
        </div>
    </section>

    <!-- BENEFITS -->
    <section class="benefits">
        <div class="benefits-header reveal">
            <span class="section-label">Por qué elegirnos</span>
            <h2 class="section-title" style="color:white;">¿Por qué Emma <em>Spa</em>?</h2>
        </div>
        <div class="benefits-grid">
            <div class="benefit-item reveal">
                <span class="benefit-icon">💅</span>
                <div class="benefit-title">Atención Personalizada</div>
                <p class="benefit-text">Cada clienta recibe un trato único, diseñado según sus gustos y necesidades.</p>
                <div class="benefit-line"></div>
            </div>
            <div class="benefit-item reveal" style="transition-delay:.1s">
                <span class="benefit-icon">✨</span>
                <div class="benefit-title">Productos de Calidad</div>
                <p class="benefit-text">Usamos únicamente productos premium certificados, seguros para ti.</p>
                <div class="benefit-line"></div>
            </div>
            <div class="benefit-item reveal" style="transition-delay:.2s">
                <span class="benefit-icon">👩‍💼</span>
                <div class="benefit-title">Profesionales Capacitadas</div>
                <p class="benefit-text">Nuestro equipo está en constante formación para ofrecerte lo mejor.</p>
                <div class="benefit-line"></div>
            </div>
            <div class="benefit-item reveal" style="transition-delay:.3s">
                <span class="benefit-icon">❤️</span>
                <div class="benefit-title">Ambiente Relajante</div>
                <p class="benefit-text">Un espacio pensado para que te sientas cómoda, segura y en paz.</p>
                <div class="benefit-line"></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="cta-text reveal-left">
            <span class="section-label">Reserva ahora</span>
            <h2 class="section-title">Reserva tu cita<br><em>hoy mismo</em></h2>
            <p>Descubre una experiencia de belleza diseñada especialmente para ti. Te esperamos con los brazos abiertos.</p>
            <a href="https://wa.me/573219281720" target="_blank" class="btn-gold btn-gold-solid"><span>Reservar por WhatsApp</span></a>
        </div>
        <div class="cta-visual reveal-right">
            <div class="cta-circle">
                <div class="cta-circle-inner">
                    <div class="cta-circle-text">Reserva<br>Tu Cita</div>
                    <div class="cta-circle-sub">Emma Spa</div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-top">
            <div>
                <div class="footer-brand-name">Emma <span>Spa</span></div>
                <div class="footer-brand-tag">Belleza · Bienestar · Confianza</div>
            </div>
            <div>
                <div class="footer-col-title">Servicios</div>
                <a href="#" class="footer-link">Uñas Artísticas</a>
                <a href="#" class="footer-link">Extensión de Pestañas</a>
                <a href="#" class="footer-link">Diseños Premium</a>
                <a href="#" class="footer-link">Manicure & Pedicure</a>
            </div>
            <div>
                <div class="footer-col-title">Contacto</div>
                <a href="https://wa.me/573219281720" target="_blank" class="footer-link">WhatsApp</a>
                <a href="#" class="footer-link">Instagram</a>
                <a href="#about" class="footer-link">Nosotros</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">© {{ date('Y') }} Emma Spa. Todos los derechos reservados.</span>
            <span class="footer-copy">Diseñado con amor 🤍</span>
        </div>
    </footer>

    <!-- WHATSAPP FLOAT -->
    <a href="https://wa.me/573219281720" target="_blank" class="wa-float" title="Reservar por WhatsApp">💬</a>

    <script>
        // Cursor
        const cursor = document.getElementById('cursor');
        const ring = document.getElementById('cursorRing');
        let mx = 0, my = 0, rx = 0, ry = 0;
        document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; cursor.style.left = mx + 'px'; cursor.style.top = my + 'px'; });
        (function animRing() {
            rx += (mx - rx) * .12;
            ry += (my - ry) * .12;
            ring.style.left = rx + 'px';
            ring.style.top = ry + 'px';
            requestAnimationFrame(animRing);
        })();
        document.querySelectorAll('a, button, .service-card, .benefit-item').forEach(el => {
            el.addEventListener('mouseenter', () => { cursor.style.width = '14px'; cursor.style.height = '14px'; ring.style.width = '50px'; ring.style.height = '50px'; ring.style.borderColor = 'rgba(201,168,76,.6)'; });
            el.addEventListener('mouseleave', () => { cursor.style.width = '8px'; cursor.style.height = '8px'; ring.style.width = '36px'; ring.style.height = '36px'; ring.style.borderColor = 'rgba(201,168,76,.4)'; });
        });

        // Navbar scroll
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Scroll reveal
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => observer.observe(el));
    </script>

</body>
</html>