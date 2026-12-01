# ⚡ Adha Store App — Portal Katalog & Manajemen Aplikasi Premium

**Adha Store App** adalah aplikasi web full-stack berbasis **PHP Native** dan **MySQL** yang dirancang sebagai portal layanan digital untuk katalog, pemesanan, dan pengelolaan paket aplikasi premium (seperti Canva Pro, ChatGPT Plus, Gemini AI, Spotify, dan YouTube Premium) dengan segmentasi khusus untuk **Pelajar**, **Mahasiswa**, maupun **Umum**.

Proyek ini dibangun 100% tanpa framework eksternal dengan antarmuka modern bertema *Cyber/Space Dark Mode*, manipulasi DOM interaktif, alur pencatatan invoice otomatis, serta sistem autentikasi dan manajemen produk/pesanan berbasis peran (*Role-Based Access Control*).

---

## ✨ Fitur Utama

### 🛍️ Halaman Pengunjung & Katalog (`index.php` & `artikel.php`)
- **Katalog Dinamis & Filter 3 Kategori:** Menampilkan daftar aplikasi beserta varian, status ketersediaan stok secara *real-time*, dan filter cepat antara **Semua Paket**, **Pelajar**, **Mahasiswa**, dan **Umum**.
- **Badge Status Akun Otomatis:** Menampilkan label kategori pengguna (`Pelajar`, `Mahasiswa`, atau `Umum`) langsung di navbar saat pengguna berhasil login.
- **Live Search (DOM Manipulation):** Pencarian instan berdasarkan nama aplikasi atau varian paket tanpa perlu *reload* halaman.
- **Dark & Light Mode Toggle:** Pergantian tema malam dan siang secara dinamis menggunakan JavaScript DOM dan `localStorage`.
- **Interactive Space Visuals:** Latar belakang partikel cahaya interaktif berbasis HTML5 `<canvas>` yang merespons pergerakan kursor serta ilustrasi vektor SVG animasi.
- **Halaman Artikel Edukasi (`artikel.php`):** Portal artikel tips produktivitas dan panduan penggunaan aplikasi premium lengkap dengan fitur pencarian.

### 🧾 Alur Checkout & Invoice Otomatis (`checkout.php`)
- **Pembuatan Invoice & Pencatatan Database:** Setiap pemesanan melalui tombol **Checkout Sekarang** otomatis membuat kode invoice unik (`INV-XXXXX`), menyimpan rincian transaksi ke tabel `orders`, dan mengurangi stok produk secara *real-time*.
- **Integrasi Pembayaran & Konfirmasi WhatsApp:** Mendukung pilihan metode pembayaran melalui **QRIS** dan **Transfer Bank Mandiri** yang otomatis menyusun format pesan konfirmasi order ke WhatsApp admin beserta nomor invoice.

### 🔐 Autentikasi, Session & Cookies (`login.php`, `register.php`, `logout.php`)
- **Registrasi Multi-Kategori:** Pengguna dapat memilih status akun (**Pelajar**, **Mahasiswa**, atau **Umum**) saat mendaftar.
- **Sistem Login Aman:** Menggunakan *password hashing* (`password_hash` & `password_verify`) serta proteksi *SQL Injection* (`mysqli_real_escape_string`).
- **Session Management:** Menjaga status login dan informasi kategori pengguna di seluruh halaman aplikasi.
- **Cookie Persistence:** Menyimpan riwayat kunjungan terakhir dan username login terakhir selama 7 hari (`setcookie`) untuk menampilkan sapaan serta mengisi otomatis kolom username pada kunjungan berikutnya.

### ⚙️ Dashboard Admin, RBAC & Manajemen Order (`admin.php`)
- **Role-Based Access Control (RBAC):** Menu **⚙️ Kelola Produk** dan akses ke halaman `admin.php` hanya terbuka untuk akun dengan hak akses `admin`. Pengguna biasa (*user*) yang mencoba mengakses URL admin secara langsung akan otomatis dialihkan.
- **Full CRUD Produk:** Admin dapat menambah aplikasi baru (**Create**), melihat daftar inventaris (**Read**), memperbarui harga, varian, kategori 3 segmen, maupun stok (**Update**), serta menghapus produk (**Delete**) langsung ke database MySQL.
- **Manajemen Pesanan Masuk:** Memantau riwayat transaksi pelanggan dari halaman checkout dan memperbarui status pesanan dari *Pending* menjadi *Selesai*.

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP Native (PHP 8.x)
- **Database:** MySQL / MariaDB (`mysqli`)
- **Frontend:** HTML5, CSS3 (CSS Variables, Flexbox, Grid, Keyframe Animations), Vanilla JavaScript (ES6+, HTML5 Canvas API, DOM API)
- **Server Lokal:** XAMPP (Apache & phpMyAdmin)

---

## 📂 Struktur Direktori

```text
Adha_Store/
├── admin.php              # Dashboard CRUD produk, manajemen order & proteksi RBAC
├── artikel.php            # Halaman artikel & edukasi aplikasi
├── checkout.php           # Halaman invoice checkout, pilih QRIS/Mandiri & update stok
├── database.sql           # Dump struktur & data awal database MySQL (users, produk, orders)
├── index.php              # Halaman utama, hero, katalog 3 segmen, FAQ, & animasi Canvas
├── koneksi.example.php    # Template konfigurasi koneksi ke database MySQL untuk repository
├── login.php              # Halaman login dengan Session & Cookies
├── logout.php             # Skrip penghancur session (logout)
├── register.php           # Halaman pendaftaran akun baru dengan pilihan 3 kategori status
├── Logo ADHA STORE.png    # Aset logo aplikasi
├── .gitignore             # Pengecualian file konfigurasi lokal sensitif (koneksi.php)
└── README.md              # Dokumentasi proyek