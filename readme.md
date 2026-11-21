# ⚡ Adha Store App — Portal Katalog & Manajemen Aplikasi Premium

**Adha Store App** adalah aplikasi web berbasis **PHP Native** dan **MySQL** yang dirancang sebagai portal layanan digital untuk katalog dan pengelolaan paket aplikasi premium (seperti Canva Pro, ChatGPT Plus, Gemini AI, Spotify, dan YouTube Premium) dengan kategori khusus untuk **Pelajar/Mahasiswa** maupun **Umum**.

Proyek ini dibangun dengan fokus pada antarmuka modern bertema *Cyber/Space Dark Mode*, manipulasi DOM interaktif, serta sistem autentikasi dan manajemen produk berbasis peran (*Role-Based Access Control*).

---

## ✨ Fitur Utama

### 🛍️ Halaman Pengunjung & Katalog (`index.php` & `artikel.php`)
* **Katalog Dinamis & Filter Kategori:** Menampilkan daftar aplikasi beserta varian, status ketersediaan stok secara *real-time*, dan filter cepat antara **Semua Paket**, **Paket Pelajar/Mahasiswa**, dan **Paket Umum**.
* **Live Search (DOM Manipulation):** Pencarian instan berdasarkan nama aplikasi atau varian paket tanpa perlu *reload* halaman.
* **Dark & Light Mode Toggle:** Pergantian tema malam dan siang secara dinamis menggunakan JavaScript DOM dan `localStorage`.
* **Interactive Space Visuals:** Latar belakang partikel cahaya interaktif berbasis HTML5 `<canvas>` yang merespons pergerakan kursor serta ilustrasi vektor SVG animasi.
* **Integrasi Order WhatsApp:** Tombol pemesanan langsung yang otomatis menyusun format pesan order sesuai aplikasi dan kategori pilihan pengguna.
* **Halaman Artikel Edukasi (`artikel.php`):** Portal artikel tips produktivitas dan panduan penggunaan aplikasi premium lengkap dengan fitur pencarian.

### 🔐 Autentikasi, Session & Cookies (`login.php`, `register.php`, `logout.php`)
* **Sistem Registrasi & Login Aman:** Menggunakan *password hashing* (`password_hash` & `password_verify`) serta proteksi *SQL Injection* (`mysqli_real_escape_string`).
* **Session Management:** Menjaga status login pengguna di seluruh halaman aplikasi.
* **Cookie Persistence:** Menyimpan riwayat username login terakhir selama 7 hari (`setcookie`) untuk menampilkan sapaan dan mengisi otomatis kolom username pada kunjungan berikutnya.

### ⚙️ Dashboard Admin & RBAC (`admin.php`)
* **Role-Based Access Control (RBAC):** Menu **⚙️ Kelola Produk** dan akses ke halaman `admin.php` hanya terbuka untuk akun dengan hak akses `admin`. Pengguna biasa (*user*) yang mencoba mengakses URL admin secara langsung akan otomatis dialihkan.
* **Full CRUD Produk:** Admin dapat menambah aplikasi baru (**Create**), melihat daftar inventaris (**Read**), memperbarui harga, varian, kategori, maupun stok (**Update**), serta menghapus produk (**Delete**) langsung ke database MySQL.

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP Native (PHP 8.x)
* **Database:** MySQL / MariaDB (`mysqli`)
* **Frontend:** HTML5, CSS3 (CSS Variables, Flexbox, Grid, Keyframe Animations), Vanilla JavaScript (ES6+, HTML5 Canvas API, DOM API)
* **Server Lokal:** XAMPP (Apache & phpMyAdmin)

---

## 📂 Struktur Direktori

```text
Adha_Store/
├── admin.php              # Dashboard CRUD & proteksi Role-Based Access Control (RBAC)
├── artikel.php            # Halaman artikel & edukasi aplikasi
├── database.sql           # Dump struktur & data awal database MySQL
├── index.php              # Halaman utama, hero, katalog produk, FAQ, & animasi Canvas
├── koneksi.php            # Konfigurasi koneksi ke database MySQL
├── login.php              # Halaman login dengan Session & Cookies
├── logout.php             # Skrip penghancur session (logout)
├── register.php           # Halaman pendaftaran akun baru
├── Logo ADHA STORE.png    # Aset logo aplikasi
└── README.md              # Dokumentasi proyek
```

---

## 🚀 Cara Menjalankan di Lokal (XAMPP)

1. **Clone atau Download Repository**
   ```bash
   git clone https://github.com/username-kamu/Adha-Store-App.git
   ```
   Pindahkan folder proyek ke dalam direktori `htdocs` pada instalasi XAMPP Anda (misalnya `C:\xampp\htdocs\Adha_Store` atau `D:\XAMPP\htdocs\Adha_Store`).

2. **Jalankan Apache & MySQL**
   Buka **XAMPP Control Panel**, lalu klik **Start** pada modul **Apache** dan **MySQL**.

3. **Import Database**
   * Buka browser dan akses `http://localhost/phpmyadmin`.
   * Buat database baru dengan nama **`adhastore`**.
   * Pilih database `adhastore`, buka tab **Import**, pilih file `database.sql` dari folder proyek, lalu klik **Go / Import**.

4. **Sesuaikan Koneksi (Opsional)**
   Pastikan pengaturan di `koneksi.php` sesuai dengan konfigurasi lokal Anda:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "adhastore";
   ```

5. **Akses Aplikasi**
   Buka browser dan kunjungi:
   ```text
   http://localhost/Adha_Store/
   ```

---

## 📸 Preview Tampilan

> *Tips: Buat folder `screenshots/` di repository kamu, masukkan hasil tangkapan layar halaman utama dan dashboard admin, lalu tampilkan di sini menggunakan format:*
> ```markdown
> ![Halaman Utama](screenshots/home.png)
> ![Dashboard Admin](screenshots/admin.png)
> ```

---

## 👤 Author

**Adha Japari Munggaran**  
*Informatika — Universitas Jenderal Soedirman*