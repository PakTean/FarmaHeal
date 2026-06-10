<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if(isset($category)) {{ $category->name }} @elseif(isset($query)) Hasil: "{{ $query }}" @else Katalog Produk @endif
        - FarmaHeal
    </title>
    <meta name="description" content="Temukan ribuan produk kesehatan, obat, vitamin, dan suplemen di FarmaHeal.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f7f8fa; color: #1a1a2e; margin: 0; overflow-x: hidden; }

        /* ---- TOPBAR ---- */
        .topbar { background: #005cb1; color: #fff; font-size: 12px; padding: 6px 0; }
        .topbar a { color: #fff; text-decoration: none; opacity: 0.85; }
        .topbar a:hover { opacity: 1; }

        /* ---- NAV ---- */
        .main-nav {
            background: #fff;
            border-bottom: 1px solid #e8ecf0;
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            width: 100%;
        }
        .nav-inner {
            width: 100%; max-width: 1200px; margin: 0 auto;
            padding: 0 20px; display: flex;
            align-items: center; height: 70px; gap: 20px;
        }
        .logo { display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0; }
        .logo-badge { background: #005cb1; color: #fff; font-size: 13px; font-weight: 800; padding: 6px 12px; border-radius: 8px; }
        .logo-text { font-size: 18px; font-weight: 800; color: #005cb1; letter-spacing: -0.5px; }

        .search-bar {
            flex: 1; max-width: 560px;
            display: flex; align-items: center;
            background: #f0f4f8; border-radius: 10px;
            border: 1.5px solid transparent; transition: border-color 0.2s; overflow: hidden;
        }
        .search-bar:focus-within { border-color: #005cb1; background: #fff; }
        .search-bar input {
            flex: 1; border: none; background: transparent;
            padding: 10px 14px; font-size: 14px;
            font-family: 'Inter', sans-serif; outline: none; color: #333;
        }
        .search-bar button {
            background: #005cb1; border: none;
            padding: 10px 18px; color: #fff;
            cursor: pointer; font-size: 15px; height: 100%; transition: background 0.2s;
        }
        .search-bar button:hover { background: #004d99; }

        .nav-actions { display: flex; align-items: center; gap: 14px; margin-left: auto; }
        .nav-btn { display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; padding: 8px 18px; border-radius: 8px; text-decoration: none; transition: all 0.2s; cursor: pointer; border: none; }
        .nav-btn-filled { background: #005cb1; color: #fff; }
        .nav-btn-filled:hover { background: #004d99; }
        .nav-btn-outline { color: #005cb1; border: 1.5px solid #005cb1; background: transparent; }
        .nav-btn-outline:hover { background: #005cb1; color: #fff; }

        /* Sub Nav */
        .sub-nav { background: #fff; border-bottom: 1px solid #eef0f3; overflow-x: auto; width: 100%; }
        .sub-nav::-webkit-scrollbar { height: 0; }
        .sub-nav-inner {
            width: 100%; max-width: 1200px; margin: 0 auto;
            padding: 0 20px; display: flex;
            gap: 0; height: 44px; align-items: center;
            white-space: nowrap;
        }
        .sub-nav a {
            font-size: 13px; font-weight: 500; color: #555;
            text-decoration: none; padding: 0 14px; height: 44px;
            display: flex; align-items: center;
            border-bottom: 2px solid transparent;
            transition: all 0.2s; white-space: nowrap;
        }
        .sub-nav a:hover { color: #005cb1; }
        .sub-nav a.active { color: #005cb1; font-weight: 700; border-bottom-color: #005cb1; }

        /* ---- PAGE LAYOUT ---- */
        .page-wrap { width: 100%; max-width: 1200px; margin: 28px auto; padding: 0 20px 48px; display: flex; gap: 24px; }

        /* ---- SIDEBAR ---- */
        .sidebar { width: 240px; flex-shrink: 0; }
        .sidebar-card { background: #fff; border-radius: 16px; border: 1.5px solid #eef0f3; overflow: hidden; margin-bottom: 20px; }
        .sidebar-header { padding: 16px 20px; font-size: 13px; font-weight: 800; color: #1a1a2e; border-bottom: 1px solid #f0f2f5; background: #fafbfc; }
        .sidebar-list { padding: 10px 0; }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 20px;
            font-size: 13px; font-weight: 500;
            color: #555; text-decoration: none;
            transition: all 0.15s;
            border-left: 3px solid transparent;
        }
        .sidebar-link:hover { background: #f0f7ff; color: #005cb1; border-left-color: #005cb1; }
        .sidebar-link.active { background: #f0f7ff; color: #005cb1; font-weight: 700; border-left-color: #005cb1; }
        .sidebar-link-icon { font-size: 16px; width: 22px; text-align: center; }
        .sidebar-count { margin-left: auto; font-size: 11px; background: #e8f2ff; color: #005cb1; padding: 2px 7px; border-radius: 10px; font-weight: 700; }

        /* Price Filter */
        .price-filter { padding: 16px 20px; }
        .filter-label { font-size: 12px; font-weight: 700; color: #888; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        .price-options { display: flex; flex-direction: column; gap: 8px; }
        .price-option { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .price-option input { accent-color: #005cb1; }
        .price-option span { font-size: 13px; color: #555; }

        /* ---- MAIN CONTENT ---- */
        .main-content { flex: 1; min-width: 0; }

        /* Breadcrumb */
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #888; margin-bottom: 20px; }
        .breadcrumb a { color: #888; text-decoration: none; }
        .breadcrumb a:hover { color: #005cb1; }
        .breadcrumb span { color: #005cb1; font-weight: 600; }

        /* Sort Bar */
        .sort-bar {
            background: #fff; border-radius: 12px; border: 1.5px solid #eef0f3;
            padding: 14px 20px; display: flex; align-items: center;
            justify-content: space-between; margin-bottom: 20px;
            flex-wrap: wrap; gap: 12px;
        }
        .sort-bar-left { display: flex; align-items: center; gap: 6px; }
        .sort-label { font-size: 13px; color: #888; }
        .product-count { font-size: 14px; font-weight: 700; color: #1a1a2e; }
        .product-count span { color: #005cb1; }
        .sort-bar-right { display: flex; align-items: center; gap: 10px; }
        .sort-select {
            font-size: 13px; font-family: 'Inter', sans-serif;
            border: 1.5px solid #e0e6ed; border-radius: 8px;
            padding: 6px 10px; outline: none; color: #444; cursor: pointer;
            transition: border-color 0.2s;
        }
        .sort-select:focus { border-color: #005cb1; }

        /* ---- CATEGORY HEADER BANNER ---- */
        .cat-banner {
            background: linear-gradient(135deg, #005cb1, #0090ff);
            border-radius: 16px; padding: 28px 32px; margin-bottom: 20px;
            display: flex; align-items: center; justify-content: space-between;
            overflow: hidden; position: relative;
        }
        .cat-banner::before {
            content: ''; position: absolute;
            right: -40px; top: -40px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.07); border-radius: 50%;
        }
        .cat-banner-icon { font-size: 56px; position: relative; z-index: 2; }
        .cat-banner-text { position: relative; z-index: 2; }
        .cat-banner-title { font-size: 22px; font-weight: 800; color: #fff; margin-bottom: 4px; }
        .cat-banner-sub { font-size: 13px; color: rgba(255,255,255,0.8); }

        /* ---- PRODUCT GRID ---- */
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }

        .product-card {
            background: #fff; border-radius: 14px;
            border: 1.5px solid #eef0f3; overflow: hidden;
            text-decoration: none; color: inherit;
            transition: all 0.25s; display: flex; flex-direction: column;
        }
        .product-card:hover { border-color: #005cb1; transform: translateY(-3px); box-shadow: 0 8px 28px rgba(0,92,177,0.12); }

        .product-img {
            height: 140px;
            display: flex; align-items: center; justify-content: center;
            font-size: 48px;
            position: relative;
            background: linear-gradient(135deg, #f0f7ff, #e8f2ff);
        }
        .product-img.cat-1 { background: linear-gradient(135deg, #fff0f0, #ffe4e4); }
        .product-img.cat-2 { background: linear-gradient(135deg, #f0fff4, #dcfce7); }
        .product-img.cat-3 { background: linear-gradient(135deg, #fffbeb, #fef3c7); }
        .product-img.cat-4 { background: linear-gradient(135deg, #fdf4ff, #f3e8ff); }
        .product-img.cat-5 { background: linear-gradient(135deg, #f0f7ff, #dbeafe); }
        .product-img.cat-6 { background: linear-gradient(135deg, #ecfdf5, #d1fae5); }

        .prescription-badge {
            position: absolute; top: 10px; left: 10px;
            background: #ef4444; color: #fff;
            font-size: 9px; font-weight: 800;
            padding: 3px 7px; border-radius: 4px;
            letter-spacing: 0.5px; text-transform: uppercase;
        }
        .bpom-badge {
            position: absolute; top: 10px; right: 10px;
            background: #22c55e; color: #fff;
            font-size: 9px; font-weight: 800;
            padding: 3px 7px; border-radius: 4px;
        }

        .product-body { padding: 14px; flex: 1; display: flex; flex-direction: column; }
        .product-cat-tag {
            font-size: 10px; font-weight: 700; color: #005cb1;
            background: #f0f7ff; padding: 3px 8px; border-radius: 4px;
            display: inline-block; margin-bottom: 7px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .product-name { font-size: 14px; font-weight: 700; line-height: 1.35; margin-bottom: 5px; }
        .product-desc { font-size: 12px; color: #888; line-height: 1.5; margin-bottom: 10px; flex: 1;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .product-footer { display: flex; align-items: center; justify-content: space-between; margin-top: auto; }
        .product-price { font-size: 16px; font-weight: 800; color: #005cb1; }
        .product-stock { font-size: 11px; font-weight: 600; }
        .stock-in { color: #16a34a; background: #f0fdf4; padding: 3px 8px; border-radius: 4px; }
        .stock-out { color: #dc2626; background: #fef2f2; padding: 3px 8px; border-radius: 4px; }
        .product-btn {
            display: flex; align-items: center; gap: 5px;
            background: #005cb1; color: #fff;
            font-size: 11px; font-weight: 700;
            padding: 6px 12px; border-radius: 7px;
            border: none; cursor: pointer;
            transition: all 0.2s; text-decoration: none;
            margin-top: 10px;
        }
        .product-btn:hover { background: #004d99; }

        /* ---- EMPTY STATE ---- */
        .empty-state { text-align: center; padding: 64px 20px; }
        .empty-icon { font-size: 72px; margin-bottom: 20px; }
        .empty-title { font-size: 20px; font-weight: 700; margin-bottom: 8px; }
        .empty-desc { font-size: 14px; color: #888; margin-bottom: 24px; }

        /* ---- PAGINATION ---- */
        .pagination-wrap { margin-top: 28px; }

        /* ---- AI FAB ---- */
        #ai-fab {
            position: fixed; bottom: 28px; right: 28px; z-index: 9999;
            display: flex; flex-direction: column; align-items: flex-end; gap: 10px;
        }
        #ai-fab-btn {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #005cb1, #0090ff);
            border-radius: 50%; border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 28px rgba(0,92,177,0.38);
            transition: all 0.25s; position: relative;
            text-decoration: none;
        }
        #ai-fab-btn:hover { transform: scale(1.08); }
        #ai-fab-btn svg { width: 24px; height: 24px; fill: #fff; }
        .fab-pulse {
            position: absolute; top: -2px; right: -2px;
            width: 12px; height: 12px; background: #22c55e;
            border-radius: 50%; border: 2px solid #fff;
            animation: pulseDot 2s infinite;
        }
        @keyframes pulseDot { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.3); } }

        /* FOOTER */
        .footer { background: #fff; border-top: 1px solid #eef0f3; margin-top: 0; }
        .footer-bottom { max-width: 1200px; margin: 0 auto; padding: 20px; text-align: center; font-size: 12px; color: #aaa; }

        @media (max-width: 900px) {
            .sidebar { display: none; }
            .product-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .product-grid { grid-template-columns: 1fr; }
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
            <a href="#">FAQ</a>
        </div>
        <div style="display:flex;gap:16px;">
            <a href="/">Beranda</a>
            <a href="{{ route('health-assistant.index') }}">Asisten AI</a>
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
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama obat, keluhan, atau brand...">
                <button type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                </button>
            </form>
        </div>

        <div class="nav-actions">
            <a href="{{ route('health-assistant.index') }}" class="nav-btn nav-btn-outline">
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

<!-- Sub Nav with real categories -->
<div class="sub-nav">
    <div class="sub-nav-inner">
        <a href="{{ route('products.index') }}" class="{{ !isset($category) && !isset($query) ? 'active' : '' }}">
            Semua Produk
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('products.byCategory', $cat->slug) }}"
               class="{{ isset($category) && $category->id === $cat->id ? 'active' : '' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

<!-- ===== PAGE BODY ===== -->
<div class="page-wrap">

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <!-- Category Filter -->
        <div class="sidebar-card">
            <div class="sidebar-header">Kategori Produk</div>
            <div class="sidebar-list">
                <a href="{{ route('products.index') }}"
                   class="sidebar-link {{ !isset($category) && !isset($query) ? 'active' : '' }}">
                    <span class="sidebar-link-icon">🏪</span>
                    Semua Produk
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('products.byCategory', $cat->slug) }}"
                       class="sidebar-link {{ isset($category) && $category->id === $cat->id ? 'active' : '' }}">
                        <span class="sidebar-link-icon">{{ $cat->icon }}</span>
                        {{ $cat->name }}
                        <span class="sidebar-count">{{ $cat->products->count() }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Price Filter -->
        <div class="sidebar-card">
            <div class="sidebar-header">Filter Harga</div>
            <div class="price-filter">
                <div class="price-options">
                    <label class="price-option">
                        <input type="radio" name="price" value="all" checked>
                        <span>Semua Harga</span>
                    </label>
                    <label class="price-option">
                        <input type="radio" name="price" value="0-10000">
                        <span>Di bawah Rp10.000</span>
                    </label>
                    <label class="price-option">
                        <input type="radio" name="price" value="10000-50000">
                        <span>Rp10.000 – Rp50.000</span>
                    </label>
                    <label class="price-option">
                        <input type="radio" name="price" value="50000-200000">
                        <span>Rp50.000 – Rp200.000</span>
                    </label>
                    <label class="price-option">
                        <input type="radio" name="price" value="200000+">
                        <span>Di atas Rp200.000</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Prescription Filter -->
        <div class="sidebar-card">
            <div class="sidebar-header">Jenis Obat</div>
            <div class="price-filter">
                <div class="price-options">
                    <label class="price-option">
                        <input type="radio" name="rx" value="all" checked>
                        <span>Semua</span>
                    </label>
                    <label class="price-option">
                        <input type="radio" name="rx" value="otc">
                        <span>Bebas (OTC)</span>
                    </label>
                    <label class="price-option">
                        <input type="radio" name="rx" value="rx">
                        <span>Butuh Resep Dokter</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- AI Promo Card -->
        <div style="background:linear-gradient(135deg,#005cb1,#0090ff);border-radius:14px;padding:20px;text-align:center;">
            <div style="font-size:36px;margin-bottom:10px;">🤖</div>
            <div style="font-size:13px;font-weight:700;color:#fff;margin-bottom:6px;">Tidak tahu obat apa?</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.8);margin-bottom:14px;line-height:1.5;">Tanya AI Assistant kami untuk rekomendasi obat berdasarkan gejala.</div>
            <a href="{{ route('health-assistant.index') }}" style="background:#fff;color:#005cb1;font-size:12px;font-weight:700;padding:8px 16px;border-radius:8px;text-decoration:none;display:inline-block;transition:all 0.2s;">Tanya AI Sekarang</a>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="/">Beranda</a>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="m9 18 6-6-6-6"/></svg>
            <a href="{{ route('products.index') }}">Katalog Produk</a>
            @if(isset($category))
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="m9 18 6-6-6-6"/></svg>
                <span>{{ $category->name }}</span>
            @elseif(isset($query))
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="m9 18 6-6-6-6"/></svg>
                <span>Hasil: "{{ $query }}"</span>
            @endif
        </div>

        <!-- Category Banner -->
        @if(isset($category))
            @php
                $catColors = ['1'=>'cat-1','2'=>'cat-2','3'=>'cat-3','4'=>'cat-4','5'=>'cat-5','6'=>'cat-6'];
                $catEmojis = [
                    'analgesik-antipiretik' => '💊',
                    'obat-batuk-pilek' => '🤧',
                    'obat-pencernaan' => '🫃',
                    'obat-alergi' => '🚫',
                    'antihistamin' => '🛡️',
                    'vitamin-mineral' => '✨',
                    'suplemen-daya-tahan' => '💪',
                    'obat-luar' => '🩹',
                    'oralit-elektrolit' => '💧',
                    'suplemen-lambung' => '🫙',
                    'obat-kulit' => '🧴',
                    'obat-mata-telinga' => '👁️',
                ];
                $catIcon = $catEmojis[$category->slug] ?? $category->icon ?? '💊';
            @endphp
            <div class="cat-banner">
                <div class="cat-banner-text">
                    <div style="font-size:11px;color:rgba(255,255,255,0.7);font-weight:700;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:8px;">Kategori</div>
                    <div class="cat-banner-title">{{ $category->name }}</div>
                    <div class="cat-banner-sub">{{ $products->total() }} produk tersedia</div>
                </div>
                <div class="cat-banner-icon">{{ $catIcon }}</div>
            </div>
        @endif

        <!-- Sort Bar -->
        <div class="sort-bar">
            <div class="sort-bar-left">
                <div class="product-count">
                    Menampilkan <span>{{ $products->count() }}</span> dari
                    <span>{{ $products->total() }}</span> produk
                    @if(isset($category)) di <span>{{ $category->name }}</span>@endif
                    @if(isset($query)) untuk <span>"{{ $query }}"</span>@endif
                </div>
            </div>
            <div class="sort-bar-right">
                <select class="sort-select" onchange="window.location=this.value">
                    <option value="">Urutkan: Relevan</option>
                    <option value="?sort=price_asc">Harga Terendah</option>
                    <option value="?sort=price_desc">Harga Tertinggi</option>
                    <option value="?sort=name_asc">Nama A–Z</option>
                </select>
            </div>
        </div>

        @if($products->isEmpty())
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <div class="empty-title">Produk tidak ditemukan</div>
                <div class="empty-desc">
                    @if(isset($query))
                        Tidak ada produk yang cocok dengan kata kunci "<strong>{{ $query }}</strong>".
                    @else
                        Belum ada produk di kategori ini.
                    @endif
                </div>
                <a href="{{ route('products.index') }}"
                   style="background:#005cb1;color:#fff;font-size:14px;font-weight:700;padding:12px 28px;border-radius:10px;text-decoration:none;display:inline-block;">
                    Lihat Semua Produk
                </a>
            </div>
        @else
            <!-- Product Grid -->
            <div class="product-grid">
                @foreach($products as $product)
                    @php
                        $catClass = 'cat-' . (($product->category_id % 6) + 1);
                        $catEmojis2 = [
                            1 => '💊', 2 => '🤧', 3 => '🫃', 4 => '🚫',
                            5 => '🛡️', 6 => '✨', 7 => '💪', 8 => '🩹',
                            9 => '💧', 10 => '🫙', 11 => '🧴', 12 => '👁️',
                        ];
                        $prodIcon = $catEmojis2[$product->category_id] ?? '💊';
                    @endphp
                    <a href="{{ route('products.show', $product->slug) }}" class="product-card">
                        <div class="product-img {{ $catClass }}">
                            @if($product->needs_prescription)
                                <span class="prescription-badge">Resep</span>
                            @endif
                            <span class="bpom-badge">BPOM</span>
                            <span style="font-size:52px;">{{ $prodIcon }}</span>
                        </div>
                        <div class="product-body">
                            <span class="product-cat-tag">{{ $product->category->name }}</span>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-desc">{{ $product->description }}</div>
                            <div class="product-footer">
                                <div class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                                @if($product->stock > 0)
                                    <span class="product-stock stock-in">Tersedia</span>
                                @else
                                    <span class="product-stock stock-out">Habis</span>
                                @endif
                            </div>
                            <span class="product-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="13" height="13">
                                    <path d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                                Lihat Detail
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrap">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-bottom">
        <p>&copy; 2026 FarmaHeal Digital Pharmacy. All rights reserved.</p>
    </div>
</footer>

<!-- AI FAB -->
<div id="ai-fab">
    <a href="{{ route('health-assistant.index') }}" id="ai-fab-btn" title="Tanya AI Asisten">
        <span class="fab-pulse"></span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-7 12H7v-2h6v2zm3-4H7V8h9v2z"/>
        </svg>
    </a>
</div>

</body>
</html>
