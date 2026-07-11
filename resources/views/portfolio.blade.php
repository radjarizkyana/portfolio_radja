<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->full_name }} - Portfolio</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

    <style>
        /* ================================================
           FONT IMPORT — serif accent for elegant headings
        ================================================ */
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,500&family=Poppins:wght@200;300;400;500;600;700&display=swap');

        /* COLOR PALETTE & VARIABLES */
        :root {
            --bg-cream: #F7F1DE;
            --text-dark: #4E220F;
            --accent-brown: #9D6638;
            --accent-green: #B0BA99;
            --white-glass: rgba(247, 241, 222, 0.85);

            --ease-elegant: cubic-bezier(0.22, 1, 0.36, 1);
            --shadow-soft: 0 20px 45px rgba(78, 34, 15, 0.08);
            --shadow-hover: 0 25px 55px rgba(78, 34, 15, 0.14);
            --hairline: 1px solid rgba(78, 34, 15, 0.1);
        }

        /* GENERAL STYLES */
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-cream);
            background-image:
                radial-gradient(circle at 15% 10%, rgba(176, 186, 153, 0.10), transparent 40%),
                radial-gradient(circle at 85% 30%, rgba(157, 102, 56, 0.08), transparent 45%);
            color: var(--text-dark);
            overflow-x: hidden;
            letter-spacing: 0.1px;
        }

        ::selection {
            background-color: var(--accent-green);
            color: var(--text-dark);
        }

        /* Slim elegant scrollbar */
        ::-webkit-scrollbar {
            width: 9px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-cream);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--accent-brown);
            border-radius: 10px;
            border: 2px solid var(--bg-cream);
        }

        p, .text-secondary {
            color: rgba(78, 34, 15, 0.65) !important;
        }

        /* NAVBAR - GLASSMORPHISM */
        .navbar {
            background: var(--white-glass);
            backdrop-filter: blur(16px) saturate(140%);
            -webkit-backdrop-filter: blur(16px) saturate(140%);
            border-bottom: 1px solid rgba(78, 34, 15, 0.06);
            transition: all 0.5s var(--ease-elegant);
            padding: 22px 0;
        }
        .navbar.scrolled {
            padding: 12px 0;
            box-shadow: 0 10px 30px rgba(78, 34, 15, 0.07);
        }
        .navbar-brand {
            color: var(--text-dark) !important;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            font-size: 1.7rem !important;
            letter-spacing: 0.5px;
        }
        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0 14px;
            position: relative;
            opacity: 0.75;
            transition: opacity 0.3s ease;
        }
        .nav-link:hover {
            opacity: 1;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 1.5px;
            bottom: -3px;
            left: 0;
            background-color: var(--accent-brown);
            transition: width 0.35s var(--ease-elegant);
        }
        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }

        /* BUTTONS */
        .btn-custom {
            background-color: var(--text-dark);
            color: var(--bg-cream);
            padding: 14px 34px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.9rem;
            letter-spacing: 0.6px;
            transition: all 0.45s var(--ease-elegant);
            border: 1.5px solid var(--text-dark);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .btn-custom::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--accent-brown);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.45s var(--ease-elegant);
            z-index: -1;
        }
        .btn-custom:hover {
            color: #fff;
            border-color: var(--accent-brown);
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }
        .btn-custom:hover::before {
            transform: scaleX(1);
        }

        /* SECTION TITLES */
        .section-header {
            margin-bottom: 65px;
            position: relative;
        }
        .section-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            font-size: 3rem;
            color: var(--text-dark);
            display: inline-block;
            letter-spacing: 0.5px;
        }
        .section-header .line {
            height: 3px;
            width: 70px;
            background: linear-gradient(90deg, var(--accent-brown), var(--accent-green));
            margin-top: 14px;
            border-radius: 2px;
        }

        /* HERO SECTION — dark elegant */
        #home {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 90px;
            position: relative;
            overflow: hidden;
            isolation: isolate;
            background:
                radial-gradient(circle at 20% 20%, rgba(157, 102, 56, 0.35), transparent 45%),
                radial-gradient(circle at 85% 15%, rgba(176, 186, 153, 0.22), transparent 40%),
                radial-gradient(circle at 75% 85%, rgba(157, 102, 56, 0.2), transparent 45%),
                linear-gradient(160deg, #2a1206 0%, #4E220F 45%, #341708 100%);
            color: var(--bg-cream);
        }
        /* subtle floating glow shapes for depth & motion, pure CSS, no markup added */
        #home::before,
        #home::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            pointer-events: none;
            z-index: 0;
        }
        #home::before {
            width: 380px;
            height: 380px;
            top: -120px;
            right: 6%;
            background: rgba(176, 186, 153, 0.28);
            animation: floatGlow 9s ease-in-out infinite;
        }
        #home::after {
            width: 320px;
            height: 320px;
            bottom: -100px;
            left: 4%;
            background: rgba(157, 102, 56, 0.35);
            animation: floatGlow 11s ease-in-out infinite reverse;
        }
        @keyframes floatGlow {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(25px, 30px) scale(1.12); }
        }
        #home .container {
            position: relative;
            z-index: 1;
        }
        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 0.78rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--accent-green);
            margin-bottom: 18px;
            font-weight: 600;
        }
        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4.4rem;
            font-weight: 600;
            line-height: 1.08;
            margin-bottom: 22px;
            letter-spacing: 0.3px;
            color: #FBF7EC;
            text-shadow: 0 2px 30px rgba(0, 0, 0, 0.25);
        }
        .hero-subtitle {
            font-size: 1.4rem;
            font-weight: 500;
            color: var(--accent-green);
            margin-bottom: 30px;
            height: 35px;
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
        }
        #home p.text-secondary {
            color: rgba(247, 241, 222, 0.68) !important;
        }
        #home .btn-custom {
            background-color: var(--accent-green);
            color: var(--text-dark);
            border-color: var(--accent-green);
        }
        #home .btn-custom::before {
            background: var(--bg-cream);
        }
        #home .btn-custom:hover {
            color: var(--text-dark);
            border-color: var(--bg-cream);
        }
        .hero-img-box {
        position: relative;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45);
        border: 6px solid rgba(247, 241, 222, 0.9);
        transition: transform 0.6s var(--ease-elegant), box-shadow 0.6s var(--ease-elegant);
        
        aspect-ratio: 3 / 4;
        max-width: 400px; 
        margin: 0 auto; 
    }

    .hero-img-box::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 22px;
        box-shadow: inset 0 0 0 1px rgba(78, 34, 15, 0.08);
        pointer-events: none;
    }

    .hero-img-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 35px 80px rgba(0, 0, 0, 0.5);
    }

    .hero-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Memastikan gambar terpotong rapi mengisi box 3:4 */
        transition: transform 0.8s var(--ease-elegant);
    }

    .hero-img-box:hover img {
        transform: scale(1.04);
    }
        @media (max-width: 991px) {
            #home::before, #home::after { display: none; }
        }

        /* ABOUT SECTION */
        .about-card {
            background: #fff;
            border-radius: 26px;
            padding: 44px;
            height: 100%;
            border: var(--hairline);
            box-shadow: 0 10px 30px rgba(78, 34, 15, 0.03);
            transition: box-shadow 0.5s var(--ease-elegant), transform 0.5s var(--ease-elegant);
        }
        .about-card:hover {
            box-shadow: var(--shadow-soft);
            transform: translateY(-4px);
        }
        .social-circle {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background-color: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dark);
            margin-right: 10px;
            transition: all 0.4s var(--ease-elegant);
            font-size: 1.1rem;
            text-decoration: none;
            box-shadow: 0 0 0 1.5px rgba(78, 34, 15, 0.25);
        }
        .social-circle:hover {
            background-color: var(--text-dark);
            color: var(--bg-cream);
            box-shadow: 0 0 0 1.5px var(--text-dark);
            transform: translateY(-4px) rotate(-6deg);
        }
        .skill-tag {
            background-color: transparent;
            color: var(--text-dark);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 500;
            display: inline-block;
            margin: 5px 6px 5px 0;
            border: 1px solid rgba(78, 34, 15, 0.2);
            transition: all 0.35s var(--ease-elegant);
        }
        .skill-tag:hover {
            background-color: var(--text-dark);
            color: var(--bg-cream);
            border-color: var(--text-dark);
            transform: translateY(-2px);
        }

        /* COUNTER SECTION */
        .counter-section {
            background-color: var(--text-dark);
            background-image: radial-gradient(circle at 50% 0%, rgba(176, 186, 153, 0.12), transparent 60%);
            padding: 90px 0;
            position: relative;
        }
        .counter-item {
            text-align: center;
            color: var(--bg-cream);
        }
        .counter-icon {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background-color: transparent;
            border: 1.5px solid rgba(176, 186, 153, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 22px;
            color: var(--accent-green);
            transition: all 0.45s var(--ease-elegant);
        }
        .counter-item:hover .counter-icon {
            background-color: var(--accent-green);
            color: var(--text-dark);
            border-color: var(--accent-green);
            transform: scale(1.08) rotate(6deg);
        }
        .counter-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.8rem;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .counter-item .small {
            letter-spacing: 1.5px;
            font-size: 0.72rem;
            opacity: 0.75;
        }

        /* SWIPER CARDS BASE */
        .portfolio-card {
            border-radius: 22px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 10px 25px rgba(78, 34, 15, 0.05);
            cursor: pointer;
            position: relative;
            border: var(--hairline);
            transition: box-shadow 0.45s var(--ease-elegant), transform 0.45s var(--ease-elegant);
        }
        .portfolio-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-6px);
        }
        
        /* IMAGE BASE */
        .portfolio-card img {
            width: 100%;
            display: block; /* PENTING: Mencegah gambar hilang/menciut */
            transition: transform 0.7s var(--ease-elegant), filter 0.7s ease;
        }
        
        /* UKURAN SPESIFIK (KEMBALI KE ASLI) */
        .portfolio-card.landscape img {
            height: 250px;
            object-fit: cover;
        }
        .portfolio-card.portrait img {
            height: 400px;
            object-fit: cover;
        }
        .portfolio-card:hover img {
            transform: scale(1.08);
        }

        /* ACHIEVEMENT KHUSUS (DENGAN FRAME) */
        .portfolio-card.achievement-card {
            height: 300px; 
            background-color: #ffffff; 
            padding: 15px; 
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .portfolio-card.achievement-card img {
            height: 100%;
            width: 100%;
            object-fit: contain; 
            border-radius: 8px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }
        .portfolio-card.achievement-card .card-overlay {
            inset: 0;
            border-radius: 22px;
        }

        /* Hover Overlay */
        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(78, 34, 15, 0.92), rgba(78, 34, 15, 0.15) 60%, transparent);
            opacity: 0;
            transition: opacity 0.45s var(--ease-elegant);
            display: flex;
            align-items: flex-end;
            padding: 24px;
        }
        .portfolio-card:hover .card-overlay {
            opacity: 1;
        }
        .overlay-text {
            color: #fff;
            transform: translateY(16px);
            transition: transform 0.45s var(--ease-elegant);
        }
        .portfolio-card:hover .overlay-text {
            transform: translateY(0);
        }
        .overlay-text h5 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 600;
        }

        /* Kursor khusus saat gambar di dalam modal bisa di-zoom */
        .zoomable-img {
            cursor: zoom-in;
            transition: transform 0.3s ease;
        }
        .zoomable-img:hover {
            transform: scale(1.02);
        }

        .swiper-pagination-bullet {
            background: var(--accent-brown);
            opacity: 0.35;
            transition: all 0.35s ease;
        }
        .swiper-pagination-bullet-active {
            opacity: 1;
            background: var(--text-dark);
            width: 22px;
            border-radius: 6px;
        }

        /* Modals */
        .modal-content {
            background-color: var(--bg-cream);
            border-radius: 26px;
            border: none;
            padding: 24px;
            box-shadow: 0 30px 60px rgba(78, 34, 15, 0.2);
        }
        .modal-content h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
        }
        .modal.fade .modal-dialog {
            transform: scale(0.95) translateY(20px);
            transition: transform 0.4s var(--ease-elegant);
        }
        .modal.show .modal-dialog {
            transform: scale(1) translateY(0);
        }

        /* CONTACT SECTION */
        .contact-form {
            background: #fff;
            border-radius: 28px;
            padding: 55px;
            box-shadow: var(--shadow-soft);
            border: var(--hairline);
        }
        .contact-form h2 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            font-size: 2.4rem;
        }
        .form-control {
            background-color: var(--bg-cream);
            border: 1.5px solid transparent;
            padding: 15px 22px;
            border-radius: 14px;
            margin-bottom: 20px;
            transition: all 0.35s var(--ease-elegant);
        }
        .form-control:focus {
            background-color: #fff;
            border-color: var(--accent-green);
            box-shadow: 0 0 0 4px rgba(176, 186, 153, 0.25);
        }
        
        /* Language Switcher */
        .lang-switch {
            background: transparent;
            border: 1.5px solid var(--text-dark);
            border-radius: 30px;
            padding: 3px;
            display: flex;
            align-items: center;
        }
        .lang-switch a {
            padding: 5px 14px;
            border-radius: 20px;
            text-decoration: none;
            color: var(--text-dark);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s var(--ease-elegant);
        }
        .lang-switch a.active {
            background: var(--text-dark);
            color: var(--bg-cream);
        }

        footer {
            border-top: var(--hairline);
        }

        /* Reveal fine-tuning for AOS elements */
        [data-aos] {
            transition-timing-function: var(--ease-elegant) !important;
        }

        @media (max-width: 768px) {
            .hero-title { font-size: 2.8rem; }
            .section-header h2 { font-size: 2.2rem; }
            .contact-form { padding: 32px; }
            .about-card { padding: 28px; }
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav">

    <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
        <div class="container">
            <a class="navbar-brand fs-4" href="#">{{ $profile->nickname }}<span style="color: var(--accent-brown);">.</span></a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fa-solid fa-bars fs-3 text-dark"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">{{ __('messages.home') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">{{ __('messages.about') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#education">{{ __('messages.education') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#experience">{{ __('messages.experience') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#achievement">{{ __('messages.achievement') }}</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">{{ __('messages.contact') }}</a></li>
                </ul>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <div class="lang-switch">
                        <a href="{{ route('switch.lang', 'id') }}" class="{{ $currentLocale == 'id' ? 'active' : '' }}">ID</a>
                        <a href="{{ route('switch.lang', 'en') }}" class="{{ $currentLocale == 'en' ? 'active' : '' }}">EN</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section id="home">
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-up" data-aos-duration="1000">
                    <h1 class="hero-title">{{ $currentLocale == 'id' ? $profile->headline_id : $profile->headline_en }}</h1>
                    <div class="hero-subtitle">
                        <span id="typed-roles"></span>
                    </div>
                    <p class="text-secondary mb-4" style="max-width: 80%;">
                        {{ $currentLocale == 'id' ? \Illuminate\Support\Str::limit($profile->about_desc_id, 100) : \Illuminate\Support\Str::limit($profile->about_desc_en, 100) }}
                    </p>
                    <a href="{{ $profile->cv_link }}" target="_blank" class="btn-custom">
                        <i class="fa-solid fa-cloud-arrow-down"></i> {{ __('messages.download_cv') }}
                    </a>
                </div>
                <div class="col-lg-6 mt-5 pt-4 mt-lg-0 pt-lg-0 mb-5 mb-lg-0 d-flex justify-content-center" data-aos="zoom-in" data-aos-duration="1200">
                    <div class="hero-img-box">
                        <img src="{{ asset('storage/' . $profile->photo_profile) }}" alt="Profile Photo">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 my-5">
        <div class="container">
            <div class="section-header" data-aos="fade-right">
                <h2>{{ __('messages.about') }}</h2>
                <div class="line"></div>
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="about-card d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="fw-bold mb-4">{{ $profile->full_name }}</h3>
                            <div class="mb-4 text-secondary">
                                <p class="mb-2"><i class="fa-regular fa-envelope me-2"></i> {{ $profile->email }}</p>
                                <p class="mb-2"><i class="fa-solid fa-phone me-2"></i> {{ $profile->phone }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <a href="{{ $profile->linkedin_link }}" target="_blank" class="social-circle"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a href="{{ $profile->instagram_link }}" target="_blank" class="social-circle"><i class="fa-brands fa-instagram"></i></a>
                                <a href="{{ $profile->github_link }}" target="_blank" class="social-circle"><i class="fa-brands fa-github"></i></a>
                                <a href="https://wa.me/{{ $profile->whatsapp_number }}" target="_blank" class="social-circle"><i class="fa-brands fa-whatsapp"></i></a>
                            </div>
                        </div>

                        <div>
                            <h6 class="fw-bold text-uppercase mb-3" style="color: var(--accent-brown);">{{ __('messages.tech_skills') }}</h6>
                            <div class="mb-4">
                                @foreach($profile->tech_skills as $skill)
                                    <span class="skill-tag">{{ $skill }}</span>
                                @endforeach
                            </div>
                            
                            <h6 class="fw-bold text-uppercase mb-3" style="color: var(--accent-brown);">{{ __('messages.soft_skills') }}</h6>
                            <div>
                                @foreach(($currentLocale == 'id' ? $profile->soft_skills_id : $profile->soft_skills_en) as $sskill)
                                    <span class="skill-tag" style="background-color: var(--accent-green); color: #fff; border-color: var(--accent-green);">{{ $sskill }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="about-card">
                        <p class="fs-6 lh-lg text-secondary mb-4">
                            {{ $currentLocale == 'id' ? $profile->about_desc_id : $profile->about_desc_en }}
                        </p>
                        <img src="{{ asset('storage/' . $profile->photo_about) }}" class="img-fluid rounded-4" style="height: 300px; width: 100%; object-fit: cover;" alt="About Me">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="education" class="py-5">
        <div class="container">
            <div class="section-header" data-aos="fade-right">
                <h2>{{ __('messages.education') }}</h2>
                <div class="line"></div>
            </div>

            <div class="row g-5 align-items-center">
                <div class="col-lg-4" data-aos="fade-up">
                    <h3 class="fw-bold">{{ $education->campus_name }}</h3>
                    <h5 class="text-secondary mb-3">{{ $currentLocale == 'id' ? $education->major_id : $education->major_en }}</h5>
                    <div class="d-inline-block px-3 py-1 rounded-pill mb-3" style="background: var(--accent-brown); color: #fff; font-weight: 600;">
                        GPA: {{ $education->gpa }}
                    </div>
                    <p class="text-secondary lh-lg">{{ $currentLocale == 'id' ? $education->desc_id : $education->desc_en }}</p>
                </div>
                
                <div class="col-lg-8" data-aos="fade-left">
                    <div class="swiper activitySwiper">
                        <div class="swiper-wrapper">
                            @foreach($activities as $act)
                            <div class="swiper-slide">
                                <div class="portfolio-card portrait" data-bs-toggle="modal" data-bs-target="#activityModal{{ $act->id }}">
                                    <img src="{{ asset('storage/' . $act->photo) }}" alt="Activity">
                                    <div class="card-overlay">
                                        <div class="overlay-text">
                                            <h5 class="fw-bold m-0">{{ $currentLocale == 'id' ? $act->title_id : $act->title_en }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination mt-4 position-relative"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @foreach($activities as $act)
    <div class="modal fade" id="activityModal{{ $act->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4" style="background-color: var(--bg-cream); border: none; border-radius: 20px;">
                <div class="modal-body">
                    <img src="{{ asset('storage/' . $act->photo) }}" class="img-fluid rounded-3 mb-4 zoomable-img" style="max-height: 50vh; width: 100%; object-fit: contain;" alt="Activity Image" onclick="openFullscreen(this)" title="Klik untuk Full Screen">
                    
                    <h4 class="fw-bold mb-3" style="color: var(--text-dark);">{{ $currentLocale == 'id' ? $act->title_id : $act->title_en }}</h4>
                    <p class="text-secondary mb-4">{{ $currentLocale == 'id' ? $act->desc_id : $act->desc_en }}</p>
                    <button type="button" class="btn btn-dark rounded-pill px-5 py-2" data-bs-dismiss="modal" style="background-color: var(--text-dark);">Close</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <section class="counter-section mt-5">
        <div class="container">
            <div class="row g-4" id="counter-box">
                <div class="col-6 col-md-3 counter-item">
                    <div class="counter-icon"><i class="fa-solid fa-check"></i></div>
                    <div class="counter-number" data-target="{{ $counter->works_completed }}">0</div>
                    <div class="small text-uppercase tracking-wider">{{ __('messages.works_completed') }}</div>
                </div>
                <div class="col-6 col-md-3 counter-item">
                    <div class="counter-icon"><i class="fa-solid fa-calendar-days"></i></div>
                    <div class="counter-number" data-target="{{ $counter->years_of_experience_months }}">0</div>
                    <div class="small text-uppercase tracking-wider">{{ __('messages.years_exp') }}</div>
                </div>
                <div class="col-6 col-md-3 counter-item">
                    <div class="counter-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="counter-number" data-target="{{ $counter->total_clients }}">0</div>
                    <div class="small text-uppercase tracking-wider">{{ __('messages.clients') }}</div>
                </div>
                <div class="col-6 col-md-3 counter-item">
                    <div class="counter-icon"><i class="fa-solid fa-award"></i></div>
                    <div class="counter-number" data-target="{{ $counter->awards_count }}">0</div>
                    <div class="small text-uppercase tracking-wider">{{ __('messages.awards') }}</div>
                </div>
            </div>
        </div>
    </section>

    <section id="experience" class="py-5 my-5">
        <div class="container">
            <div class="section-header" data-aos="fade-right">
                <h2>{{ __('messages.experience') }}</h2>
                <div class="line"></div>
            </div>

            <h4 class="fw-bold mb-4" style="color: var(--accent-brown);" data-aos="fade-up"># {{ __('messages.projects_sub') }}</h4>
            <div class="swiper landscapeSwiper mb-5" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper-wrapper">
                    @foreach($projects as $project)
                    <div class="swiper-slide">
                        <div class="portfolio-card landscape" data-bs-toggle="modal" data-bs-target="#projModal{{ $project->id }}">
                            <img src="{{ asset('storage/' . $project->photo) }}" alt="Project">
                            <div class="card-overlay">
                                <div class="overlay-text">
                                    <h5 class="fw-bold m-0">{{ $currentLocale == 'id' ? $project->title_id : $project->title_en }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination mt-4 position-relative"></div>
            </div>

            <h4 class="fw-bold mb-4 mt-5" style="color: var(--accent-brown);" data-aos="fade-up"># {{ __('messages.work_exp_sub') }}</h4>
            <div class="swiper landscapeSwiper" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper-wrapper">
                    @foreach($workExperiences as $work)
                    <div class="swiper-slide">
                        <div class="portfolio-card landscape" data-bs-toggle="modal" data-bs-target="#workModal{{ $work->id }}">
                            <img src="{{ asset('storage/' . $work->photo) }}" alt="Work">
                            <div class="card-overlay">
                                <div class="overlay-text">
                                    <h5 class="fw-bold m-0">{{ $currentLocale == 'id' ? $work->title_id : $work->title_en }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination mt-4 position-relative"></div>
            </div>
        </div>
    </section>

    @foreach($projects as $project)
    <div class="modal fade" id="projModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="background-color: var(--bg-cream); border: none; border-radius: 20px;">
                <div class="modal-body p-4 text-center">
                    <img src="{{ asset('storage/' . $project->photo) }}" class="img-fluid rounded-3 mb-4 zoomable-img" style="max-height: 50vh; width: 100%; object-fit: contain;" alt="Project Image" onclick="openFullscreen(this)" title="Klik untuk Full Screen">
                    
                    <h4 class="fw-bold mb-3" style="color: var(--text-dark);">{{ $currentLocale == 'id' ? $project->title_id : $project->title_en }}</h4>
                    <p class="text-secondary mb-4">{{ $currentLocale == 'id' ? $project->desc_id : $project->desc_en }}</p>
                    
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        @if($project->project_link)
                            <a href="{{ $project->project_link }}" target="_blank" class="btn-custom" style="padding: 10px 24px;">
                                <i class="fa-solid fa-link"></i> Visit Project
                            </a>
                        @endif
                        <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal" style="background-color: var(--text-dark);">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    @foreach($workExperiences as $work)
    <div class="modal fade" id="workModal{{ $work->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4" style="background-color: var(--bg-cream); border: none; border-radius: 20px;">
                <div class="modal-body">
                    <img src="{{ asset('storage/' . $work->photo) }}" class="img-fluid rounded-3 mb-4 zoomable-img" style="max-height: 50vh; width: 100%; object-fit: contain;" alt="Work Image" onclick="openFullscreen(this)" title="Klik untuk Full Screen">
                    
                    <h4 class="fw-bold mb-3" style="color: var(--text-dark);">{{ $currentLocale == 'id' ? $work->title_id : $work->title_en }}</h4>
                    <p class="text-secondary mb-4">{{ $currentLocale == 'id' ? $work->desc_id : $work->desc_en }}</p>
                    <button type="button" class="btn btn-dark rounded-pill px-5 py-2" data-bs-dismiss="modal" style="background-color: var(--text-dark);">Close</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <section id="achievement" class="py-5" style="background-color: rgba(176, 186, 153, 0.1);">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <h2>{{ __('messages.achievements_title') }}</h2>
                <div class="line mx-auto"></div>
            </div>

            <div class="swiper landscapeSwiper" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper-wrapper">
                    @foreach($achievements as $ach)
                    <div class="swiper-slide">
                        <div class="portfolio-card achievement-card" data-bs-toggle="modal" data-bs-target="#achModal{{ $ach->id }}">
                            <img src="{{ asset('storage/' . $ach->photo) }}" alt="Achievement">
                            <div class="card-overlay">
                                <div class="overlay-text">
                                    <h5 class="fw-bold m-0 text-center">{{ $currentLocale == 'id' ? $ach->title_id : $ach->title_en }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination mt-4 position-relative"></div>
            </div>
        </div>
    </section>

    @foreach($achievements as $ach)
    <div class="modal fade" id="achModal{{ $ach->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-2" style="background-color: var(--bg-cream); border: none; border-radius: 20px;">
                <div class="modal-body text-center">
                    <img src="{{ asset('storage/' . $ach->photo) }}" class="img-fluid rounded-3 mb-4" style="max-height: 60vh; object-fit: contain;" alt="Full Certificate">
                    
                    <h4 class="fw-bold mb-3" style="color: var(--text-dark);">{{ $currentLocale == 'id' ? $ach->title_id : $ach->title_en }}</h4>
                    <p class="text-secondary mb-4">{{ $currentLocale == 'id' ? $ach->desc_id : $ach->desc_en }}</p>
                    <button type="button" class="btn btn-dark rounded-pill px-5 py-2" data-bs-dismiss="modal" style="background-color: var(--text-dark);">Close</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <section id="contact" class="py-5 my-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center" data-aos="zoom-in">
                    <div class="contact-form">
                        <h2 class="fw-bold mb-3">{{ __('messages.contact') }}</h2>
                        <p class="text-secondary mb-5">{{ __('messages.contact_prompt') }}</p>
                        
                        <form id="waContactForm">
                            <input type="text" class="form-control" id="clientName" placeholder="{{ __('messages.name_label') }}" required>
                            <button type="submit" class="btn-custom w-100 justify-content-center border-0 mt-3" style="background-color: var(--accent-green); color: var(--text-dark); padding: 15px;">
                                <i class="fa-brands fa-whatsapp fs-5"></i> {{ __('messages.send_wa') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center py-4 text-secondary">
        <p class="mb-0 small">&copy; 2026 {{ $profile->full_name }}. Crafted with precision.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/typed.js@2.0.16/dist/typed.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    <script>
        // 1. Initialize AOS Animations
        AOS.init({
            once: true,
            offset: 60,
            duration: 800,
            easing: 'ease-out-cubic',
        });

        // 2. Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.getElementById('navbar').classList.add('scrolled');
            } else {
                document.getElementById('navbar').classList.remove('scrolled');
            }
        });

        // 3. Typed.js
        const rolesData = @json($currentLocale == 'id' ? $profile->roles_id : $profile->roles_en);
        new Typed('#typed-roles', {
            strings: rolesData,
            typeSpeed: 50,
            backSpeed: 30,
            backDelay: 2000,
            loop: true
        });

        // 4. Swiper Initialization (Smooth Sliders)
        var activitySwiper = new Swiper(".activitySwiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            speed: 700,
            pagination: { el: ".swiper-pagination", clickable: true },
            breakpoints: {
                768: { slidesPerView: 2 },
                992: { slidesPerView: 3 }
            }
        });

        var landscapeSwiper = new Swiper(".landscapeSwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            speed: 700,
            pagination: { el: ".swiper-pagination", clickable: true },
            breakpoints: {
                768: { slidesPerView: 2 },
                992: { slidesPerView: 3 }
            }
        });

        // 5. Counter Animation (eased)
        const counters = document.querySelectorAll('.counter-number');
        const countObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = +entry.target.getAttribute('data-target');
                    const duration = 1400;
                    const startTime = performance.now();
                    const easeOutCubic = t => 1 - Math.pow(1 - t, 3);

                    const updateCount = (now) => {
                        const elapsed = now - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const eased = easeOutCubic(progress);
                        entry.target.innerText = Math.floor(eased * target);
                        if (progress < 1) {
                            requestAnimationFrame(updateCount);
                        } else {
                            entry.target.innerText = target;
                        }
                    };
                    requestAnimationFrame(updateCount);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => countObserver.observe(counter));

        // 6. WhatsApp Submit
        const waForm = document.getElementById('waContactForm');
        if (waForm) {
            waForm.addEventListener('submit', function(e) {
                e.preventDefault(); // Mencegah form merefresh halaman
                
                const name = document.getElementById('clientName').value;
                const textMessage = encodeURIComponent(`Halo Radja, saya ${name}...`);
                
                // Ambil nomor dari database CMS (pastikan format di CMS sudah 628...)
                let waNumber = "{{ $profile->whatsapp_number }}"; 
                
                // JIKA CMS KOSONG/GAGAL, gunakan nomor fallback (ganti dengan nomormu)
                if (!waNumber || waNumber.trim() === "") {
                    waNumber = "6281384435936";                }

                // Hapus karakter '+' atau spasi jika tidak sengaja terinput di CMS
                waNumber = waNumber.replace(/[^a-zA-Z0-9]/g, '');

                // Buka tab baru ke WhatsApp
                const waUrl = `https://wa.me/${waNumber}?text=${textMessage}`;
                window.open(waUrl, '_blank');
            });
        }
    </script>
</body>
</html>