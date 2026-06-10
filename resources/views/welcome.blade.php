<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>FarmaHeal | Apotik Online Lengkap dan Tepercaya</title>
    <meta name="description" content="FarmaHeal adalah apotik online terpercaya dengan obat, vitamin, suplemen, dan produk kesehatan lengkap. Pengiriman cepat, mudah, dan aman untuk keluarga Anda.">
    <meta name="keywords" content="FarmaHeal,Apotik Online,Beli Obat Online,Vitamin,Suplemen,Produk Kesehatan">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f7f8fa; color: #1a1a2e; margin: 0; overflow-x: hidden; }

        /* ---- TOPBAR ---- */
        .topbar {
            background: #005cb1;
            color: #fff;
            font-size: 12px;
            padding: 6px 0;
        }
        .topbar a { color: #fff; text-decoration: none; opacity: 0.85; }
        .topbar a:hover { opacity: 1; }

        /* ---- NAV ---- */
        .main-nav {
            background: #fff;
            border-bottom: 1px solid #e8ecf0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            width: 100%;
        }
        .nav-inner {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            height: 70px;
            gap: 20px;
        }
        .logo { display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0; }
        .logo-badge {
            background: #005cb1;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            padding: 6px 12px;
            border-radius: 8px;
            letter-spacing: -0.3px;
        }
        .logo-text { font-size: 18px; font-weight: 800; color: #005cb1; letter-spacing: -0.5px; }

        .search-bar {
            flex: 1;
            max-width: 560px;
            display: flex;
            align-items: center;
            background: #f0f4f8;
            border-radius: 10px;
            border: 1.5px solid transparent;
            transition: border-color 0.2s;
            overflow: hidden;
        }
        .search-bar:focus-within { border-color: #005cb1; background: #fff; }
        .search-bar input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 10px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            outline: none;
            color: #333;
        }
        .search-bar button {
            background: #005cb1;
            border: none;
            padding: 10px 18px;
            color: #fff;
            cursor: pointer;
            font-size: 15px;
            height: 100%;
            transition: background 0.2s;
        }
        .search-bar button:hover { background: #004d99; }

        .nav-actions { display: flex; align-items: center; gap: 16px; margin-left: auto; }
        .nav-btn {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; font-weight: 600;
            padding: 8px 16px; border-radius: 8px;
            text-decoration: none; transition: all 0.2s;
            cursor: pointer; border: none;
        }
        .nav-btn-outline { color: #005cb1; border: 1.5px solid #005cb1; background: transparent; }
        .nav-btn-outline:hover { background: #005cb1; color: #fff; }
        .nav-btn-filled { background: #005cb1; color: #fff; }
        .nav-btn-filled:hover { background: #004d99; }

        /* Sub Nav */
        .sub-nav {
            background: #fff;
            border-bottom: 1px solid #eef0f3;
            width: 100%;
            overflow-x: auto;
        }
        .sub-nav-inner {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            gap: 28px;
            height: 44px;
            align-items: center;
        }
        .sub-nav a {
            font-size: 13px;
            font-weight: 500;
            color: #555;
            text-decoration: none;
            white-space: nowrap;
            transition: color 0.2s;
            display: flex; align-items: center; gap: 5px;
        }
        .sub-nav a:hover, .sub-nav a.active { color: #005cb1; font-weight: 600; }

        /* ---- HERO SWIPER ---- */
        .hero-wrap { width: 100%; max-width: 1200px; margin: 20px auto 0; padding: 0 20px; }
        .swiper-hero { border-radius: 16px; overflow: hidden; }
        .swiper-hero .swiper-slide img { width: 100%; height: 380px; object-fit: cover; }
        .swiper-button-next, .swiper-button-prev {
            color: #005cb1;
            background: rgba(255,255,255,0.92);
            width: 38px; height: 38px;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .swiper-button-next::after, .swiper-button-prev::after { font-size: 15px; font-weight: 800; }
        .swiper-pagination-bullet-active { background: #005cb1 !important; }

        /* ---- SERVICE CARDS ---- */
        .section { width: 100%; max-width: 1200px; margin: 0 auto; padding: 24px 20px; }
        .service-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-top: -30px;
            position: relative;
            z-index: 10;
        }
        .service-card {
            background: #fff;
            border-radius: 14px;
            padding: 18px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            border: 1.5px solid transparent;
            text-decoration: none;
            color: inherit;
            transition: all 0.25s;
            cursor: pointer;
        }
        .service-card:hover { border-color: #005cb1; transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,92,177,0.13); }
        .service-card.ai-card { border-color: #005cb1; background: linear-gradient(135deg, #f0f7ff, #e8f2ff); }
        .service-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .service-label { font-size: 13px; font-weight: 700; color: #1a1a2e; }
        .service-sublabel { font-size: 11px; color: #888; margin-top: 2px; }

        /* ---- SECTION HEADER ---- */
        .sec-hdr { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .sec-title { font-size: 20px; font-weight: 800; color: #1a1a2e; }
        .sec-link { font-size: 13px; font-weight: 600; color: #005cb1; text-decoration: none; display: flex; align-items: center; gap: 4px; }
        .sec-link:hover { text-decoration: underline; }

        /* ---- CATEGORY GRID ---- */
        .cat-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 14px;
        }
        .cat-item {
            text-align: center;
            text-decoration: none;
            color: inherit;
            padding: 14px 8px;
            border-radius: 14px;
            background: #fff;
            border: 1.5px solid #eef0f3;
            transition: all 0.25s;
        }
        .cat-item:hover { border-color: #005cb1; background: #f0f7ff; transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,92,177,0.1); }
        .cat-icon {
            width: 56px; height: 56px;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: #f0f7ff;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .cat-item:hover .cat-icon { transform: scale(1.08); }
        .cat-icon img { width: 36px; height: 36px; object-fit: contain; }
        .cat-name { font-size: 11.5px; font-weight: 600; color: #444; line-height: 1.3; }

        /* ---- STATS BAR ---- */
        .stats-bar {
            background: linear-gradient(135deg, #005cb1 0%, #0072d6 100%);
            border-radius: 20px;
            padding: 36px 48px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            text-align: center;
        }
        .stat-item { color: #fff; }
        .stat-num { font-size: 36px; font-weight: 900; letter-spacing: -1px; }
        .stat-label { font-size: 14px; opacity: 0.85; margin-top: 4px; font-weight: 500; }
        .stat-divider { width: 1px; height: 60px; background: rgba(255,255,255,0.2); }

        /* ---- FEATURES GRID ---- */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .feature-card {
            background: #fff;
            border-radius: 16px;
            padding: 28px 24px;
            border: 1.5px solid #eef0f3;
            transition: all 0.25s;
        }
        .feature-card:hover { border-color: #005cb1; box-shadow: 0 8px 28px rgba(0,92,177,0.1); }
        .feature-icon-wrap {
            width: 52px; height: 52px;
            background: #f0f7ff;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
        }
        .feature-title { font-size: 16px; font-weight: 700; margin-bottom: 8px; }
        .feature-desc { font-size: 13px; color: #666; line-height: 1.6; }

        /* ---- AI BANNER ---- */
        .ai-banner {
            background: linear-gradient(135deg, #005cb1 0%, #0090ff 100%);
            border-radius: 20px;
            padding: 48px 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
        }
        .ai-banner::before {
            content: '';
            position: absolute;
            right: -60px; top: -60px;
            width: 280px; height: 280px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }
        .ai-banner::after {
            content: '';
            position: absolute;
            right: 80px; bottom: -80px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .ai-banner-content { position: relative; z-index: 2; }
        .ai-banner-eyebrow {
            font-size: 12px; font-weight: 700;
            background: rgba(255,255,255,0.2);
            color: #fff;
            padding: 4px 12px; border-radius: 20px;
            display: inline-block;
            margin-bottom: 16px;
            letter-spacing: 0.5px;
        }
        .ai-banner h2 { font-size: 30px; font-weight: 800; color: #fff; margin-bottom: 12px; line-height: 1.2; }
        .ai-banner p { font-size: 15px; color: rgba(255,255,255,0.85); margin-bottom: 24px; max-width: 480px; }
        .ai-banner-btn {
            background: #fff;
            color: #005cb1;
            font-size: 14px; font-weight: 700;
            padding: 13px 28px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            cursor: pointer; border: none;
        }
        .ai-banner-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.18); }
        .ai-banner-visual {
            position: relative; z-index: 2;
            font-size: 100px;
            opacity: 0.9;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* ---- PRODUCT CATEGORIES (Health Condition) ---- */
        .health-cat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
        .health-cat-card {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            border: 1.5px solid #eef0f3;
            display: flex;
            align-items: center;
            gap: 16px;
            text-decoration: none;
            color: inherit;
            transition: all 0.25s;
        }
        .health-cat-card:hover { border-color: #005cb1; transform: translateY(-2px); box-shadow: 0 6px 24px rgba(0,92,177,0.1); }
        .health-cat-icon { font-size: 32px; flex-shrink: 0; }
        .health-cat-title { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
        .health-cat-desc { font-size: 12px; color: #888; line-height: 1.4; }

        /* ---- PARTNER LOGOS ---- */
        .partner-logos {
            display: flex;
            align-items: center;
            gap: 32px;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px 0;
        }
        .partner-logo {
            background: #fff;
            border-radius: 10px;
            padding: 14px 24px;
            border: 1.5px solid #eef0f3;
            font-size: 13px;
            font-weight: 700;
            color: #555;
            transition: all 0.2s;
        }
        .partner-logo:hover { border-color: #005cb1; color: #005cb1; }

        /* ---- APP DOWNLOAD ---- */
        .app-section {
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f2ff 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
        }
        .app-content { padding: 48px 48px; }
        .app-eyebrow {
            font-size: 12px; font-weight: 700; color: #005cb1;
            letter-spacing: 1px; text-transform: uppercase;
            margin-bottom: 14px;
        }
        .app-content h2 { font-size: 28px; font-weight: 800; margin-bottom: 12px; line-height: 1.2; }
        .app-content p { font-size: 14px; color: #555; margin-bottom: 24px; max-width: 420px; line-height: 1.6; }
        .app-badges { display: flex; gap: 12px; flex-wrap: wrap; }
        .app-badge {
            display: flex; align-items: center; gap: 10px;
            background: #1a1a2e;
            color: #fff;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .app-badge:hover { background: #005cb1; transform: translateY(-2px); }
        .app-badge-icon { font-size: 20px; }
        .app-badge-text-small { font-size: 10px; opacity: 0.7; }
        .app-badge-text-big { font-size: 14px; font-weight: 700; }
        .app-image { padding: 20px; }
        .app-image img { width: 260px; object-fit: contain; border-radius: 12px; }

        /* ---- ARTICLES ---- */
        .article-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .article-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid #eef0f3;
            text-decoration: none;
            color: inherit;
            transition: all 0.25s;
        }
        .article-card:hover { border-color: #005cb1; transform: translateY(-3px); box-shadow: 0 8px 28px rgba(0,92,177,0.1); }
        .article-img { width: 100%; height: 160px; object-fit: cover; background: #e8f2ff; }
        .article-img-placeholder {
            width: 100%; height: 160px;
            background: linear-gradient(135deg, #e8f2ff, #d0e8ff);
            display: flex; align-items: center; justify-content: center;
            font-size: 48px;
        }
        .article-body { padding: 16px; }
        .article-tag {
            font-size: 10px; font-weight: 700;
            background: #f0f7ff; color: #005cb1;
            padding: 3px 8px; border-radius: 4px;
            display: inline-block; margin-bottom: 8px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .article-title { font-size: 13px; font-weight: 700; line-height: 1.4; margin-bottom: 8px; }
        .article-date { font-size: 11px; color: #999; }

        /* ---- MERCHANT SECTION ---- */
        .merchant-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }
        .merchant-card {
            background: #fff;
            border-radius: 20px;
            padding: 36px;
            border: 1.5px solid #eef0f3;
            display: flex;
            flex-direction: column;
        }
        .merchant-eyebrow {
            font-size: 11px; font-weight: 700; color: #005cb1;
            letter-spacing: 1px; text-transform: uppercase;
            margin-bottom: 14px;
        }
        .merchant-card h3 { font-size: 22px; font-weight: 800; margin-bottom: 12px; line-height: 1.3; }
        .merchant-card p { font-size: 13px; color: #666; line-height: 1.6; margin-bottom: 24px; }
        .check-list { list-style: none; padding: 0; margin: 0 0 28px; display: flex; flex-direction: column; gap: 8px; }
        .check-list li { display: flex; align-items: flex-start; gap: 10px; font-size: 13px; color: #444; }
        .check-list li::before {
            content: '';
            width: 20px; height: 20px;
            background: #005cb1;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3E%3Cpath d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z'/%3E%3C/svg%3E");
            background-size: 14px;
            background-repeat: no-repeat;
            background-position: center;
            background-color: #005cb1;
            margin-top: 1px;
        }
        .merchant-btn {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 14px; font-weight: 700;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer; border: none;
            align-self: flex-start;
        }
        .btn-primary { background: #005cb1; color: #fff; }
        .btn-primary:hover { background: #004d99; transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,92,177,0.25); }
        .btn-outline { background: transparent; color: #005cb1; border: 2px solid #005cb1; }
        .btn-outline:hover { background: #005cb1; color: #fff; }

        /* ---- FOOTER ---- */
        .footer {
            background: #fff;
            border-top: 1px solid #eef0f3;
            margin-top: 48px;
        }
        .footer-top {
            max-width: 1200px;
            margin: 0 auto;
            padding: 48px 20px 36px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            gap: 40px;
        }
        .footer-logo { font-size: 20px; font-weight: 900; color: #005cb1; margin-bottom: 12px; }
        .footer-desc { font-size: 13px; color: #666; line-height: 1.7; margin-bottom: 20px; }
        .footer-social { display: flex; gap: 10px; }
        .social-btn {
            width: 36px; height: 36px;
            background: #f0f4f8;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .social-btn:hover { background: #005cb1; transform: translateY(-2px); }
        .footer-col h4 { font-size: 13px; font-weight: 700; margin-bottom: 16px; color: #1a1a2e; }
        .footer-col ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
        .footer-col a { font-size: 13px; color: #666; text-decoration: none; transition: color 0.2s; }
        .footer-col a:hover { color: #005cb1; }
        .footer-bottom {
            border-top: 1px solid #eef0f3;
            padding: 20px;
        }
        .footer-bottom-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #999;
        }
        .footer-payment { display: flex; align-items: center; gap: 8px; }
        .payment-badge {
            background: #f0f4f8;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            color: #555;
        }
        .iso-badge {
            display: flex; align-items: center; gap: 8px;
            background: #f0f7ff;
            border: 1.5px solid #d0e8ff;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 11px; font-weight: 600; color: #005cb1;
        }

        /* ============================
           AI ASSISTANT CHATBOT WIDGET
           ============================ */
        #ai-fab {
            position: fixed;
            bottom: 28px; right: 28px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }
        #ai-fab-btn {
            width: 60px; height: 60px;
            background: linear-gradient(135deg, #005cb1, #0090ff);
            border-radius: 50%;
            border: none;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 28px rgba(0,92,177,0.38);
            transition: all 0.25s;
            position: relative;
        }
        #ai-fab-btn:hover { transform: scale(1.08); box-shadow: 0 12px 36px rgba(0,92,177,0.45); }
        #ai-fab-btn svg { width: 28px; height: 28px; fill: #fff; }
        .fab-pulse {
            position: absolute;
            top: -3px; right: -3px;
            width: 14px; height: 14px;
            background: #22c55e;
            border-radius: 50%;
            border: 2px solid #fff;
            animation: pulseDot 2s infinite;
        }
        @keyframes pulseDot {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.25); }
        }
        #ai-tooltip {
            background: #1a1a2e;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 8px;
            white-space: nowrap;
            box-shadow: 0 4px 14px rgba(0,0,0,0.15);
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

        /* Chat Panel */
        #ai-chat-panel {
            position: fixed;
            bottom: 100px; right: 28px;
            z-index: 9998;
            width: 380px;
            max-height: 580px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.18);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0.9) translateY(20px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        #ai-chat-panel.open {
            transform: scale(1) translateY(0);
            opacity: 1;
            pointer-events: all;
        }
        .chat-header {
            background: linear-gradient(135deg, #005cb1, #0090ff);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .chat-header-avatar {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .chat-header-info h4 { font-size: 14px; font-weight: 700; color: #fff; margin: 0; }
        .chat-header-info p { font-size: 11px; color: rgba(255,255,255,0.75); margin: 2px 0 0; }
        .chat-header-close {
            margin-left: auto;
            background: rgba(255,255,255,0.15);
            border: none; cursor: pointer;
            color: #fff; font-size: 18px;
            width: 32px; height: 32px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s;
        }
        .chat-header-close:hover { background: rgba(255,255,255,0.25); }

        .chat-body {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #f7f8fa;
        }
        .chat-body::-webkit-scrollbar { width: 4px; }
        .chat-body::-webkit-scrollbar-thumb { background: #d0d5dd; border-radius: 4px; }

        .chat-msg { display: flex; gap: 8px; animation: msgIn 0.3s ease; }
        @keyframes msgIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .chat-msg.user { flex-direction: row-reverse; }
        .msg-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            background: #e8f2ff;
        }
        .chat-msg.user .msg-avatar { background: #005cb1; color: #fff; font-weight: 700; font-size: 12px; }
        .msg-bubble {
            max-width: 82%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 13px;
            line-height: 1.55;
        }
        .chat-msg.bot .msg-bubble { background: #fff; color: #1a1a2e; border-radius: 4px 14px 14px 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .chat-msg.user .msg-bubble { background: #005cb1; color: #fff; border-radius: 14px 4px 14px 14px; }

        .quick-chips { display: flex; gap: 6px; flex-wrap: wrap; padding: 0 16px 4px; }
        .quick-chip {
            font-size: 12px; font-weight: 600;
            background: #f0f7ff;
            color: #005cb1;
            border: 1.5px solid #d0e8ff;
            border-radius: 20px;
            padding: 5px 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .quick-chip:hover { background: #005cb1; color: #fff; border-color: #005cb1; }

        .chat-footer {
            padding: 14px 16px;
            border-top: 1px solid #eef0f3;
            display: flex;
            gap: 8px;
            background: #fff;
        }
        #chat-input {
            flex: 1;
            border: 1.5px solid #e0e6ed;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s;
        }
        #chat-input:focus { border-color: #005cb1; }
        #chat-send {
            background: #005cb1;
            border: none;
            border-radius: 10px;
            width: 40px; height: 40px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        #chat-send:hover { background: #004d99; }
        #chat-send svg { width: 18px; height: 18px; fill: #fff; }

        .chat-typing {
            display: flex; gap: 4px; align-items: center;
            padding: 10px 14px;
            background: #fff;
            border-radius: 4px 14px 14px 14px;
            width: fit-content;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .typing-dot {
            width: 7px; height: 7px;
            background: #aaa;
            border-radius: 50%;
            animation: typingBounce 1.4s infinite ease-in-out;
        }
        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes typingBounce {
            0%, 60%, 100% { transform: translateY(0); background: #ccc; }
            30% { transform: translateY(-6px); background: #005cb1; }
        }

        /* Product chip in chat */
        .product-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f0f7ff;
            border: 1.5px solid #d0e8ff;
            border-radius: 10px;
            padding: 8px 12px;
            margin-top: 6px;
            text-decoration: none;
            color: inherit;
            transition: all 0.2s;
        }
        .product-chip:hover { border-color: #005cb1; background: #e0f0ff; }
        .product-chip-icon { font-size: 20px; }
        .product-chip-name { font-size: 12px; font-weight: 700; }
        .product-chip-price { font-size: 11px; color: #005cb1; font-weight: 600; }

        /* Responsive */
        @media (max-width: 768px) {
            .service-grid { grid-template-columns: repeat(2, 1fr); }
            .cat-grid { grid-template-columns: repeat(4, 1fr); }
            .stats-bar { flex-direction: column; gap: 28px; padding: 28px 24px; }
            .stat-divider { display: none; }
            .features-grid { grid-template-columns: 1fr; }
            .ai-banner { flex-direction: column; padding: 32px 28px; text-align: center; }
            .ai-banner-visual { font-size: 64px; }
            .health-cat-grid { grid-template-columns: repeat(2, 1fr); }
            .article-grid { grid-template-columns: repeat(2, 1fr); }
            .merchant-grid { grid-template-columns: 1fr; }
            .footer-top { grid-template-columns: 1fr 1fr; }
            .app-section { flex-direction: column; }
            .app-image { display: none; }
            #ai-chat-panel { width: calc(100vw - 40px); right: 20px; }
        }
    </style>
</head>
<body>

<!-- ===== TOPBAR ===== -->
<div class="topbar">
    <div style="width:100%;max-width:1200px;margin:0 auto;padding:0 20px;display:flex;justify-content:space-between;align-items:center;">
        <div style="display:flex;gap:20px;">
            <a href="#">Unduh Aplikasi FarmaHeal</a>
            <span style="opacity:0.3">|</span>
            <a href="#">Kontak Customer Service</a>
            <span style="opacity:0.3">|</span>
            <a href="{{ route('creator.profile') }}">Profil Kreator</a>
        </div>
        <div style="display:flex;gap:16px;">
            <a href="#">Beranda</a>
            <a href="#">Artikel</a>
            <a href="{{ route('products.index') }}">Katalog Produk</a>
            <a href="#">Kemitraan</a>
        </div>
    </div>
</div>

<!-- ===== MAIN NAV ===== -->
<nav class="main-nav">
    <div class="nav-inner">
        <a href="/" class="logo">
            <span class="logo-badge">FH</span>
            <span class="logo-text">FarmaHeal</span>
        </a>

        <div class="search-bar">
            <form action="{{ route('products.search') }}" method="GET" style="display:flex;flex:1;">
                <input type="text" name="q" placeholder="Cari nama obat, keluhan, atau brand...">
                <button type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                </button>
            </form>
        </div>

        <div class="nav-actions">
            <a href="{{ route('health-assistant.index') }}" class="nav-btn nav-btn-outline">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                Asisten AI
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="nav-btn nav-btn-filled">Dashboard</a>
            @else
                <a href="{{ route('login') }}" style="font-size:13px;font-weight:600;color:#444;text-decoration:none;">Masuk</a>
                <a href="{{ route('register') }}" class="nav-btn nav-btn-filled">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<!-- Sub Nav -->
<div class="sub-nav">
    <div class="sub-nav-inner">
        <a href="{{ route('products.index') }}" class="{{ !request()->is('kategori/*') ? 'active' : '' }}">Semua Produk</a>
        @foreach($navCategories as $navCat)
            <a href="{{ route('products.byCategory', $navCat->slug) }}" class="{{ request()->is('kategori/'.$navCat->slug) ? 'active' : '' }}">
                {{ $navCat->name }}
            </a>
        @endforeach
    </div>
</div>

<!-- ===== HERO SWIPER ===== -->
<div class="hero-wrap">
    <div class="swiper swiper-hero">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div style="background:linear-gradient(135deg,#005cb1 0%,#0090ff 60%,#00c6fb 100%);height:380px;display:flex;align-items:center;justify-content:space-between;padding:0 64px;position:relative;overflow:hidden;">
                    <div style="position:absolute;right:-80px;top:-80px;width:400px;height:400px;background:rgba(255,255,255,0.06);border-radius:50%;"></div>
                    <div style="position:absolute;right:100px;bottom:-60px;width:250px;height:250px;background:rgba(255,255,255,0.04);border-radius:50%;"></div>
                    <div style="position:relative;z-index:2;">
                        <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,0.7);letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;">#APOTIK TAP I ONLINE</div>
                        <h1 style="font-size:42px;font-weight:900;color:#fff;line-height:1.15;margin-bottom:16px;">One Stop Digital<br>Solution Kesehatan</h1>
                        <p style="font-size:16px;color:rgba(255,255,255,0.8);margin-bottom:28px;max-width:420px;">Apotek online terpercaya dengan 50.000+ produk kesehatan. Pengiriman cepat ke seluruh Indonesia.</p>
                        <div style="display:flex;gap:12px;">
                            <a href="{{ route('products.index') }}" style="background:#fff;color:#005cb1;font-size:14px;font-weight:700;padding:13px 28px;border-radius:10px;text-decoration:none;transition:all 0.2s;display:inline-block;">Belanja Sekarang</a>
                            <button onclick="openChat()" style="background:rgba(255,255,255,0.15);color:#fff;font-size:14px;font-weight:700;padding:13px 28px;border-radius:10px;border:1.5px solid rgba(255,255,255,0.4);cursor:pointer;transition:all 0.2s;">Konsultasi AI</button>
                        </div>
                    </div>
                    <div style="font-size:120px;position:relative;z-index:2;animation:float 3s ease-in-out infinite;">💊</div>
                </div>
            </div>
            <div class="swiper-slide">
                <div style="background:linear-gradient(135deg,#0f4c81 0%,#005cb1 60%,#1e88e5 100%);height:380px;display:flex;align-items:center;justify-content:space-between;padding:0 64px;position:relative;overflow:hidden;">
                    <div style="position:absolute;left:-100px;top:-100px;width:400px;height:400px;background:rgba(255,255,255,0.04);border-radius:50%;"></div>
                    <div style="position:relative;z-index:2;">
                        <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,0.7);letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;">#1 ONLINE PHARMACY</div>
                        <h2 style="font-size:38px;font-weight:900;color:#fff;line-height:1.15;margin-bottom:16px;">Tanya AI untuk<br>Rekomendasi Obat</h2>
                        <p style="font-size:16px;color:rgba(255,255,255,0.8);margin-bottom:28px;max-width:420px;">Deskripsikan gejala Anda dan dapatkan rekomendasi obat yang tepat secara instan.</p>
                        <button onclick="openChat()" style="background:#fff;color:#005cb1;font-size:14px;font-weight:700;padding:13px 28px;border-radius:10px;border:none;cursor:pointer;transition:all 0.2s;">Mulai Konsultasi</button>
                    </div>
                    <div style="font-size:120px;position:relative;z-index:2;animation:float 3s ease-in-out infinite 1s;">🤖</div>
                </div>
            </div>
            <div class="swiper-slide">
                <div style="background:linear-gradient(135deg,#004a9a 0%,#0066cc 60%,#0099e6 100%);height:380px;display:flex;align-items:center;justify-content:space-between;padding:0 64px;position:relative;overflow:hidden;">
                    <div style="position:relative;z-index:2;">
                        <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,0.7);letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;">APOTEK MITRA 7.000+</div>
                        <h2 style="font-size:38px;font-weight:900;color:#fff;line-height:1.15;margin-bottom:16px;">Bergabung Sebagai<br>Mitra FarmaHeal</h2>
                        <p style="font-size:16px;color:rgba(255,255,255,0.8);margin-bottom:28px;max-width:420px;">Tingkatkan penjualan apotek Anda dengan bergabung bersama platform kami.</p>
                        <a href="#" style="background:#fff;color:#005cb1;font-size:14px;font-weight:700;padding:13px 28px;border-radius:10px;text-decoration:none;display:inline-block;">Gabung Sekarang</a>
                    </div>
                    <div style="font-size:120px;position:relative;z-index:2;animation:float 3s ease-in-out infinite 0.5s;">🏥</div>
                </div>
            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>
</div>

<!-- ===== SERVICE CARDS ===== -->
<div class="section" style="padding-top:40px;">
    <div class="service-grid">
        <a href="#" class="service-card">
            <div class="service-icon" style="background:#fff7ed;">📋</div>
            <div>
                <div class="service-label">Upload Resep</div>
                <div class="service-sublabel">Tebus resep dokter</div>
            </div>
        </a>
        <button onclick="openChat()" class="service-card ai-card" style="text-align:left;">
            <div class="service-icon" style="background:#005cb1;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
                    <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-7 12H7v-2h6v2zm3-4H7V8h9v2z"/>
                </svg>
            </div>
            <div>
                <div class="service-label" style="color:#005cb1;">Tanya AI</div>
                <div class="service-sublabel">Konsultasi Gejala Instan</div>
            </div>
        </button>
        <a href="#" class="service-card">
            <div class="service-icon" style="background:#f0fdf4;">🚚</div>
            <div>
                <div class="service-label">Lacak Pesanan</div>
                <div class="service-sublabel">Pantau pengiriman</div>
            </div>
        </a>
        <a href="#" class="service-card">
            <div class="service-icon" style="background:#fff0f0;">🏷️</div>
            <div>
                <div class="service-label">Promo Hari Ini</div>
                <div class="service-sublabel">Diskon spesial</div>
            </div>
        </a>
    </div>
</div>

<!-- ===== CATEGORY GRID ===== -->
<div class="section" style="padding-top:40px;">
    <div class="sec-hdr">
        <h2 class="sec-title">Cari Produk Berdasarkan Kondisi Kesehatan</h2>
        <a href="{{ route('products.index') }}" class="sec-link">Lihat Semua <span>&#8594;</span></a>
    </div>
    <div class="cat-grid">
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/3580/3580060.png" alt="Batuk Flu"></div>
            <div class="cat-name">Batuk & Flu</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png" alt="Anti Nyeri"></div>
            <div class="cat-name">Anti Nyeri</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/822/822143.png" alt="Vitamin"></div>
            <div class="cat-name">Vitamin</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/3022/3022831.png" alt="Lambung"></div>
            <div class="cat-name">Lambung</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/2785/2785536.png" alt="Diabetes"></div>
            <div class="cat-name">Diabetes</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/4006/4006511.png" alt="Hipertensi"></div>
            <div class="cat-name">Hipertensi</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/3004/3004458.png" alt="Demam"></div>
            <div class="cat-name">Demam</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/2785/2785442.png" alt="Diare"></div>
            <div class="cat-name">Diare</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/3588/3588389.png" alt="Antibiotik"></div>
            <div class="cat-name">Antibiotik</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/2840/2840513.png" alt="Asma"></div>
            <div class="cat-name">Asma</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/3074/3074767.png" alt="Antiseptik"></div>
            <div class="cat-name">Antiseptik</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/2382/2382533.png" alt="Alat Kesehatan"></div>
            <div class="cat-name">Alat Kesehatan</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/3043/3043169.png" alt="Herbal"></div>
            <div class="cat-name">Herbal</div>
        </a>
        <a href="{{ route('products.index') }}" class="cat-item">
            <div class="cat-icon"><img src="https://cdn-icons-png.flaticon.com/512/1946/1946429.png" alt="Kecantikan"></div>
            <div class="cat-name">Kecantikan</div>
        </a>
    </div>
</div>

<!-- ===== STATS BAR ===== -->
<div class="section" style="padding-top:32px;">
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-num">7.000+</div>
            <div class="stat-label">Mitra Farmasi</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <div class="stat-num">50.000+</div>
            <div class="stat-label">Master Produk</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <div class="stat-num">20.000+</div>
            <div class="stat-label">Transaksi Harian</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <div class="stat-num">480+</div>
            <div class="stat-label">Kota Jangkauan</div>
        </div>
    </div>
</div>

<!-- ===== BUY FEATURES ===== -->
<div class="section" style="padding-top:48px;">
    <div class="sec-hdr">
        <h2 class="sec-title">Beli Obat Praktis di FarmaHeal</h2>
    </div>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#005cb1" width="26" height="26">
                    <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div class="feature-title">Produk Terdaftar NIE BPOM</div>
            <div class="feature-desc">Produk yang terdaftar di semua mitra penjual kami memiliki Nomor Izin Edar yang valid dari BPOM, menjamin keamanan untuk keluarga Anda.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#005cb1" width="26" height="26">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div class="feature-title">Upload Resep atau Konsultasi Dokter</div>
            <div class="feature-desc">Dapatkan diagnosis, resep, dan obat yang tepat dari konsultasi dengan dokter dan apoteker profesional kapan saja.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#005cb1" width="26" height="26">
                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="feature-title">Harga Bersaing</div>
            <div class="feature-desc">FarmaHeal mematuhi peraturan harga eceran tertinggi dan memberikan harga terbaik yang bersaing di semua platform marketplace.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#005cb1" width="26" height="26">
                    <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <div class="feature-title">Pengiriman Cepat</div>
            <div class="feature-desc">Layanan antar cepat langsung ke pintu rumah Anda dengan berbagai pilihan kurir terpercaya di seluruh Indonesia.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#005cb1" width="26" height="26">
                    <path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <div class="feature-title">Penawaran Spesial</div>
            <div class="feature-desc">Download FarmaHeal sekarang dan nikmati berbagai promo eksklusif, diskon menarik, dan voucher spesial setiap harinya.</div>
        </div>
        <div class="feature-card">
            <div class="feature-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#005cb1" width="26" height="26">
                    <path d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                </svg>
            </div>
            <div class="feature-title">Konsultasi AI Gratis</div>
            <div class="feature-desc">Tanya Asisten AI FarmaHeal tentang gejala penyakit dan dapatkan rekomendasi obat yang sesuai secara instan dan gratis.</div>
        </div>
    </div>
</div>

<!-- ===== AI ASSISTANT BANNER ===== -->
<div class="section" style="padding-top:40px;">
    <div class="ai-banner">
        <div class="ai-banner-content">
            <span class="ai-banner-eyebrow">AI HEALTH ASSISTANT</span>
            <h2>Bingung Cari Obat<br>yang Tepat?</h2>
            <p>Konsultasikan keluhan kesehatan Anda dengan Smart AI Assistant kami secara gratis dan instan. Dapatkan rekomendasi obat berdasarkan gejala yang Anda rasakan.</p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <button onclick="openChat()" class="ai-banner-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                        <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-7 12H7v-2h6v2zm3-4H7V8h9v2z"/>
                    </svg>
                    Mulai Tanya AI
                </button>
                <a href="{{ route('health-assistant.index') }}" style="background:rgba(255,255,255,0.15);color:#fff;font-size:14px;font-weight:700;padding:13px 28px;border-radius:10px;text-decoration:none;display:inline-flex;align-items:center;gap:8px;border:1.5px solid rgba(255,255,255,0.4);">
                    Halaman Konsultasi
                </a>
            </div>
        </div>
        <div class="ai-banner-visual">🤖</div>
    </div>
</div>

<!-- ===== HEALTH CONDITION CATEGORIES ===== -->
<div class="section" style="padding-top:48px;">
    <div class="sec-hdr">
        <h2 class="sec-title">Belanja Aneka Produk Kesehatan</h2>
        <a href="{{ route('products.index') }}" class="sec-link">Lihat Katalog <span>&#8594;</span></a>
    </div>
    <div class="health-cat-grid">
        <a href="{{ route('products.index') }}" class="health-cat-card">
            <span class="health-cat-icon">💊</span>
            <div>
                <div class="health-cat-title">Obat Resep dan Herbal</div>
                <div class="health-cat-desc">Menyediakan beragam pilihan obat berdasarkan kondisi kesehatan.</div>
            </div>
        </a>
        <a href="{{ route('products.index') }}" class="health-cat-card">
            <span class="health-cat-icon">🧬</span>
            <div>
                <div class="health-cat-title">Suplemen dan Vitamin</div>
                <div class="health-cat-desc">Temukan kombinasi tepat untuk mendukung aktivitas harian.</div>
            </div>
        </a>
        <a href="{{ route('products.index') }}" class="health-cat-card">
            <span class="health-cat-icon">🩺</span>
            <div>
                <div class="health-cat-title">Alat Kesehatan</div>
                <div class="health-cat-desc">Alat kesehatan untuk mendukung perawatan dan pemantauan.</div>
            </div>
        </a>
        <a href="{{ route('products.index') }}" class="health-cat-card">
            <span class="health-cat-icon">🧴</span>
            <div>
                <div class="health-cat-title">OTC dan Consumer Health</div>
                <div class="health-cat-desc">Produk OTC dan Consumer Health untuk kesehatan sehari-hari.</div>
            </div>
        </a>
    </div>
</div>

<!-- ===== APP DOWNLOAD ===== -->
<div class="section" style="padding-top:48px;">
    <div class="app-section">
        <div class="app-content">
            <div class="app-eyebrow">Unduh Aplikasi FarmaHeal</div>
            <h2 style="color:#1a1a2e;">Beli Kebutuhan Obat<br>dengan Mudah</h2>
            <p>Beli kebutuhan obat generik atau resep, mulai dari kesehatan sampai produk kecantikan dan nikmati berbagai fitur serta promo menarik lainnya.</p>
            <div class="app-badges">
                <a href="#" class="app-badge">
                    <span class="app-badge-icon">&#63743;</span>
                    <div>
                        <div class="app-badge-text-small">Download on the</div>
                        <div class="app-badge-text-big">App Store</div>
                    </div>
                </a>
                <a href="#" class="app-badge">
                    <span class="app-badge-icon">&#9654;</span>
                    <div>
                        <div class="app-badge-text-small">Get it on</div>
                        <div class="app-badge-text-big">Google Play</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="app-image">
            <div style="width:260px;height:260px;background:linear-gradient(135deg,#005cb1,#0090ff);border-radius:24px;display:flex;align-items:center;justify-content:center;font-size:100px;box-shadow:0 20px 50px rgba(0,92,177,0.25);">📱</div>
        </div>
    </div>
</div>

<!-- ===== MERCHANT & BRAND SECTIONS ===== -->
<div class="section" style="padding-top:48px;">
    <div class="merchant-grid">
        <!-- Become Merchant -->
        <div class="merchant-card" style="background:linear-gradient(135deg,#f0f7ff,#fff);">
            <div class="merchant-eyebrow">UNTUK APOTEK</div>
            <h3>Tingkatkan Penjualan & Jangkauan Apotek Anda</h3>
            <p>Kami siap membantu apotek dari skala kecil hingga besar untuk menjangkau calon pelanggan potensial melalui berbagai marketplace terkemuka seperti Tokopedia, Shopee, Blibli, Lazada, dan masih banyak lagi.</p>
            <ul class="check-list">
                <li>Registrasi mudah & cepat</li>
                <li>Pertumbuhan omzet penjualan</li>
                <li>Jangkauan penjualan meluas</li>
                <li>Terintegrasi dan real time</li>
                <li>Proses settlement mudah</li>
                <li>Info tren penjualan</li>
            </ul>
            <a href="#" class="merchant-btn btn-primary">Gabung Menjadi Mitra</a>
        </div>

        <!-- For Brand -->
        <div class="merchant-card" style="background:linear-gradient(135deg,#fff7ed,#fff);">
            <div class="merchant-eyebrow" style="color:#e65c00;">UNTUK BRAND</div>
            <h3>Tingkatkan Awareness & Visibilitas Produk Anda</h3>
            <p>Perluas jangkauan pasar online Anda dengan mudah bersama FarmaHeal. Kami menghubungkan Anda dengan ribuan apotek dan berbagai platform marketplace untuk meningkatkan penjualan.</p>
            <ul class="check-list">
                <li>Berpengalaman dalam mengembangkan produk farmasi secara digital</li>
                <li>Memiliki jaringan warehouse dan distribusi yang kuat</li>
                <li>Sistem yang terintegrasi secara end to end & real time</li>
                <li>Menjamin legalitas dan kepatuhan terhadap peraturan BPOM</li>
                <li>Tim yang profesional di bidangnya</li>
                <li>Layanan pemasaran digital yang efektif & efisien</li>
            </ul>
            <a href="#" class="merchant-btn" style="background:#e65c00;color:#fff;">Hubungi Tim Kami</a>
        </div>
    </div>
</div>

<!-- ===== PARTNER LOGOS ===== -->
<div class="section" style="padding-top:48px;">
    <div class="sec-hdr">
        <h2 class="sec-title">Ecommerce Partner & Client</h2>
    </div>
    <div style="background:#fff;border-radius:16px;padding:28px;border:1.5px solid #eef0f3;">
        <div class="partner-logos">
            <div class="partner-logo">Tokopedia</div>
            <div class="partner-logo">Shopee</div>
            <div class="partner-logo">Blibli</div>
            <div class="partner-logo">Lazada</div>
            <div class="partner-logo">Halodoc</div>
            <div class="partner-logo">GrabHealth</div>
            <div class="partner-logo">GoMed</div>
            <div class="partner-logo">Klikdokter</div>
        </div>
    </div>
</div>

<!-- ===== ARTICLES ===== -->
<div class="section" style="padding-top:48px;padding-bottom:20px;">
    <div class="sec-hdr">
        <h2 class="sec-title">Tips dan Fakta Kesehatan Terbaru</h2>
        <a href="#" class="sec-link">Lihat Semua Artikel <span>&#8594;</span></a>
    </div>
    <p style="font-size:14px;color:#888;margin-bottom:24px;">Informasi kesehatan terbaru dan tips praktis untuk hidup sehat di FarmaHeal</p>
    <div class="article-grid">
        <a href="#" class="article-card">
            <div class="article-img-placeholder">🫀</div>
            <div class="article-body">
                <span class="article-tag">Jantung</span>
                <div class="article-title">10 Cara Menjaga Kesehatan Jantung di Usia Muda</div>
                <div class="article-date">10 Juni 2026</div>
            </div>
        </a>
        <a href="#" class="article-card">
            <div class="article-img-placeholder" style="background:linear-gradient(135deg,#f0fdf4,#d1fae5);">🌿</div>
            <div class="article-body">
                <span class="article-tag" style="background:#f0fdf4;color:#16a34a;">Herbal</span>
                <div class="article-title">Manfaat Jahe untuk Kesehatan Tubuh yang Perlu Anda Tahu</div>
                <div class="article-date">9 Juni 2026</div>
            </div>
        </a>
        <a href="#" class="article-card">
            <div class="article-img-placeholder" style="background:linear-gradient(135deg,#fffbeb,#fef3c7);">💉</div>
            <div class="article-body">
                <span class="article-tag" style="background:#fffbeb;color:#d97706;">Diabetes</span>
                <div class="article-title">Cara Efektif Mengontrol Gula Darah Setiap Hari</div>
                <div class="article-date">8 Juni 2026</div>
            </div>
        </a>
        <a href="#" class="article-card">
            <div class="article-img-placeholder" style="background:linear-gradient(135deg,#fdf4ff,#f3e8ff);">🧠</div>
            <div class="article-body">
                <span class="article-tag" style="background:#fdf4ff;color:#9333ea;">Mental Health</span>
                <div class="article-title">Tips Menjaga Kesehatan Mental di Tengah Kesibukan</div>
                <div class="article-date">7 Juni 2026</div>
            </div>
        </a>
    </div>
</div>

<!-- ===== COVERAGE SECTION ===== -->
<div class="section" style="padding-top:40px;">
    <div style="background:#005cb1;border-radius:20px;padding:48px;text-align:center;">
        <div style="font-size:13px;color:rgba(255,255,255,0.7);font-weight:600;letter-spacing:1px;text-transform:uppercase;margin-bottom:16px;">Jangkauan Nasional</div>
        <h2 style="font-size:28px;font-weight:800;color:#fff;margin-bottom:12px;line-height:1.3;">FarmaHeal telah menjangkau kebutuhan kesehatan pelanggan di <span style="color:#93c5fd;">480+ kota</span> di seluruh Indonesia.</h2>
        <p style="font-size:14px;color:rgba(255,255,255,0.75);margin-bottom:28px;">Ayo bergabung sebagai Mitra FarmaHeal sekarang!</p>
        <a href="#" style="background:#fff;color:#005cb1;font-size:14px;font-weight:700;padding:13px 28px;border-radius:10px;text-decoration:none;display:inline-block;transition:all 0.2s;box-shadow:0 4px 16px rgba(0,0,0,0.15);">Gabung Menjadi Mitra</a>
    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-top">
        <div>
            <div class="footer-logo">FarmaHeal</div>
            <div class="footer-desc">FarmaHeal adalah Penyelenggara Sistem Elektronik Farmasi yang tersertifikasi ISO 27001. Digitalisasi Layanan Kesehatan & Farmasi.</div>
            <div class="footer-social">
                <a href="#" class="social-btn">&#x1F4F7;</a>
                <a href="#" class="social-btn">&#x1F426;</a>
                <a href="#" class="social-btn">&#x1F4F1;</a>
                <a href="#" class="social-btn">&#x25B6;</a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Belanja</h4>
            <ul>
                <li><a href="{{ route('products.index') }}">Katalog Produk</a></li>
                <li><a href="#">Artikel Kesehatan</a></li>
                <li><a href="#">Kontak Customer Service</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Unduh GoApotik</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Perusahaan</h4>
            <ul>
                <li><a href="#">Tentang FarmaHeal</a></li>
                <li><a href="#">Kemitraan Korporasi</a></li>
                <li><a href="#">Karir</a></li>
                <li><a href="#">Blog</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Kontak</h4>
            <ul>
                <li><a href="#">Whatsapp: 08174979622</a></li>
                <li><a href="#">Hotline: 021-22213737</a></li>
                <li><a href="#">support@farmaheal.com</a></li>
                <li><a href="#" style="color:#888;font-size:12px;">Senin s/d Minggu: 08:00 - 21:00 WIB</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Langganan Buletin</h4>
            <div style="display:flex;margin-bottom:16px;">
                <input type="email" placeholder="Email Anda" style="flex:1;border:1.5px solid #e0e6ed;border-radius:8px 0 0 8px;padding:9px 12px;font-size:13px;font-family:'Inter',sans-serif;outline:none;">
                <button style="background:#005cb1;color:#fff;border:none;padding:9px 14px;border-radius:0 8px 8px 0;cursor:pointer;font-size:13px;font-weight:600;">OK</button>
            </div>
            <div style="display:flex;align-items:center;gap:6px;">
                <span class="iso-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="14" height="14"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    ISO 27001
                </span>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <div>
                <span>&copy; 2026 FarmaHeal Digital Pharmacy. All rights reserved.</span>
                &nbsp;&nbsp;
                <a href="#" style="color:#888;text-decoration:none;">Kebijakan Privasi</a>
                &nbsp;&middot;&nbsp;
                <a href="#" style="color:#888;text-decoration:none;">Syarat & Ketentuan</a>
            </div>
            <div class="footer-payment">
                <span style="font-size:11px;color:#aaa;margin-right:4px;">Metode Pembayaran:</span>
                <span class="payment-badge">VISA</span>
                <span class="payment-badge">Mastercard</span>
                <span class="payment-badge">GoPay</span>
                <span class="payment-badge">OVO</span>
                <span class="payment-badge">BCA</span>
                <span class="payment-badge">Transfer Bank</span>
            </div>
        </div>
    </div>
</footer>

<!-- ============================
     AI ASSISTANT CHAT WIDGET
     ============================ -->
<div id="ai-fab">
    <div id="ai-tooltip">Tanya AI tentang penyakit & obat</div>
    <button id="ai-fab-btn" onclick="toggleChat()">
        <span class="fab-pulse"></span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-7 12H7v-2h6v2zm3-4H7V8h9v2z"/>
        </svg>
    </button>
</div>

<div id="ai-chat-panel">
    <div class="chat-header">
        <div class="chat-header-avatar">🤖</div>
        <div class="chat-header-info">
            <h4>FarmaHeal AI Assistant</h4>
            <p>Online • Siap membantu</p>
        </div>
        <button class="chat-header-close" onclick="closeChat()">&#10005;</button>
    </div>

    <div class="chat-body" id="chat-messages">
        <div class="chat-msg bot">
            <div class="msg-avatar">🤖</div>
            <div class="msg-bubble">
                Halo! Saya Asisten AI FarmaHeal. Ceritakan gejala atau keluhan kesehatan Anda, dan saya akan membantu merekomendasikan obat yang sesuai.
                <br><br>
                Anda bisa bertanya seperti: <em>"kepala saya pusing dan demam"</em> atau <em>"obat untuk batuk berdahak"</em>.
            </div>
        </div>
    </div>

    <div class="quick-chips" id="quick-chips">
        <button class="quick-chip" onclick="sendQuick('Demam tinggi')">Demam</button>
        <button class="quick-chip" onclick="sendQuick('Batuk & pilek')">Batuk & Pilek</button>
        <button class="quick-chip" onclick="sendQuick('Sakit kepala')">Sakit Kepala</button>
        <button class="quick-chip" onclick="sendQuick('Diare & mual')">Diare</button>
        <button class="quick-chip" onclick="sendQuick('Sakit maag')">Maag</button>
        <button class="quick-chip" onclick="sendQuick('Vitamin daya tahan tubuh')">Vitamin</button>
    </div>

    <div class="chat-footer">
        <input type="text" id="chat-input" placeholder="Ketik gejala atau pertanyaan Anda..." />
        <button id="chat-send" onclick="sendMessage()">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
            </svg>
        </button>
    </div>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // ---- SWIPER INIT ----
    new Swiper('.swiper-hero', {
        loop: true,
        autoplay: { delay: 5000, disableOnInteraction: false },
        pagination: { el: '.swiper-pagination', clickable: true },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
    });

    // ---- AI CHAT LOGIC ----
    let chatOpen = false;
    const panel = document.getElementById('ai-chat-panel');
    const messages = document.getElementById('chat-messages');
    const input = document.getElementById('chat-input');
    const tooltip = document.getElementById('ai-tooltip');

    // Hide tooltip after 4 seconds
    setTimeout(() => { tooltip.style.display = 'none'; }, 4000);

    function openChat() {
        chatOpen = true;
        panel.classList.add('open');
        tooltip.style.display = 'none';
        setTimeout(() => input.focus(), 300);
    }
    function closeChat() {
        chatOpen = false;
        panel.classList.remove('open');
    }
    function toggleChat() {
        chatOpen ? closeChat() : openChat();
    }

    function sendQuick(text) {
        input.value = text;
        sendMessage();
    }

    function sendMessage() {
        const text = input.value.trim();
        if (!text) return;
        input.value = '';

        // Hide quick chips after first message
        document.getElementById('quick-chips').style.display = 'none';

        appendMsg('user', text);
        showTyping();

        fetch('{{ route("health-assistant.consult") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ symptom: text })
        })
        .then(r => r.json())
        .then(data => {
            removeTyping();
            handleResponse(data, text);
        })
        .catch(() => {
            removeTyping();
            appendMsg('bot', 'Maaf, terjadi gangguan. Silakan coba lagi dalam beberapa saat.');
        });
    }

    function handleResponse(data, symptom) {
        const rec = data.recommendations || {};
        const products = data.products || [];

        let reply = '';
        if (rec.advice) {
            reply = rec.advice;
        } else {
            reply = `Berdasarkan keluhan "${symptom}", berikut saran kesehatan yang bisa saya berikan.`;
        }

        appendMsg('bot', reply);

        if (rec.warning) {
            appendMsg('bot', '⚠️ ' + rec.warning);
        }

        if (products.length > 0) {
            const prodDiv = document.createElement('div');
            prodDiv.className = 'chat-msg bot';
            prodDiv.innerHTML = '<div class="msg-avatar">🤖</div><div></div>';

            const bubble = document.createElement('div');
            bubble.style.cssText = 'max-width:82%';
            bubble.innerHTML = '<div style="font-size:13px;font-weight:700;margin-bottom:8px;color:#005cb1;">Rekomendasi Obat:</div>';

            products.slice(0, 3).forEach(p => {
                const chip = document.createElement('a');
                chip.href = '/produk/' + p.slug;
                chip.className = 'product-chip';
                chip.innerHTML = `
                    <span class="product-chip-icon">💊</span>
                    <div>
                        <div class="product-chip-name">${p.name}</div>
                        <div class="product-chip-price">Rp${Number(p.price).toLocaleString('id-ID')}</div>
                    </div>
                `;
                bubble.appendChild(chip);
            });

            prodDiv.children[1].replaceWith(bubble);
            prodDiv.insertBefore(document.createElement('div'), prodDiv.children[1]);
            const av = document.createElement('div');
            av.className = 'msg-avatar';
            av.textContent = '🤖';

            const wrapper = document.createElement('div');
            wrapper.className = 'chat-msg bot';
            wrapper.style.cssText = 'animation: msgIn 0.3s ease';
            wrapper.appendChild(av);
            wrapper.appendChild(bubble);
            messages.appendChild(wrapper);
        } else {
            appendMsg('bot', 'Coba cari produk di katalog kami atau konsultasi lebih lanjut di halaman Asisten Kesehatan.');
        }

        // Follow-up prompt
        setTimeout(() => {
            appendMsg('bot', 'Ada keluhan lain yang ingin Anda tanyakan?');
        }, 800);

        messages.scrollTop = messages.scrollHeight;
    }

    function appendMsg(role, text) {
        const div = document.createElement('div');
        div.className = `chat-msg ${role}`;
        div.style.animation = 'msgIn 0.3s ease';

        const av = document.createElement('div');
        av.className = 'msg-avatar';
        av.textContent = role === 'bot' ? '🤖' : 'Sy';

        const bub = document.createElement('div');
        bub.className = 'msg-bubble';
        bub.textContent = text;

        div.appendChild(av);
        div.appendChild(bub);
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function showTyping() {
        const div = document.createElement('div');
        div.className = 'chat-msg bot';
        div.id = 'typing-indicator';
        const av = document.createElement('div');
        av.className = 'msg-avatar';
        av.textContent = '🤖';
        const typing = document.createElement('div');
        typing.className = 'chat-typing';
        typing.innerHTML = '<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>';
        div.appendChild(av);
        div.appendChild(typing);
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function removeTyping() {
        const el = document.getElementById('typing-indicator');
        if (el) el.remove();
    }

    // Enter to send
    input.addEventListener('keypress', e => {
        if (e.key === 'Enter') sendMessage();
    });
</script>
</body>
</html>
