<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asisten Kesehatan AI - FarmaHeal</title>
    <meta name="description" content="Konsultasikan keluhan kesehatan Anda dan dapatkan rekomendasi obat yang tepat dari AI Assistant FarmaHeal.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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

        .nav-actions { display: flex; align-items: center; gap: 16px; margin-left: auto; }
        .nav-links { display: flex; gap: 24px; }
        .nav-links a {
            font-size: 14px;
            font-weight: 500;
            color: #555;
            text-decoration: none;
            transition: color 0.2s;
            padding-bottom: 2px;
        }
        .nav-links a:hover, .nav-links a.active { color: #005cb1; font-weight: 600; border-bottom: 2px solid #005cb1; }
        .nav-btn {
            font-size: 13px; font-weight: 700;
            padding: 8px 18px; border-radius: 8px;
            text-decoration: none; transition: all 0.2s;
            cursor: pointer; border: none;
        }
        .nav-btn-filled { background: #005cb1; color: #fff; }
        .nav-btn-filled:hover { background: #004d99; }

        /* ---- PAGE ---- */
        .page-wrap {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px 60px;
        }

        /* ---- HEADER CARD ---- */
        .page-header {
            background: linear-gradient(135deg, #005cb1 0%, #0090ff 100%);
            border-radius: 20px;
            padding: 40px 48px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 32px;
        }
        .page-header::before {
            content: '';
            position: absolute;
            right: -40px; top: -40px;
            width: 220px; height: 220px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }
        .page-header::after {
            content: '';
            position: absolute;
            right: 80px; bottom: -60px;
            width: 160px; height: 160px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .page-header-icon {
            font-size: 72px;
            position: relative;
            z-index: 2;
            animation: float 3s ease-in-out infinite;
            flex-shrink: 0;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .page-header-text { position: relative; z-index: 2; }
        .page-header-eyebrow {
            font-size: 11px; font-weight: 700;
            color: rgba(255,255,255,0.7);
            letter-spacing: 2px; text-transform: uppercase;
            margin-bottom: 10px;
        }
        .page-header h1 { font-size: 32px; font-weight: 900; color: #fff; margin: 0 0 10px; line-height: 1.15; }
        .page-header p { font-size: 15px; color: rgba(255,255,255,0.82); margin: 0; line-height: 1.5; }

        /* ---- CHAT CONTAINER ---- */
        .chat-container {
            background: #fff;
            border-radius: 20px;
            border: 1.5px solid #eef0f3;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            display: flex;
            flex-direction: column;
            height: 580px;
        }

        .chat-header-bar {
            background: #fff;
            border-bottom: 1.5px solid #eef0f3;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .chat-header-avatar {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #005cb1, #0090ff);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .chat-status-dot { width: 8px; height: 8px; background: #22c55e; border-radius: 50%; display: inline-block; margin-right: 4px; animation: pulseDot 2s infinite; }
        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.3); opacity: 0.7; }
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            background: #f7f8fa;
        }
        .chat-messages::-webkit-scrollbar { width: 4px; }
        .chat-messages::-webkit-scrollbar-thumb { background: #d0d5dd; border-radius: 4px; }

        .chat-msg { display: flex; gap: 10px; animation: msgIn 0.3s ease; }
        @keyframes msgIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        .chat-msg.user { flex-direction: row-reverse; }

        .msg-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            background: #e8f2ff;
        }
        .chat-msg.user .msg-avatar {
            background: #005cb1;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .msg-bubble {
            max-width: 78%;
            padding: 12px 16px;
            border-radius: 16px;
            font-size: 14px;
            line-height: 1.6;
        }
        .chat-msg.bot .msg-bubble {
            background: #fff;
            color: #1a1a2e;
            border-radius: 4px 16px 16px 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .chat-msg.user .msg-bubble {
            background: #005cb1;
            color: #fff;
            border-radius: 16px 4px 16px 16px;
        }

        /* Product Cards in Chat */
        .product-recs {
            max-width: 78%;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .product-rec-card {
            background: #fff;
            border: 1.5px solid #d0e8ff;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .product-rec-card:hover { border-color: #005cb1; background: #f0f7ff; transform: translateX(3px); }
        .product-rec-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #e8f2ff, #d0e4ff);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .product-rec-name { font-size: 13px; font-weight: 700; }
        .product-rec-cat { font-size: 11px; color: #888; }
        .product-rec-price { font-size: 14px; font-weight: 800; color: #005cb1; margin-left: auto; }

        /* Quick Suggestions */
        .quick-suggestions {
            padding: 14px 20px 0;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            background: #fff;
            border-top: 1px solid #f0f2f5;
        }
        .quick-chip {
            font-size: 12px; font-weight: 600;
            background: #f0f7ff;
            color: #005cb1;
            border: 1.5px solid #d0e8ff;
            border-radius: 20px;
            padding: 6px 14px;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .quick-chip:hover { background: #005cb1; color: #fff; border-color: #005cb1; }

        /* Input Bar */
        .chat-input-bar {
            padding: 14px 20px;
            border-top: 1.5px solid #eef0f3;
            display: flex;
            gap: 10px;
            background: #fff;
        }
        #symptomInput {
            flex: 1;
            border: 1.5px solid #e0e6ed;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            color: #1a1a2e;
        }
        #symptomInput:focus { border-color: #005cb1; box-shadow: 0 0 0 3px rgba(0,92,177,0.08); }
        #consultBtn {
            background: #005cb1;
            border: none;
            border-radius: 12px;
            padding: 12px 22px;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            white-space: nowrap;
        }
        #consultBtn:hover { background: #004d99; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(0,92,177,0.3); }
        #consultBtn:disabled { background: #a0b4c8; cursor: not-allowed; transform: none; box-shadow: none; }

        /* ---- TYPING INDICATOR ---- */
        .chat-typing {
            display: flex; gap: 5px; align-items: center;
            padding: 12px 16px;
            background: #fff;
            border-radius: 4px 16px 16px 16px;
            width: fit-content;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .typing-dot {
            width: 8px; height: 8px;
            background: #aaa;
            border-radius: 50%;
            animation: typingBounce 1.4s infinite ease-in-out;
        }
        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes typingBounce {
            0%, 60%, 100% { transform: translateY(0); background: #ccc; }
            30% { transform: translateY(-7px); background: #005cb1; }
        }

        /* ---- INFO CARDS ---- */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 28px;
        }
        .info-card {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            border: 1.5px solid #eef0f3;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        .info-card-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .info-card-title { font-size: 13px; font-weight: 700; margin-bottom: 4px; }
        .info-card-desc { font-size: 12px; color: #777; line-height: 1.5; }

        /* Warning Box */
        .warning-box {
            background: #fff7ed;
            border: 1.5px solid #fed7aa;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 20px;
        }
        .warning-box-icon { font-size: 22px; flex-shrink: 0; margin-top: 1px; }
        .warning-box p { font-size: 13px; color: #9a3412; line-height: 1.6; margin: 0; }
        .warning-box strong { font-weight: 700; }

        @media (max-width: 768px) {
            .page-header { padding: 28px 24px; flex-direction: column; text-align: center; }
            .page-header h1 { font-size: 24px; }
            .info-grid { grid-template-columns: 1fr; }
            .chat-container { height: 500px; }
        }
    </style>
</head>
<body>

<!-- ===== TOPBAR ===== -->
<div class="topbar">
    <div style="max-width:1200px;margin:0 auto;padding:0 20px;display:flex;justify-content:space-between;align-items:center;">
        <div style="display:flex;gap:20px;">
            <a href="#">Unduh Aplikasi FarmaHeal</a>
            <span style="opacity:0.3">|</span>
            <a href="#">Kontak Customer Service</a>
            <span style="opacity:0.3">|</span>
            <a href="#">FAQ</a>
        </div>
    </div>
</div>

<!-- ===== NAV ===== -->
<nav class="main-nav">
    <div class="nav-inner">
        <a href="/" class="logo">
            <span class="logo-badge">FH</span>
            <span class="logo-text">FarmaHeal</span>
        </a>

        <div class="nav-links" style="margin-left:32px;">
            <a href="/">Beranda</a>
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('health-assistant.index') }}" class="active">Asisten Kesehatan</a>
        </div>

        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="nav-btn nav-btn-filled">Dashboard</a>
            @else
                <a href="{{ route('login') }}" style="font-size:13px;font-weight:600;color:#444;text-decoration:none;">Masuk</a>
                <a href="{{ route('register') }}" class="nav-btn nav-btn-filled">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<!-- ===== PAGE CONTENT ===== -->
<div class="page-wrap">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-icon">🤖</div>
        <div class="page-header-text">
            <div class="page-header-eyebrow">AI Health Assistant</div>
            <h1>Tanya Seputar Penyakit<br>& Rekomendasi Obat</h1>
            <p>Ceritakan gejala atau keluhan Anda, dan AI kami akan memberikan saran kesehatan serta rekomendasi obat yang tepat secara instan.</p>
        </div>
    </div>

    <!-- Chat Container -->
    <div class="chat-container">
        <!-- Header Bar -->
        <div class="chat-header-bar">
            <div class="chat-header-avatar">🤖</div>
            <div>
                <div style="font-size:14px;font-weight:700;">FarmaHeal AI Assistant</div>
                <div style="font-size:12px;color:#888;"><span class="chat-status-dot"></span> Online - Siap membantu</div>
            </div>
            <div style="margin-left:auto;display:flex;gap:10px;align-items:center;">
                <a href="/" style="font-size:12px;color:#888;text-decoration:none;">&#x2190; Kembali ke Beranda</a>
            </div>
        </div>

        <!-- Messages -->
        <div class="chat-messages" id="chatMessages">
            <!-- Welcome Message -->
            <div class="chat-msg bot">
                <div class="msg-avatar">🤖</div>
                <div class="msg-bubble">
                    Halo! Selamat datang di <strong>Asisten Kesehatan AI FarmaHeal</strong>.<br><br>
                    Saya siap membantu Anda memahami gejala penyakit dan memberikan rekomendasi obat yang sesuai. Ceritakan keluhan Anda dengan detail, misalnya:<br><br>
                    &bull; <em>"Saya demam 3 hari, disertai batuk kering"</em><br>
                    &bull; <em>"Kepala saya pusing dan perut mual"</em><br>
                    &bull; <em>"Obat apa untuk alergi kulit?"</em>
                </div>
            </div>
        </div>

        <!-- Quick Suggestions -->
        <div class="quick-suggestions" id="quickSuggestions">
            <button class="quick-chip" onclick="sendQuick('Demam tinggi 3 hari')">Demam</button>
            <button class="quick-chip" onclick="sendQuick('Batuk berdahak dan pilek')">Batuk & Pilek</button>
            <button class="quick-chip" onclick="sendQuick('Sakit kepala berdenyut')">Sakit Kepala</button>
            <button class="quick-chip" onclick="sendQuick('Diare dan mual')">Diare & Mual</button>
            <button class="quick-chip" onclick="sendQuick('Sakit perut maag')">Maag</button>
            <button class="quick-chip" onclick="sendQuick('Vitamin untuk imun tubuh')">Vitamin Imun</button>
            <button class="quick-chip" onclick="sendQuick('Obat alergi kulit gatal')">Alergi Kulit</button>
        </div>

        <!-- Input Bar -->
        <div class="chat-input-bar">
            <input type="text" id="symptomInput" placeholder="Ketik gejala atau pertanyaan kesehatan Anda...">
            <button id="consultBtn" onclick="sendMessage()">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                    <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                </svg>
                Kirim
            </button>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="info-grid">
        <div class="info-card">
            <div class="info-card-icon" style="background:#f0f7ff;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#005cb1" width="22" height="22">
                    <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <div class="info-card-title">Respons Instan</div>
                <div class="info-card-desc">Dapatkan saran kesehatan dan rekomendasi obat dalam hitungan detik.</div>
            </div>
        </div>
        <div class="info-card">
            <div class="info-card-icon" style="background:#f0fdf4;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#16a34a" width="22" height="22">
                    <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <div class="info-card-title">Produk Terdaftar BPOM</div>
                <div class="info-card-desc">Semua produk yang direkomendasikan memiliki izin edar resmi dari BPOM.</div>
            </div>
        </div>
        <div class="info-card">
            <div class="info-card-icon" style="background:#fffbeb;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#d97706" width="22" height="22">
                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="info-card-title">Tersedia 24/7</div>
                <div class="info-card-desc">Konsultasi kapan saja tanpa perlu antri atau buat janji temu.</div>
            </div>
        </div>
    </div>

    <!-- Warning Box -->
    <div class="warning-box">
        <span class="warning-box-icon">⚠️</span>
        <p>
            <strong>Penting:</strong> Asisten AI ini hanya memberikan informasi umum dan <strong>tidak menggantikan konsultasi dengan dokter profesional</strong>.
            Untuk kondisi darurat, gejala berat, atau keluhan yang berlanjut lebih dari 3 hari, segera hubungi dokter atau kunjungi fasilitas kesehatan terdekat.
        </p>
    </div>

</div>

<!-- Footer -->
<footer style="background:#fff;border-top:1px solid #eef0f3;padding:24px 20px;text-align:center;">
    <p style="font-size:12px;color:#aaa;">&copy; 2026 FarmaHeal Digital Pharmacy. All rights reserved.</p>
</footer>

<script>
    const chatMessages = document.getElementById('chatMessages');
    const symptomInput = document.getElementById('symptomInput');
    const consultBtn = document.getElementById('consultBtn');
    const quickSuggestions = document.getElementById('quickSuggestions');
    let firstMessage = true;

    function sendQuick(text) {
        symptomInput.value = text;
        sendMessage();
    }

    function sendMessage() {
        const text = symptomInput.value.trim();
        if (!text || consultBtn.disabled) return;

        symptomInput.value = '';
        if (firstMessage) {
            quickSuggestions.style.display = 'none';
            firstMessage = false;
        }

        appendMsg('user', text);
        consultBtn.disabled = true;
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
            consultBtn.disabled = false;
        })
        .catch(() => {
            removeTyping();
            appendMsg('bot', 'Maaf, terjadi gangguan koneksi. Silakan coba lagi.');
            consultBtn.disabled = false;
        });
    }

    function handleResponse(data, symptom) {
        const rec = data.recommendations || {};
        const products = data.products || [];

        // Advice
        if (rec.advice) {
            appendMsg('bot', rec.advice);
        } else {
            appendMsg('bot', `Berdasarkan keluhan "${symptom}", berikut adalah informasi yang dapat saya berikan.`);
        }

        // Warning
        if (rec.warning) {
            const warnDiv = document.createElement('div');
            warnDiv.className = 'chat-msg bot';
            const av = document.createElement('div');
            av.className = 'msg-avatar';
            av.textContent = '🤖';
            const bub = document.createElement('div');
            bub.className = 'msg-bubble';
            bub.style.cssText = 'background:#fff7ed;color:#9a3412;border:1.5px solid #fed7aa;';
            bub.innerHTML = '<strong>⚠️ Perhatian:</strong> ' + rec.warning;
            warnDiv.appendChild(av);
            warnDiv.appendChild(bub);
            chatMessages.appendChild(warnDiv);
        }

        // Products
        if (products.length > 0) {
            const prodWrapper = document.createElement('div');
            prodWrapper.className = 'chat-msg bot';
            prodWrapper.style.animation = 'msgIn 0.3s ease';

            const av = document.createElement('div');
            av.className = 'msg-avatar';
            av.textContent = '🤖';

            const prodSection = document.createElement('div');
            prodSection.className = 'product-recs';
            prodSection.innerHTML = '<div style="font-size:13px;font-weight:700;color:#005cb1;margin-bottom:8px;padding:8px 12px;background:#f0f7ff;border-radius:8px;">Rekomendasi Produk untuk Anda:</div>';

            products.slice(0, 4).forEach(p => {
                const card = document.createElement('a');
                card.href = '/produk/' + p.slug;
                card.className = 'product-rec-card';
                card.innerHTML = `
                    <div class="product-rec-icon">💊</div>
                    <div>
                        <div class="product-rec-name">${p.name}</div>
                        <div class="product-rec-cat">${p.category ? p.category.name : 'Obat-obatan'}</div>
                    </div>
                    <div class="product-rec-price">Rp${Number(p.price).toLocaleString('id-ID')}</div>
                `;
                prodSection.appendChild(card);
            });

            prodWrapper.appendChild(av);
            prodWrapper.appendChild(prodSection);
            chatMessages.appendChild(prodWrapper);
        }

        // Follow-up
        setTimeout(() => {
            appendMsg('bot', 'Apakah ada keluhan lain yang ingin Anda konsultasikan? Saya siap membantu.');
        }, 700);

        scrollBottom();
    }

    function appendMsg(role, text) {
        const div = document.createElement('div');
        div.className = `chat-msg ${role}`;

        const av = document.createElement('div');
        av.className = 'msg-avatar';
        av.textContent = role === 'bot' ? '🤖' : 'Sy';

        const bub = document.createElement('div');
        bub.className = 'msg-bubble';
        bub.innerHTML = text.replace(/\n/g, '<br>');

        div.appendChild(av);
        div.appendChild(bub);
        chatMessages.appendChild(div);
        scrollBottom();
    }

    function showTyping() {
        const div = document.createElement('div');
        div.className = 'chat-msg bot';
        div.id = 'typingIndicator';

        const av = document.createElement('div');
        av.className = 'msg-avatar';
        av.textContent = '🤖';

        const typing = document.createElement('div');
        typing.className = 'chat-typing';
        typing.innerHTML = '<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>';

        div.appendChild(av);
        div.appendChild(typing);
        chatMessages.appendChild(div);
        scrollBottom();
    }

    function removeTyping() {
        const el = document.getElementById('typingIndicator');
        if (el) el.remove();
    }

    function scrollBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    symptomInput.addEventListener('keypress', e => {
        if (e.key === 'Enter') sendMessage();
    });
</script>
</body>
</html>
