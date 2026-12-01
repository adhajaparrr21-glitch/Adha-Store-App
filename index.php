<?php
session_start();
include 'koneksi.php';

// Mencatat cookie kunjungan terakhir (memenuhi syarat Cookies PHP)
setcookie("kunjungan_terakhir", date("d-m-Y H:i"), time() + (86400 * 7), "/");

$filter = isset($_GET['paket']) ? $_GET['paket'] : 'semua';

if ($filter == 'pelajar') {
    $query = "SELECT * FROM produk WHERE tipe_paket = 'Pelajar'";
} elseif ($filter == 'mahasiswa') {
    $query = "SELECT * FROM produk WHERE tipe_paket = 'Mahasiswa'";
} elseif ($filter == 'umum') {
    $query = "SELECT * FROM produk WHERE tipe_paket = 'Umum'";
} else {
    $query = "SELECT * FROM produk";
}

$produk = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adha Store App - Akses Aplikasi Premium</title>
    <style>
        :root {
            --bg-color: #0b0f19;
            --bg-gradient: radial-gradient(circle at 50% 0%, rgba(0, 242, 254, 0.16) 0%, #0b0f19 60%);
            --nav-bg: rgba(11, 15, 25, 0.92);
            --card-bg: #161b22;
            --card-border: #30363d;
            --input-bg: #0d1117;
            --text-main: #f8fafc;
            --text-sub: #94a3b8;
            --accent-cyan: #00f2fe;
            --accent-hover: #00d2de;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        body.light-mode {
            --bg-color: #f1f5f9;
            --bg-gradient: radial-gradient(circle at 50% 0%, rgba(2, 132, 199, 0.12) 0%, #f1f5f9 60%);
            --nav-bg: rgba(255, 255, 255, 0.95);
            --card-bg: #ffffff;
            --card-border: #cbd5e1;
            --input-bg: #f8fafc;
            --text-main: #0f172a;
            --text-sub: #475569;
            --accent-cyan: #0284c7;
            --accent-hover: #0369a1;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; scroll-behavior: smooth; }

        body {
            background-color: var(--bg-color);
            background-image: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* CANVAS PARTIKEL GERAK BEBAS */
        #particleCanvas {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* ANIMASI LUAR ANGKASA (ASTRONOT, KUCING, ROKET) */
        .space-layer {
            position: absolute;
            top: 70px; left: 0;
            width: 100%; height: 480px;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        .space-item {
            position: absolute;
            filter: drop-shadow(0 8px 18px rgba(0, 242, 254, 0.25));
        }

        .astro-float {
            top: 60px; left: 6%;
            width: 115px;
            animation: astroDrift 7s ease-in-out infinite;
        }
        @keyframes astroDrift {
            0%, 100% { transform: translate(0, 0) rotate(-6deg); }
            50% { transform: translate(18px, -22px) rotate(8deg); }
        }

        .cat-float {
            top: 45px; right: 7%;
            width: 105px;
            animation: catFloat 6s ease-in-out infinite;
        }
        @keyframes catFloat {
            0%, 100% { transform: translate(0, 0) rotate(6deg); }
            50% { transform: translate(-16px, -18px) rotate(-7deg); }
        }

        .rocket-fly {
            bottom: 30px; left: -120px;
            width: 85px;
            animation: rocketAcross 14s linear infinite;
        }
        @keyframes rocketAcross {
            0% { transform: translate(-100px, 60px) rotate(25deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translate(115vw, -260px) rotate(25deg); opacity: 0; }
        }

        @media (max-width: 768px) {
            .astro-float, .cat-float { width: 70px; opacity: 0.65; }
            .rocket-fly { width: 55px; }
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: all 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* NAVBAR */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 8%; border-bottom: 1px solid var(--card-border);
            background: var(--nav-bg); position: sticky; top: 0; z-index: 100;
            backdrop-filter: blur(10px);
        }

        .logo { font-size: 20px; font-weight: 800; color: var(--text-main); text-decoration: none; }
        .logo span { color: var(--accent-cyan); }

        .nav-links { display: flex; gap: 25px; list-style: none; }
        .nav-links a { color: var(--text-sub); text-decoration: none; font-size: 13px; font-weight: 700; }
        .nav-links a:hover, .nav-links a.active { color: var(--accent-cyan); }

        .user-info { display: flex; align-items: center; gap: 12px; }
        .theme-toggle {
            background: var(--card-bg); border: 1px solid var(--card-border); color: var(--text-main);
            padding: 7px 14px; border-radius: 20px; cursor: pointer; font-size: 12px; font-weight: bold;
        }
        .status-pill {
            background: rgba(0, 242, 254, 0.14); color: var(--accent-cyan);
            border: 1px solid rgba(0, 242, 254, 0.35); padding: 3px 10px;
            border-radius: 99px; font-size: 11px; font-weight: 800;
        }
        .btn-masuk { color: var(--text-main); text-decoration: none; font-size: 13px; font-weight: 700; }
        .btn-daftar {
            background: var(--accent-cyan); color: #0b0f19; text-decoration: none;
            font-size: 13px; font-weight: 800; padding: 8px 16px; border-radius: 8px;
        }
        .logout { color: #ef4444; text-decoration: none; font-size: 13px; font-weight: bold; }

        /* HERO */
        .hero { text-align: center; padding: 75px 20px 50px; max-width: 800px; margin: 0 auto; position: relative; z-index: 1; }
        .pill-badge {
            display: inline-flex; align-items: center; gap: 10px; background: var(--card-bg);
            border: 1px solid var(--card-border); padding: 6px 16px 6px 8px; border-radius: 99px;
            font-size: 13px; margin-bottom: 24px;
            animation: floatSlow 3.5s ease-in-out infinite;
        }
        .pill-tag { background: var(--accent-cyan); color: #0b0f19; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 99px; }
        .hero h1 { font-size: 44px; font-weight: 800; line-height: 1.2; margin-bottom: 18px; }
        .hero h1 span { color: var(--accent-cyan); }
        .hero p { color: var(--text-sub); font-size: 16px; line-height: 1.6; margin-bottom: 30px; }
        .hero-buttons { display: flex; justify-content: center; gap: 14px; }
        .btn-primary {
            background: var(--accent-cyan); color: #0b0f19; text-decoration: none;
            padding: 13px 26px; border-radius: 10px; font-weight: 800; font-size: 14px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 242, 254, 0.35); }
        .btn-secondary {
            background: var(--card-bg); border: 1px solid var(--card-border); color: var(--text-main);
            text-decoration: none; padding: 13px 26px; border-radius: 10px; font-weight: 700; font-size: 14px;
            transition: transform 0.2s;
        }
        .btn-secondary:hover { transform: translateY(-2px); border-color: var(--accent-cyan); }

        /* STATISTIK TOKO */
        .stats-bar {
            max-width: 900px; margin: 0 auto 50px; padding: 20px 24px;
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 16px; display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 20px; text-align: center; box-shadow: var(--shadow);
            position: relative; z-index: 1;
        }
        .stat-item h3 { font-size: 26px; font-weight: 800; color: var(--accent-cyan); margin-bottom: 4px; }
        .stat-item p { font-size: 12.5px; color: var(--text-sub); font-weight: 600; }

        /* KEUNGGULAN (3 FITUR) */
        .features-grid {
            max-width: 1100px; margin: 0 auto 60px; padding: 0 24px;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;
            position: relative; z-index: 1;
        }
        .feature-box {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 14px; padding: 22px; display: flex; align-items: flex-start; gap: 14px;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .feature-box:hover { transform: translateY(-4px); border-color: var(--accent-cyan); }
        .feature-icon {
            background: rgba(0, 242, 254, 0.12); color: var(--accent-cyan);
            font-size: 20px; padding: 10px 12px; border-radius: 10px;
        }
        .feature-box h4 { font-size: 15px; margin-bottom: 5px; }
        .feature-box p { font-size: 13px; color: var(--text-sub); line-height: 1.5; }

        /* KATALOG */
        .container { max-width: 1100px; margin: 0 auto 70px; padding: 0 24px; position: relative; z-index: 1; }
        .filter-bar {
            background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 14px;
            padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 15px; margin-bottom: 30px;
        }
        .filter-container { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-filter {
            padding: 9px 16px; background: var(--input-bg); color: var(--text-main);
            border: 1px solid var(--card-border); border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600;
        }
        .btn-filter.active, .btn-filter:hover { background: var(--accent-cyan); color: #0b0f19; border-color: var(--accent-cyan); }
        .search-box {
            background: var(--input-bg); border: 1px solid var(--card-border); color: var(--text-main);
            padding: 9px 15px; border-radius: 8px; font-size: 13px; width: 240px;
        }

        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 24px; }
        .card {
            background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 16px;
            padding: 24px; text-align: center; position: relative; box-shadow: var(--shadow);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .card:hover { transform: translateY(-6px); border-color: var(--accent-cyan); }
        .badge {
            position: absolute; top: 15px; right: 15px; font-size: 11px; font-weight: bold;
            padding: 4px 10px; border-radius: 20px; color: #fff;
        }
        .badge.pelajar { background: #22c55e; }
        .badge.mahasiswa { background: #8b5cf6; }
        .badge.umum { background: #3b82f6; }
        .card h3 { margin: 22px 0 6px; font-size: 20px; }
        .card p.varian { color: var(--text-sub); font-size: 13px; margin-bottom: 10px; }
        .stok-info { font-size: 12px; font-weight: bold; margin-bottom: 12px; }
        .stok-ready { color: #22c55e; }
        .stok-habis { color: #ef4444; }
        .card p.harga { color: var(--accent-cyan); font-size: 22px; font-weight: 800; margin: 5px 0 18px; }
        .btn-wa {
            display: block; padding: 10px; background: #25d366; color: #fff;
            text-decoration: none; border-radius: 10px; font-size: 13px; font-weight: bold;
            transition: opacity 0.2s;
        }
        .btn-wa:hover { opacity: 0.9; }
        .btn-disabled {
            display: block; padding: 10px; background: #64748b; color: #cbd5e1;
            border-radius: 10px; font-size: 13px; font-weight: bold;
        }

        /* TESTIMONI PEMBELI */
        .testi-section { max-width: 1100px; margin: 0 auto 70px; padding: 0 24px; position: relative; z-index: 1; }
        .testi-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;
        }
        .testi-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 14px; padding: 22px; box-shadow: var(--shadow);
            transition: transform 0.25s ease;
        }
        .testi-card:hover { transform: translateY(-4px); border-color: var(--accent-cyan); }
        .testi-stars { color: #facc15; font-size: 14px; margin-bottom: 10px; }
        .testi-text { font-size: 13.5px; color: var(--text-main); line-height: 1.6; margin-bottom: 14px; font-style: italic; }
        .testi-user { font-size: 12.5px; color: var(--text-sub); font-weight: 700; }
        .testi-user span { color: var(--accent-cyan); }

        /* FAQ SECTION */
        .faq-section { max-width: 820px; margin: 0 auto 70px; padding: 0 24px; position: relative; z-index: 1; }
        .faq-title { text-align: center; font-size: 28px; font-weight: 800; margin-bottom: 8px; }
        .faq-title span { color: var(--accent-cyan); }
        .faq-sub { text-align: center; color: var(--text-sub); font-size: 14px; margin-bottom: 28px; }
        .faq-item {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 12px; margin-bottom: 12px; overflow: hidden;
        }
        .faq-item summary {
            padding: 16px 20px; font-weight: 700; font-size: 14px; cursor: pointer;
            list-style: none; display: flex; justify-content: space-between; align-items: center;
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after { content: '+'; font-size: 20px; color: var(--accent-cyan); font-weight: 800; }
        .faq-item[open] summary::after { content: '−'; }
        .faq-item p {
            padding: 12px 20px 16px; color: var(--text-sub); font-size: 13.5px;
            line-height: 1.6; border-top: 1px solid var(--card-border);
        }

        /* CTA BANNER BAWAH */
        .cta-banner {
            max-width: 1100px; margin: 0 auto 60px; padding: 45px 40px;
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-top: 3px solid var(--accent-cyan); border-radius: 16px;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 24px; box-shadow: var(--shadow);
            position: relative; z-index: 1;
        }
        .cta-banner h2 { font-size: 28px; font-weight: 800; line-height: 1.3; }
        .cta-banner h2 span { color: var(--accent-cyan); }
        .btn-cta-white {
            background: var(--accent-cyan); color: #0b0f19; text-decoration: none;
            padding: 15px 30px; border-radius: 10px; font-size: 13px; font-weight: 800;
        }

        /* FOOTER 3 KOLOM */
        .footer-pro {
            border-top: 1px solid var(--card-border); background: var(--nav-bg);
            padding: 50px 8% 35px; font-size: 13px; color: var(--text-sub);
            position: relative; z-index: 1;
        }
        .footer-grid {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 40px;
        }
        .footer-col h4 { color: var(--text-main); font-size: 13px; font-weight: 800; margin-bottom: 16px; }
        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-links a { color: var(--text-sub); text-decoration: none; font-weight: 600; }
        .footer-links a:hover { color: var(--accent-cyan); }
        .btn-top {
            display: inline-block; margin-top: 18px; padding: 9px 16px;
            background: var(--input-bg); border: 1px solid var(--card-border);
            color: var(--text-main); text-decoration: none; border-radius: 8px;
            font-size: 12px; font-weight: 700;
        }
        .jadwal-item { margin-bottom: 12px; line-height: 1.5; }
        .jadwal-item b { color: var(--text-main); display: block; }
        .info-istirahat { color: #fb923c; font-style: italic; font-size: 12px; margin-top: 12px; line-height: 1.5; }

        /* TOMBOL FLOATING WA */
        .float-wa {
            position: fixed; bottom: 24px; right: 24px; z-index: 999;
            background: #25d366; color: #fff; text-decoration: none;
            padding: 12px 18px; border-radius: 99px; font-size: 13px; font-weight: 800;
            display: flex; align-items: center; gap: 8px;
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.45);
            animation: floatSlow 2.8s ease-in-out infinite;
        }
        .float-wa:hover { transform: scale(1.06); }
    </style>
</head>
<body>

    <canvas id="particleCanvas"></canvas>

    <nav class="navbar">
        <a href="index.php" class="logo" style="display: flex; align-items: center; gap: 10px;">
            <img src="Logo ADHA STORE.png" alt="Logo" style="height: 36px; border-radius: 8px;">
            Adha <span>Store App</span>
        </a>
        <ul class="nav-links">
            <li><a href="index.php" class="active">HOME</a></li>
            <li><a href="#katalog">KATALOG</a></li>
            <li><a href="artikel.php">ARTIKEL</a></li>
            <li><a href="#faq">FAQ</a></li>
        </ul>
        <div class="user-info">
            <button class="theme-toggle" onclick="toggleTheme()" id="themeBtn">🌙 Mode Malam</button>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['username'] === 'admin' || (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')): ?>
                    <a href="admin.php" class="btn-daftar" style="padding: 6px 12px; font-size: 12px;">⚙️ Kelola Produk</a>
                <?php elseif (isset($_SESSION['status_pengguna'])): ?>
                    <span class="status-pill"><?= htmlspecialchars($_SESSION['status_pengguna']); ?></span>
                <?php endif; ?>
                <span style="font-size: 13px;">Halo, <b><?= htmlspecialchars($_SESSION['username']); ?></b></span>
                <a href="logout.php" class="logout">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-masuk">MASUK</a>
                <a href="register.php" class="btn-daftar">DAFTAR</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- ILUSTRASI GERAK BEBAS LUAR ANGKASA -->
    <div class="space-layer">
        <!-- Astronot -->
        <svg class="space-item astro-float" viewBox="0 0 120 120" fill="none">
            <path d="M0 95 Q 30 110, 48 82" stroke="#94a3b8" stroke-width="2.5" stroke-dasharray="4 3" fill="none"/>
            <rect x="38" y="54" width="38" height="34" rx="12" fill="#f8fafc" stroke="#334155" stroke-width="3"/>
            <rect x="48" y="62" width="18" height="12" rx="3" fill="#00f2fe"/>
            <circle cx="57" cy="38" r="22" fill="#f8fafc" stroke="#334155" stroke-width="3"/>
            <ellipse cx="60" cy="38" rx="14" ry="12" fill="#0f172a" stroke="#00f2fe" stroke-width="2"/>
            <path d="M53 33 Q 58 30, 64 33" stroke="#00f2fe" stroke-width="2" stroke-linecap="round"/>
            <path d="M38 62 L 22 50 M 76 62 L 94 48" stroke="#f8fafc" stroke-width="8" stroke-linecap="round"/>
            <path d="M46 88 L 40 106 M 68 88 L 76 104" stroke="#f8fafc" stroke-width="9" stroke-linecap="round"/>
        </svg>

        <!-- Kucing Luar Angkasa -->
        <svg class="space-item cat-float" viewBox="0 0 120 120" fill="none">
            <path d="M88 78 Q 112 62, 105 40" stroke="#fb923c" stroke-width="7" stroke-linecap="round" fill="none"/>
            <ellipse cx="64" cy="76" rx="24" ry="18" fill="#fb923c" stroke="#7c2d12" stroke-width="2.5"/>
            <path d="M46 88 L 42 102 M 58 90 L 56 104 M 74 88 L 76 102" stroke="#fb923c" stroke-width="6" stroke-linecap="round"/>
            <circle cx="54" cy="44" r="24" fill="rgba(0, 242, 254, 0.18)" stroke="#00f2fe" stroke-width="2.5"/>
            <polygon points="38,34 42,18 50,30" fill="#fb923c"/>
            <polygon points="58,30 66,18 70,34" fill="#fb923c"/>
            <circle cx="54" cy="44" r="16" fill="#fdba74"/>
            <circle cx="48" cy="42" r="2.2" fill="#0f172a"/>
            <circle cx="60" cy="42" r="2.2" fill="#0f172a"/>
            <polygon points="52,46 56,46 54,49" fill="#ec4899"/>
        </svg>

        <!-- Roket -->
        <svg class="space-item rocket-fly" viewBox="0 0 100 100" fill="none">
            <path d="M18 72 Q 5 85, 12 92 Q 25 88, 30 78 Z" fill="#f97316"/>
            <path d="M22 70 Q 12 78, 17 83 Q 24 80, 28 73 Z" fill="#facc15"/>
            <polygon points="28,54 14,68 32,68" fill="#ef4444"/>
            <polygon points="48,74 34,88 34,70" fill="#ef4444"/>
            <path d="M26 68 C 42 40, 68 22, 86 16 C 80 34, 62 60, 34 76 Z" fill="#f8fafc" stroke="#334155" stroke-width="2.5"/>
            <path d="M72 21 L 86 16 L 81 30 Z" fill="#ef4444"/>
            <circle cx="58" cy="44" r="8" fill="#00f2fe" stroke="#0f172a" stroke-width="2.5"/>
        </svg>
    </div>

    <section class="hero">
        <div class="pill-badge">
            <span class="pill-tag">Promo</span>
            <span>Tersedia Paket Hemat Pelajar, Mahasiswa & Umum →</span>
        </div>
        <h1>Akses Aplikasi Premium<br>Mulai Dari <span>Rp 5.000</span></h1>
        <p>Nikmati Canva Pro, ChatGPT AI, Gemini AI, Spotify, dan YouTube Premium dalam satu portal cepat dengan harga bersahabat.</p>
        <div class="hero-buttons">
            <a href="#katalog" class="btn-primary">MULAI SEKARANG →</a>
            <a href="#faq" class="btn-secondary">CARA ORDER →</a>
        </div>
    </section>

    <!-- STATISTIK TOKO -->
    <div style="padding: 0 24px;">
        <section class="stats-bar reveal">
            <div class="stat-item">
                <h3>500+</h3>
                <p>Pesanan Selesai</p>
            </div>
            <div class="stat-item">
                <h3>15+</h3>
                <p>Aplikasi Premium</p>
            </div>
            <div class="stat-item">
                <h3>4.9 / 5</h3>
                <p>Rating Kepuasan</p>
            </div>
            <div class="stat-item">
                <h3>5–15 mnt</h3>
                <p>Rata-rata Proses</p>
            </div>
        </section>
    </div>

    <!-- 3 KEUNGGULAN -->
    <section class="features-grid reveal">
        <div class="feature-box">
            <div class="feature-icon">⚡</div>
            <div>
                <h4>Proses Kilat 5–15 Menit</h4>
                <p>Akun langsung dikirim lewat WhatsApp setelah konfirmasi pembayaran.</p>
            </div>
        </div>
        <div class="feature-box">
            <div class="feature-icon">🎓</div>
            <div>
                <h4>Harga Ramah Pelajar & Mahasiswa</h4>
                <p>Tersedia kategori khusus Pelajar & Mahasiswa untuk menunjang tugas sekolah maupun kuliah.</p>
            </div>
        </div>
        <div class="feature-box">
            <div class="feature-icon">🛡️</div>
            <div>
                <h4>Bergaransi Full Durasi</h4>
                <p>Kendala login atau error? Admin siap bantu ganti akun sesuai masa aktif.</p>
            </div>
        </div>
    </section>

    <!-- KATALOG -->
    <div class="container reveal" id="katalog">
        <div class="filter-bar">
            <div class="filter-container">
                <a href="index.php#katalog" class="btn-filter <?= $filter == 'semua' ? 'active' : ''; ?>">Semua Paket</a>
                <a href="index.php?paket=pelajar#katalog" class="btn-filter <?= $filter == 'pelajar' ? 'active' : ''; ?>">🎒 Pelajar</a>
                <a href="index.php?paket=mahasiswa#katalog" class="btn-filter <?= $filter == 'mahasiswa' ? 'active' : ''; ?>">🎓 Mahasiswa</a>
                <a href="index.php?paket=umum#katalog" class="btn-filter <?= $filter == 'umum' ? 'active' : ''; ?>">💼 Umum</a>
            </div>
            <input type="text" id="searchInput" class="search-box" placeholder="🔍 Cari aplikasi..." onkeyup="filterProduk()">
        </div>

        <div class="grid">
            <?php while($item = mysqli_fetch_assoc($produk)): ?>
                <?php 
                    $label_paket = htmlspecialchars($item['tipe_paket']);
                    $badge_class = strtolower($item['tipe_paket']);
                    $stok = isset($item['stok']) ? (int)$item['stok'] : 10;
                ?>
                <div class="card product-card">
                    <span class="badge <?= $badge_class; ?>"><?= $label_paket; ?></span>
                    <h3 class="app-name"><?= htmlspecialchars($item['nama_app']); ?></h3>
                    <p class="varian"><?= htmlspecialchars($item['varian']); ?></p>
                    <?php if ($stok > 0): ?>
                        <p class="stok-info stok-ready">🟢 Stok Ready (<?= $stok; ?>)</p>
                    <?php else: ?>
                        <p class="stok-info stok-habis">🔴 Stok Habis</p>
                    <?php endif; ?>
                    <p class="harga">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></p>
                    <?php if ($stok > 0): ?>
                        <a href="checkout.php?id=<?= $item['id']; ?>" class="btn-wa">Checkout Sekarang →</a>
                    <?php else: ?>
                        <span class="btn-disabled">Stok Habis</span>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- TESTIMONI PELANGGAN -->
    <section class="testi-section reveal">
        <h2 class="faq-title">Apa Kata <span>Mereka?</span></h2>
        <p class="faq-sub">Ulasan asli dari teman-teman pelajar, mahasiswa, dan pelanggan Adha Store App.</p>

        <div class="testi-grid">
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Gokil sih harga paket mahasiswanya murah banget! Buat ngerjain PPT sama poster tugas kelompok pakai Canva Pro jadi cepet kelar."</p>
                <div class="testi-user">Rizky Pratama • <span>Mahasiswa</span></div>
            </div>

            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Adminnya fast respon banget, transfer lewat QRIS nggak nyampe 10 menit akun langsung dikirim dan aman sampai masa aktif habis."</p>
                <div class="testi-user">Nabila Putri • <span>Pelajar SMA</span></div>
            </div>

            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Udah langganan 3 kali di sini buat AI tools sama Spotify. Kalau ada kendala langsung dibantu beresin, rekomen banget!"</p>
                <div class="testi-user">Dimas Saputra • <span>Freelancer</span></div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq-section reveal" id="faq">
        <h2 class="faq-title">Pertanyaan yang Sering <span>Ditanyakan</span></h2>
        <p class="faq-sub">Cek info singkat seputar pemesanan, garansi, dan metode pembayaran di bawah ini.</p>

        <details class="faq-item">
            <summary>Apakah semua aplikasi yang dijual legal dan bergaransi?</summary>
            <p>Ya, 100% legal dan bergaransi penuh sesuai durasi paket yang dipilih. Jika terjadi kendala selama masa aktif, admin siap membantu penggantian akun secepatnya.</p>
        </details>

        <details class="faq-item">
            <summary>Bagaimana cara memesan dan metode pembayarannya?</summary>
            <p>Pilih aplikasi di katalog, lalu klik tombol <b>Checkout Sekarang</b>. Pilih metode pembayaran <b>QRIS</b> atau <b>Transfer Bank Mandiri</b> untuk mencatat invoice otomatis sebelum konfirmasi ke WhatsApp admin.</p>
        </details>

        <details class="faq-item">
            <summary>Berapa lama proses pengiriman akun setelah transfer?</summary>
            <p>Pesanan diproses secara manual oleh admin dalam waktu <b>5–15 menit</b> pada jam operasional aktif (08.00 – 22.00 WIB).</p>
        </details>
    </section>

    <!-- CTA BANNER -->
    <div style="padding: 0 24px;">
        <section class="cta-banner reveal">
            <h2>Akses Aplikasi Premium<br><span>Sekarang Juga</span></h2>
            <a href="register.php" class="btn-cta-white">DAFTAR DAN BERLANGGANAN DI SINI</a>
        </section>
    </div>

    <!-- FOOTER -->
    <footer class="footer-pro">
        <div class="footer-grid">
            <div class="footer-col">
                <h3 style="color: var(--text-main); font-size: 20px; margin-bottom: 10px;">⚡ Adha <span style="color: var(--accent-cyan);">Store App</span></h3>
                <p style="line-height: 1.6;">Portal Layanan Digital & Aplikasi Premium Terjangkau untuk Pelajar, Mahasiswa, dan Umum.</p>
                <a href="#" class="btn-top">↑ KEMBALI KE ATAS</a>
            </div>
            <div class="footer-col">
                <h4>TENTANG KAMI</h4>
                <ul class="footer-links">
                    <li><a href="#">HOME</a></li>
                    <li><a href="#katalog">KATALOG PRODUK</a></li>
                    <li><a href="artikel.php">ARTIKEL EDUKASI</a></li>
                    <li><a href="#faq">PERTANYAAN (FAQ)</a></li>
                    <li><a href="login.php">MASUK AKUN</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>JADWAL LAYANAN BANTUAN</h4>
                <div class="jadwal-item">
                    <b>◉ SENIN - SABTU</b>
                    <span>08.00 WIB - 22.00 WIB</span>
                </div>
                <div class="jadwal-item">
                    <b>◉ MINGGU</b>
                    <span>09.00 WIB - 21.00 WIB</span>
                </div>
                <p class="info-istirahat">
                    Informasi jeda istirahat & waktu kuliah:<br>
                    Slow respon di jam perkuliahan aktif.
                </p>
            </div>
        </div>
    </footer>

    <!-- TOMBOL FLOATING CHAT ADMIN -->
    <a href="https://wa.me/6281384673217?text=Halo%20Admin%20Adha%20Store,%20saya%20mau%20tanya-tanya%20produk%20dong" target="_blank" class="float-wa">
        💬 Tanya Admin
    </a>

    <script>
        // 1. TEMA MALAM / SIANG
        function toggleTheme() {
            const body = document.body;
            const btn = document.getElementById('themeBtn');
            body.classList.toggle('light-mode');
            if (body.classList.contains('light-mode')) {
                btn.innerHTML = '☀️ Mode Siang';
                localStorage.setItem('theme', 'light');
            } else {
                btn.innerHTML = '🌙 Mode Malam';
                localStorage.setItem('theme', 'dark');
            }
        }

        // 2. FILTER PENCARIAN PRODUK (DOM)
        function filterProduk() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.getElementsByClassName('product-card');
            for (let i = 0; i < cards.length; i++) {
                const nama = cards[i].querySelector('.app-name').innerText.toLowerCase();
                const varian = cards[i].querySelector('.varian').innerText.toLowerCase();
                cards[i].style.display = (nama.includes(input) || varian.includes(input)) ? "block" : "none";
            }
        }

        // 3. ANIMASI PARTIKEL CAHAYA GERAK BEBAS
        const canvas = document.getElementById('particleCanvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        let mouse = { x: null, y: null };

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        window.addEventListener('mousemove', (e) => {
            mouse.x = e.x;
            mouse.y = e.y;
        });

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2.2 + 0.8;
                this.speedX = (Math.random() - 0.5) * 0.9;
                this.speedY = (Math.random() - 0.5) * 0.9;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0 || this.x > canvas.width) this.speedX *= -1;
                if (this.y < 0 || this.y > canvas.height) this.speedY *= -1;
            }
            draw() {
                const isLight = document.body.classList.contains('light-mode');
                ctx.fillStyle = isLight ? 'rgba(2, 132, 199, 0.45)' : 'rgba(0, 242, 254, 0.55)';
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function initParticles() {
            particles = [];
            const jumlah = Math.min(65, Math.floor(window.innerWidth / 22));
            for (let i = 0; i < jumlah; i++) {
                particles.push(new Particle());
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const isLight = document.body.classList.contains('light-mode');

            for (let i = 0; i < particles.length; i++) {
                particles[i].update();
                particles[i].draw();

                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 115) {
                        ctx.strokeStyle = isLight 
                            ? `rgba(2, 132, 199, ${0.15 - dist / 800})` 
                            : `rgba(0, 242, 254, ${0.22 - dist / 550})`;
                        ctx.lineWidth = 0.8;
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.stroke();
                    }
                }

                if (mouse.x !== null) {
                    const dx = particles[i].x - mouse.x;
                    const dy = particles[i].y - mouse.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 140) {
                        ctx.strokeStyle = isLight ? 'rgba(2, 132, 199, 0.35)' : 'rgba(0, 242, 254, 0.45)';
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animateParticles);
        }

        initParticles();
        animateParticles();

        // 4. ANIMASI MUNCUL SAAT DI-SCROLL
        function revealOnScroll() {
            const reveals = document.querySelectorAll('.reveal');
            reveals.forEach(el => {
                const top = el.getBoundingClientRect().top;
                if (top < window.innerHeight - 70) {
                    el.classList.add('active');
                }
            });
        }
        window.addEventListener('scroll', revealOnScroll);

        window.onload = function() {
            if (localStorage.getItem('theme') === 'light') {
                document.body.classList.add('light-mode');
                document.getElementById('themeBtn').innerHTML = '☀️ Mode Siang';
            }
            revealOnScroll();
        };
    </script>
</body>
</html>