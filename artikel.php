<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel & Edukasi - Adha Store App</title>
    <style>
        :root {
            --bg-color: #0b0f19;
            --bg-gradient: radial-gradient(circle at 50% 0%, rgba(0, 242, 254, 0.14) 0%, #0b0f19 60%);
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

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }

        body {
            background-color: var(--bg-color);
            background-image: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 8%; border-bottom: 1px solid var(--card-border);
            background: var(--nav-bg); position: sticky; top: 0; z-index: 100;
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
        .btn-masuk { color: var(--text-main); text-decoration: none; font-size: 13px; font-weight: 700; }
        .btn-daftar {
            background: var(--accent-cyan); color: #0b0f19; text-decoration: none;
            font-size: 13px; font-weight: 800; padding: 8px 16px; border-radius: 8px;
        }

        /* CONTAINER UTAMA */
        .container { max-width: 1100px; margin: 40px auto 80px; padding: 0 24px; }

        /* SEARCH BAR FULL WIDTH */
        .search-article {
            width: 100%; background: var(--card-bg); border: 1px solid var(--card-border);
            color: var(--text-main); padding: 15px 20px; border-radius: 12px;
            font-size: 14px; margin-bottom: 30px; outline: none; box-shadow: var(--shadow);
        }
        .search-article:focus { border-color: var(--accent-cyan); }

        /* FEATURED LAYOUT (KIRI UTAMA, KANAN LIST) */
        .featured-grid {
            display: grid; grid-template-columns: 1.6fr 1fr; gap: 24px; margin-bottom: 50px;
        }
        @media (max-width: 820px) { .featured-grid { grid-template-columns: 1fr; } }

        .main-article {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 16px; overflow: hidden; box-shadow: var(--shadow);
            display: flex; flex-direction: column; justify-content: space-between;
            cursor: pointer; transition: 0.25s;
        }
        .main-article:hover { border-color: var(--accent-cyan); transform: translateY(-4px); }

        .banner-graphic {
            height: 220px; background: linear-gradient(135deg, #0f172a, #0e7490);
            display: flex; align-items: center; justify-content: center;
            font-size: 56px; position: relative;
        }
        .main-article-body { padding: 24px; }
        .tags { display: flex; gap: 8px; margin-bottom: 12px; flex-wrap: wrap; }
        .tag {
            background: rgba(0, 242, 254, 0.12); color: var(--accent-cyan);
            border: 1px solid rgba(0, 242, 254, 0.3);
            font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;
        }
        .main-article h2 { font-size: 22px; margin-bottom: 10px; line-height: 1.3; }
        .main-article p { color: var(--text-sub); font-size: 14px; line-height: 1.6; }

        /* SIDE LIST KANAN */
        .side-list { display: flex; flex-direction: column; gap: 14px; }
        .side-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 14px; padding: 14px; display: flex; align-items: center; gap: 14px;
            cursor: pointer; transition: 0.25s; box-shadow: var(--shadow);
        }
        .side-card:hover { border-color: var(--accent-cyan); transform: translateX(4px); }
        .side-thumb {
            width: 64px; height: 64px; border-radius: 10px; flex-shrink: 0;
            background: rgba(0, 242, 254, 0.1); display: flex; align-items: center;
            justify-content: center; font-size: 26px;
        }
        .side-card h4 { font-size: 14px; margin-bottom: 6px; line-height: 1.3; }

        /* ARTIKEL TERBARU GRID */
        .section-heading {
            text-align: center; font-size: 24px; font-weight: 800;
            letter-spacing: 1px; margin-bottom: 28px;
        }
        .section-heading span { color: var(--accent-cyan); }

        .articles-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 22px;
        }
        .article-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 14px; padding: 22px; cursor: pointer; transition: 0.25s;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .article-card:hover { border-color: var(--accent-cyan); transform: translateY(-4px); }
        .article-card h3 { font-size: 17px; margin: 10px 0; line-height: 1.4; }
        .article-card p { color: var(--text-sub); font-size: 13px; line-height: 1.6; margin-bottom: 16px; }
        .read-more { color: var(--accent-cyan); font-size: 13px; font-weight: 700; }

        /* MODAL BACA ARTIKEL */
        .modal {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.75);
            z-index: 999; align-items: center; justify-content: center; padding: 20px;
        }
        .modal-content {
            background: var(--card-bg); border: 1px solid var(--accent-cyan);
            border-radius: 16px; max-width: 650px; width: 100%; padding: 30px;
            max-height: 85vh; overflow-y: auto; position: relative;
        }
        .close-btn {
            position: absolute; top: 18px; right: 20px; font-size: 24px;
            cursor: pointer; color: var(--text-sub); font-weight: bold;
        }
        .modal-content h2 { font-size: 22px; margin: 12px 0 16px; color: var(--accent-cyan); }
        .modal-body p { color: var(--text-main); font-size: 14.5px; line-height: 1.75; margin-bottom: 14px; }
        .modal-cta {
            display: inline-block; margin-top: 10px; background: var(--accent-cyan);
            color: #0b0f19; padding: 11px 22px; border-radius: 8px;
            text-decoration: none; font-weight: 800; font-size: 13px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">⚡ Adha <span>Store App</span></a>
        <ul class="nav-links">
            <li><a href="index.php">HOME</a></li>
            <li><a href="index.php#katalog">KATALOG</a></li>
            <li><a href="artikel.php" class="active">ARTIKEL</a></li>
            <li><a href="index.php#faq">FAQ</a></li>
        </ul>
        <div class="user-info">
            <button class="theme-toggle" onclick="toggleTheme()" id="themeBtn">🌙 Mode Malam</button>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="font-size: 13px;">Halo, <b><?= htmlspecialchars($_SESSION['username']); ?></b></span>
            <?php else: ?>
                <a href="login.php" class="btn-masuk">MASUK</a>
                <a href="register.php" class="btn-daftar">DAFTAR</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <!-- SEARCH BAR -->
        <input type="text" id="searchArtikel" class="search-article" placeholder="🔍 Cari artikel manfaat aplikasi (misal: Canva, ChatGPT, Spotify)..." onkeyup="cariArtikel()">

        <!-- FEATURED SECTION -->
        <div class="featured-grid">
            <!-- Artikel Utama Kiri -->
            <div class="main-article searchable" onclick="bukaModal(0)">
                <div class="banner-graphic">🎨✨</div>
                <div class="main-article-body">
                    <div class="tags">
                        <span class="tag">PRODUKTIVITAS</span>
                        <span class="tag">PELAJAR & MAHASISWA</span>
                    </div>
                    <h2>Kenapa Mahasiswa Wajib Pakai Canva Pro untuk Tugas & Presentasi?</h2>
                    <p>Hemat waktu ngerjain PPT, poster, dan laporan kuliah dengan ribuan template premium, Magic Resize otomatis, dan hapus background sekali klik...</p>
                </div>
            </div>

            <!-- Daftar Artikel Samping Kanan -->
            <div class="side-list">
                <div class="side-card searchable" onclick="bukaModal(1)">
                    <div class="side-thumb">🤖</div>
                    <div>
                        <h4>Apa Keuntungan ChatGPT Plus & Gemini AI untuk Kuliah?</h4>
                        <span class="tag">ARTIFICIAL INTELLIGENCE</span>
                    </div>
                </div>

                <div class="side-card searchable" onclick="bukaModal(2)">
                    <div class="side-thumb">🎵</div>
                    <div>
                        <h4>Manfaat Spotify & YouTube Premium Tanpa Iklan Saat Belajar</h4>
                        <span class="tag">HIBURAN & FOKUS</span>
                    </div>
                </div>

                <div class="side-card searchable" onclick="bukaModal(3)">
                    <div class="side-thumb">🛡️</div>
                    <div>
                        <h4>Bedanya Akun Sharing vs Private: Mana yang Cocok Buat Kamu?</h4>
                        <span class="tag">PANDUAN BELI</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ARTIKEL TERBARU -->
        <h2 class="section-heading">ARTIKEL <span>EDUKASI</span></h2>
        <div class="articles-grid">
            <div class="article-card searchable" onclick="bukaModal(0)">
                <div>
                    <span class="tag">DESAIN</span>
                    <h3>5 Fitur Rahasia Canva Pro yang Bikin Desain Terlihat Profesional</h3>
                    <p>Mulai dari Brand Kit, Magic Eraser, hingga akses jutaan elemen tanpa watermark yang bikin tugas visual kamu makin menonjol.</p>
                </div>
                <span class="read-more">Baca Selengkapnya →</span>
            </div>

            <div class="article-card searchable" onclick="bukaModal(1)">
                <div>
                    <span class="tag">AI TOOLS</span>
                    <h3>Cara Memaksimalkan AI untuk Bantu Coding & Riset Jurnal</h3>
                    <p>Pahami cara memanfaatkan asisten AI premium untuk debugging kode, merangkum materi kuliah, hingga menyusun kerangka penulisan.</p>
                </div>
                <span class="read-more">Baca Selengkapnya →</span>
            </div>

            <div class="article-card searchable" onclick="bukaModal(3)">
                <div>
                    <span class="tag">TIPS AMAN</span>
                    <h3>Tips Menjaga Akun Aplikasi Premium Tetap Awet & Bergaransi</h3>
                    <p>Hal-hal yang boleh dan tidak boleh dilakukan setelah menerima akun dari admin agar masa langganan berjalan lancar sampai habis.</p>
                </div>
                <span class="read-more">Baca Selengkapnya →</span>
            </div>
        </div>
    </div>

    <!-- POP-UP MODAL BACA ARTIKEL -->
    <div class="modal" id="articleModal" onclick="tutupModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="close-btn" onclick="document.getElementById('articleModal').style.display='none'">&times;</span>
            <span class="tag" id="modalTag">KATEGORI</span>
            <h2 id="modalTitle">Judul Artikel</h2>
            <div class="modal-body" id="modalBody"></div>
            <a href="index.php#katalog" class="modal-cta">Lihat Paket di Katalog →</a>
        </div>
    </div>

    <script>
        const dataArtikel = [
            {
                tag: "PRODUKTIVITAS & DESAIN",
                judul: "Kenapa Mahasiswa Wajib Pakai Canva Pro untuk Tugas & Presentasi?",
                isi: `<p>Bagi pelajar dan mahasiswa, tampilan presentasi (PPT), infografis, dan poster sangat memengaruhi nilai tugas. Dengan <b>Canva Pro</b>, kamu tidak perlu lagi pusing mendesain dari nol.</p>
                      <p><b>Keuntungan utama yang kamu dapatkan:</b><br>
                      1. <b>Hapus Background Sekali Klik:</b> Sangat berguna untuk merapikan foto profil atau aset gambar tugas.<br>
                      2. <b>Akses 100+ Juta Foto & Elemen Pro:</b> Tidak ada lagi watermark garis-garis yang mengganggu.<br>
                      3. <b>Magic Resize:</b> Ubah ukuran desain dari slide presentasi ke poster Instagram secara otomatis.</p>
                      <p>Di Adha Store, tersedia paket khusus Pelajar/Mahasiswa dengan harga super hemat!</p>`
            },
            {
                tag: "ARTIFICIAL INTELLIGENCE",
                judul: "Apa Keuntungan ChatGPT Plus & Gemini AI untuk Kuliah?",
                isi: `<p>Asisten AI versi premium jauh lebih cepat, cerdas, dan mampu membaca file dokumen (PDF, Excel, maupun gambar) secara langsung dibanding versi gratis.</p>
                      <p><b>Manfaat untuk aktivitas harian & kuliah:</b><br>
                      1. <b>Membantu Debugging Coding:</b> Menjelaskan letak error program dan memberikan solusi terstruktur.<br>
                      2. <b>Analisis File PDF & Jurnal:</b> Upload file jurnal panjang, lalu minta AI merangkum poin-poin pentingnya dalam hitungan detik.<br>
                      3. <b>Akses Tanpa Antre:</b> Tetap lancar digunakan bahkan di jam sibuk.</p>`
            },
            {
                tag: "HIBURAN & FOKUS",
                judul: "Manfaat Spotify & YouTube Premium Tanpa Iklan Saat Belajar",
                isi: `<p>Mendengarkan musik instrumental atau menonton video tutorial di YouTube sering kali terganggu oleh iklan yang muncul tiba-tiba di tengah konsentrasi.</p>
                      <p><b>Keunggulan berlangganan via Adha Store:</b><br>
                      1. <b>Bebas Iklan 100%:</b> Nonton tutorial kuliah atau dengerin playlist fokus tanpa jeda iklan.<br>
                      2. <b>Putar di Latar Belakang (Background Play):</b> Tetap bisa mendengarkan audio YouTube meski layar HP terkunci.<br>
                      3. <b>Download Offline:</b> Hemat kuota saat sedang di perjalanan atau di kampus.</p>`
            },
            {
                tag: "PANDUAN & GARANSI",
                judul: "Bedanya Akun Sharing vs Private & Tips Biar Awet",
                isi: `<p>Sebelum membeli, pastikan kamu memilih tipe akun yang sesuai dengan kebutuhan:</p>
                      <p>• <b>Akun Sharing:</b> Harga jauh lebih murah karena digunakan bersama pengguna lain sesuai profil masing-masing. Dilarang mengubah email atau password akun.<br>
                      • <b>Akun Private:</b> Akun khusus milik kamu sendiri (bisa pakai email pribadi atau email dari admin), lebih leluasa dan bebas atur profil.</p>
                      <p>Semua pembelian di Adha Store dilindungi <b>garansi penuh</b> selama mengikuti aturan penggunaan tersebut.</p>`
            }
        ];

        function bukaModal(index) {
            document.getElementById('modalTag').innerText = dataArtikel[index].tag;
            document.getElementById('modalTitle').innerText = dataArtikel[index].judul;
            document.getElementById('modalBody').innerHTML = dataArtikel[index].isi;
            document.getElementById('articleModal').style.display = 'flex';
        }

        function tutupModal(e) {
            if (e.target.id === 'articleModal') {
                document.getElementById('articleModal').style.display = 'none';
            }
        }

        function cariArtikel() {
            const input = document.getElementById('searchArtikel').value.toLowerCase();
            const items = document.getElementsByClassName('searchable');
            for (let i = 0; i < items.length; i++) {
                const teks = items[i].innerText.toLowerCase();
                items[i].style.display = teks.includes(input) ? "" : "none";
            }
        }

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

        window.onload = function() {
            if (localStorage.getItem('theme') === 'light') {
                document.body.classList.add('light-mode');
                document.getElementById('themeBtn').innerHTML = '☀️ Mode Siang';
            }
        };
    </script>
</body>
</html>