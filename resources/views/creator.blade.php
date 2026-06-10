<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kreator - FarmaHeal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f7f8fa; color: #1a1a2e; margin: 0; overflow-x: hidden; }
        
        /* Topbar & Nav (Simplified for Creator Page) */
        .topbar { background: #005cb1; color: #fff; font-size: 12px; padding: 6px 0; }
        .main-nav { background: #fff; border-bottom: 1px solid #e8ecf0; position: sticky; top: 0; z-index: 1000; width: 100%; }
        .nav-inner { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; align-items: center; height: 70px; gap: 20px; }
        .logo { display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0; }
        .logo-badge { background: #005cb1; color: #fff; font-size: 13px; font-weight: 800; padding: 6px 12px; border-radius: 8px; }
        .logo-text { font-size: 18px; font-weight: 800; color: #005cb1; letter-spacing: -0.5px; }
        
        /* Creator Section */
        .creator-wrap { max-width: 800px; margin: 60px auto; padding: 0 20px; }
        .creator-card { 
            background: #fff; 
            border-radius: 24px; 
            overflow: hidden; 
            box-shadow: 0 12px 32px rgba(0,0,0,0.05); 
            border: 1.5px solid #eef0f3;
            display: flex;
            flex-direction: column;
        }
        .creator-header {
            background: linear-gradient(135deg, #005cb1, #0090ff);
            height: 160px;
            position: relative;
        }
        .creator-body {
            padding: 0 40px 40px;
            text-align: center;
            position: relative;
        }
        .creator-photo-wrap {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 6px solid #fff;
            background: #eef0f3;
            margin: -90px auto 20px;
            position: relative;
            z-index: 2;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }
        .creator-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform-origin: center 20%;
            transform: scale(2.5);
        }
        
        .creator-name { font-size: 28px; font-weight: 800; color: #1a1a2e; margin-bottom: 8px; }
        .creator-role { font-size: 14px; font-weight: 600; color: #005cb1; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 24px; }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            text-align: left;
            background: #f8fafc;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }
        .info-item { display: flex; flex-direction: column; gap: 4px; }
        .info-label { font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-val { font-size: 15px; font-weight: 700; color: #0f172a; }

        .about-text {
            margin-top: 32px;
            font-size: 15px;
            line-height: 1.7;
            color: #475569;
            text-align: left;
        }

        @media (max-width: 600px) {
            .info-grid { grid-template-columns: 1fr; }
            .creator-body { padding: 0 20px 30px; }
        }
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
            <div style="margin-left:auto;">
                <a href="/" style="font-size:14px;font-weight:600;color:#005cb1;text-decoration:none;">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="creator-wrap">
        <div class="creator-card">
            <div class="creator-header"></div>
            <div class="creator-body">
                <!-- Foto Kreator -->
                <div class="creator-photo-wrap">
                    <img src="/images/creator.jpg" alt="Achmad Fathin Rafiansyah" class="creator-photo" onerror="this.src='https://ui-avatars.com/api/?name=Achmad+Fathin+Rafiansyah&size=200&background=005cb1&color=fff'">
                </div>
                
                <div class="creator-name">Achmad Fathin Rafiansyah</div>
                <div class="creator-role">Web Developer & Creator of FarmaHeal</div>
                
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">NIM</span>
                        <span class="info-val">2403421036</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Pendidikan</span>
                        <span class="info-val">D4 Broadband Multimedia</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Institusi</span>
                        <span class="info-val">Politeknik Negeri Jakarta</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Project</span>
                        <span class="info-val">FarmaHeal (Pharmacy Web App)</span>
                    </div>
                </div>

                <div class="about-text">
                    <p>FarmaHeal adalah proyek aplikasi web apotek modern yang dikembangkan dengan fokus pada antarmuka pengguna (UI) yang <em>clean</em> dan elegan, terinspirasi dari standar industri seperti GoApotik. Proyek ini dilengkapi dengan fitur integrasi Asisten AI untuk memberikan rekomendasi obat secara instan, sistem manajemen katalog produk, serta keranjang belanja interaktif.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer style="background:#fff;border-top:1px solid #eef0f3;padding:24px 20px;text-align:center;">
        <p style="font-size:12px;color:#aaa;">&copy; 2026 FarmaHeal Digital Pharmacy by Achmad Fathin Rafiansyah.</p>
    </footer>

</body>
</html>
