<?php
session_start();
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_produk = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id_produk");
$produk = mysqli_fetch_assoc($res);

if (!$produk || $produk['stok'] <= 0) {
    echo "<script>alert('Produk tidak ditemukan atau stok habis!'); window.location='index.php';</script>";
    exit;
}

if (isset($_POST['buat_pesanan'])) {
    $nama_pembeli = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $metode_bayar = mysqli_real_escape_string($conn, $_POST['metode_bayar']);
    $user_id      = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : "NULL";
    $kode_order   = "INV-" . strtoupper(substr(uniqid(), -5));
    $nama_produk  = mysqli_real_escape_string($conn, $produk['nama_app'] . " (" . $produk['varian'] . ")");
    $total_harga  = (int)$produk['harga'];

    // Simpan ke tabel orders & kurangi stok produk
    mysqli_query($conn, "INSERT INTO orders (kode_order, user_id, nama_pembeli, produk_id, nama_produk, total_harga, metode_bayar) 
                         VALUES ('$kode_order', $user_id, '$nama_pembeli', $id_produk, '$nama_produk', $total_harga, '$metode_bayar')");
    mysqli_query($conn, "UPDATE produk SET stok = stok - 1 WHERE id = $id_produk");

    $pesan_wa = "Halo Admin Adha Store, saya sudah buat pesanan:\n"
              . "• No. Invoice: *$kode_order*\n"
              . "• Nama: $nama_pembeli\n"
              . "• Aplikasi: $nama_produk (" . $produk['tipe_paket'] . ")\n"
              . "• Total: Rp " . number_format($total_harga, 0, ',', '.') . "\n"
              . "• Metode Bayar: *$metode_bayar*\n"
              . "Mohon diproses ya min!";

    header("Location: https://wa.me/6281384673217?text=" . urlencode($pesan_wa));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Adha Store App</title>
    <style>
        body { background: #0b0f19; color: #f8fafc; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .box { background: #161b22; border: 1px solid #30363d; border-radius: 16px; padding: 28px; width: 100%; max-width: 420px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { color: #00f2fe; margin-bottom: 18px; font-size: 22px; }
        .detail { background: #0d1117; border: 1px solid #30363d; padding: 14px; border-radius: 10px; margin-bottom: 18px; font-size: 13.5px; line-height: 1.7; }
        label { display: block; font-size: 12.5px; color: #94a3b8; margin-bottom: 6px; font-weight: 600; }
        input, select { width: 100%; padding: 11px; margin-bottom: 14px; border-radius: 8px; border: 1px solid #30363d; background: #0d1117; color: #fff; box-sizing: border-box; }
        .btn-order { width: 100%; padding: 12px; background: #25d366; color: #fff; border: none; border-radius: 8px; font-weight: 800; font-size: 14px; cursor: pointer; }
        .btn-back { display: block; text-align: center; margin-top: 14px; color: #94a3b8; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🧾 Konfirmasi Pesanan</h2>
        <div class="detail">
            <div>Aplikasi: <b><?= htmlspecialchars($produk['nama_app']); ?></b></div>
            <div>Varian: <b><?= htmlspecialchars($produk['varian']); ?></b></div>
            <div>Kategori: <b><?= htmlspecialchars($produk['tipe_paket']); ?></b></div>
            <div>Total Bayar: <b style="color:#00f2fe; font-size:16px;">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></b></div>
        </div>

        <form method="POST">
            <label>Nama Lengkap / Username</label>
            <input type="text" name="nama_pembeli" value="<?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>" placeholder="Masukkan nama kamu" required>

            <label>Metode Pembayaran</label>
            <select name="metode_bayar" required>
                <option value="QRIS">📱 QRIS (Semua E-Wallet & M-Banking)</option>
                <option value="Bank Mandiri">🏦 Transfer Bank Mandiri</option>
            </select>

            <button type="submit" name="buat_pesanan" class="btn-order">Buat Pesanan & Lanjut WA →</button>
        </form>
        <a href="index.php#katalog" class="btn-back">← Batal & Kembali ke Katalog</a>
    </div>
</body>
</html>