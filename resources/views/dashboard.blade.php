<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - FarmaHeal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f7f8fa; color: #1a1a2e; margin: 0; overflow-x: hidden; }

        /* ---- NAV ---- */
        .main-nav { background: #fff; border-bottom: 1px solid #e8ecf0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 8px rgba(0,0,0,0.06); width: 100%; }
        .nav-inner { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; align-items: center; height: 70px; gap: 20px; justify-content: space-between; }
        .logo { display: flex; align-items: center; gap: 8px; text-decoration: none; }
        .logo-badge { background: #005cb1; color: #fff; font-size: 13px; font-weight: 800; padding: 6px 12px; border-radius: 8px; }
        .logo-text { font-size: 18px; font-weight: 800; color: #005cb1; letter-spacing: -0.5px; }

        /* ---- CONTAINER ---- */
        .container { width: 100%; max-width: 1200px; margin: 40px auto; padding: 0 20px; }

        /* ---- HERO BANNER ---- */
        .dash-hero {
            background: linear-gradient(135deg, #005cb1, #0090ff);
            border-radius: 20px;
            padding: 40px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(0, 92, 177, 0.2);
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }
        .dash-hero::before {
            content: "";
            position: absolute;
            right: -50px;
            top: -50px;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .dash-hero-text h1 { font-size: 32px; font-weight: 800; margin: 0 0 10px 0; }
        .dash-hero-text p { font-size: 16px; opacity: 0.9; margin: 0; }

        /* ---- QUICK ACTIONS ---- */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 50px;
        }
        .action-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            text-decoration: none;
            color: #1a1a2e;
            border: 1px solid #eef0f3;
            transition: all 0.3s ease;
        }
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.06);
            border-color: #005cb1;
        }
        .action-icon {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
        }
        .action-card:nth-child(1) .action-icon { background: #e0f2fe; color: #0284c7; }
        .action-card:nth-child(2) .action-icon { background: #dcfce7; color: #16a34a; }
        .action-card:nth-child(3) .action-icon { background: #f3e8ff; color: #9333ea; }
        .action-title { font-weight: 700; font-size: 16px; margin-bottom: 4px; }
        .action-desc { font-size: 13px; color: #64748b; }

        /* ---- PRODUCT GRID ---- */
        .section-title { font-size: 20px; font-weight: 800; margin-bottom: 20px; color: #1a1a2e; }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }
        .product-card {
            background: #fff; border: 1px solid #eef0f3; border-radius: 16px; padding: 16px;
            text-decoration: none; transition: transform 0.2s, box-shadow 0.2s;
            display: flex; flex-direction: column; height: 100%;
        }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.06); }
        .product-img { width: 100%; height: 160px; object-fit: contain; margin-bottom: 16px; background: #fff; border-radius: 12px; }
        .product-category { font-size: 11px; font-weight: 700; color: #005cb1; text-transform: uppercase; margin-bottom: 6px; }
        .product-name { font-size: 14px; font-weight: 700; color: #1a1a2e; margin-bottom: 12px; line-height: 1.4; flex-grow: 1; }
        .product-price { font-size: 16px; font-weight: 800; color: #f97316; margin-bottom: 12px; }
        .btn-beli {
            display: block; width: 100%; text-align: center; padding: 10px; border-radius: 8px;
            font-size: 13px; font-weight: 700; background: #fff; border: 1.5px solid #005cb1; color: #005cb1;
            transition: all 0.2s;
        }
        .product-card:hover .btn-beli { background: #005cb1; color: #fff; }
        
        .footer { background: #fff; border-top: 1px solid #eef0f3; padding: 24px; text-align: center; margin-top: 60px; color: #94a3b8; font-size: 13px; }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav class="main-nav">
        <div class="nav-inner">
            <a href="/" class="logo">
                <span class="logo-badge">FH</span>
                <span class="logo-text">FarmaHeal</span>
            </a>
            <div style="display:flex; align-items:center; gap:20px;">
                <a href="{{ route('products.index') }}" style="color:#64748b; text-decoration:none; font-size:14px; font-weight:600;">Belanja Obat</a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:#ef4444; font-size:14px; font-weight:600; cursor:pointer;">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- HERO -->
        <div class="dash-hero">
            <div class="dash-hero-text">
                <h1>Halo, {{ auth()->user()->name }}! 👋</h1>
                <p>Selamat datang di dashboard Anda. Mulai cari obat atau konsultasikan keluhan Anda hari ini.</p>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="actions-grid">
            <a href="{{ route('products.index') }}" class="action-card">
                <div class="action-icon">💊</div>
                <div>
                    <div class="action-title">Katalog Produk</div>
                    <div class="action-desc">Cari obat & vitamin terlengkap</div>
                </div>
            </a>
            <a href="{{ route('health-assistant.index') }}" class="action-card">
                <div class="action-icon">🤖</div>
                <div>
                    <div class="action-title">Konsultasi AI</div>
                    <div class="action-desc">Tanya keluhan dan resep dokter</div>
                </div>
            </a>
            <a href="{{ route('profile.edit') }}" class="action-card">
                <div class="action-icon">👤</div>
                <div>
                    <div class="action-title">Pengaturan Profil</div>
                    <div class="action-desc">Ubah data diri dan kata sandi</div>
                </div>
            </a>
        </div>

        <!-- RECOMMENDED PRODUCTS -->
        @if($recommendedProducts && $recommendedProducts->count() > 0)
        <div class="section-title">✨ Rekomendasi Untuk Anda</div>
        <div class="product-grid">
            @foreach($recommendedProducts as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="product-card">
                    <img src="{{ $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image)) : '/images/medicine-placeholder.svg' }}" alt="{{ $product->name }}" class="product-img">
                    <div class="product-category">{{ $product->category->name }}</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="btn-beli">Beli Sekarang</div>
                </a>
            @endforeach
        </div>
        @endif
    </div>

    <div class="footer">
        &copy; 2026 FarmaHeal. All rights reserved.
    </div>

</body>
</html>
