<?php
session_start();
include 'koneksi.php';

// PROTEKSI RBAC: Hanya user dengan username 'admin' atau role 'admin' yang boleh masuk
if (!isset($_SESSION['user_id']) || (isset($_SESSION['role']) && $_SESSION['role'] !== 'admin' && $_SESSION['username'] !== 'admin')) {
    if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
        echo "<script>alert('Akses Ditolak! Halaman ini khusus Admin.'); window.location='index.php';</script>";
        exit;
    }
}

// 1. CREATE (TAMBAH PRODUK)
if (isset($_POST['tambah'])) {
    $nama_app   = mysqli_real_escape_string($conn, $_POST['nama_app']);
    $varian     = mysqli_real_escape_string($conn, $_POST['varian']);
    $tipe_paket = mysqli_real_escape_string($conn, $_POST['tipe_paket']);
    $harga      = (int)$_POST['harga'];
    $stok       = (int)$_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk (nama_app, varian, tipe_paket, harga, stok) VALUES ('$nama_app', '$varian', '$tipe_paket', '$harga', '$stok')");
    header("Location: admin.php?pesan=ditambah");
    exit;
}

// 2. UPDATE (EDIT PRODUK)
if (isset($_POST['update'])) {
    $id         = (int)$_POST['id'];
    $nama_app   = mysqli_real_escape_string($conn, $_POST['nama_app']);
    $varian     = mysqli_real_escape_string($conn, $_POST['varian']);
    $tipe_paket = mysqli_real_escape_string($conn, $_POST['tipe_paket']);
    $harga      = (int)$_POST['harga'];
    $stok       = (int)$_POST['stok'];

    mysqli_query($conn, "UPDATE produk SET nama_app='$nama_app', varian='$varian', tipe_paket='$tipe_paket', harga='$harga', stok='$stok' WHERE id=$id");
    header("Location: admin.php?pesan=diupdate");
    exit;
}

// 3. DELETE (HAPUS PRODUK)
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    header("Location: admin.php?pesan=dihapus");
    exit;
}

// AMBIL DATA UNTUK FORM EDIT JIKA TOMBOL EDIT DIKLIK
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $res_edit = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id_edit");
    $edit_data = mysqli_fetch_assoc($res_edit);
}

// 4. READ (AMBIL SEMUA PRODUK)
$semua_produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin (CRUD) - Adha Store App</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body {
            background: #0b0f19;
            color: #f8fafc;
            min-height: 100vh;
            padding-bottom: 60px;
        }
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 8%; background: #161b22; border-bottom: 1px solid #30363d;
        }
        .logo { font-size: 19px; font-weight: 800; color: #f8fafc; text-decoration: none; }
        .logo span { color: #00f2fe; }
        .nav-right { display: flex; gap: 15px; align-items: center; font-size: 13px; }
        .btn-back {
            background: #0d1117; border: 1px solid #30363d; color: #00f2fe;
            padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 700;
        }
        .container { max-width: 1100px; margin: 35px auto; padding: 0 24px; }
        .alert {
            background: rgba(34, 197, 94, 0.15); border: 1px solid #22c55e;
            color: #4ade80; padding: 12px 18px; border-radius: 10px; margin-bottom: 24px; font-size: 14px;
        }
        .card-box {
            background: #161b22; border: 1px solid #30363d; border-radius: 16px;
            padding: 26px; margin-bottom: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        .card-box h2 { font-size: 20px; margin-bottom: 18px; color: #00f2fe; }
        .form-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px;
        }
        .form-group label { display: block; font-size: 12px; color: #94a3b8; margin-bottom: 6px; font-weight: 600; }
        .form-group input, .form-group select {
            width: 100%; padding: 10px 12px; background: #0d1117; border: 1px solid #30363d;
            border-radius: 8px; color: #f8fafc; font-size: 13.5px;
        }
        .btn-submit {
            margin-top: 18px; background: #00f2fe; color: #0b0f19; border: none;
            padding: 11px 24px; border-radius: 8px; font-weight: 800; font-size: 13.5px; cursor: pointer;
        }
        .btn-cancel {
            margin-top: 18px; margin-left: 8px; background: #30363d; color: #f8fafc;
            padding: 11px 18px; border-radius: 8px; text-decoration: none; font-size: 13.5px; font-weight: 700;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13.5px; }
        th, td { padding: 13px 14px; text-align: left; border-bottom: 1px solid #30363d; }
        th { color: #00f2fe; font-size: 12px; text-transform: uppercase; background: #0d1117; }
        tr:hover { background: rgba(255,255,255,0.02); }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .badge.pelajar { background: #22c55e; color: #fff; }
        .badge.umum { background: #3b82f6; color: #fff; }
        .btn-edit {
            background: #f59e0b; color: #0b0f19; padding: 6px 12px; border-radius: 6px;
            text-decoration: none; font-weight: 700; font-size: 12px; margin-right: 6px;
        }
        .btn-hapus {
            background: #ef4444; color: #fff; padding: 6px 12px; border-radius: 6px;
            text-decoration: none; font-weight: 700; font-size: 12px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">⚡ Adha <span>Store Admin</span></a>
        <div class="nav-right">
            <span>Role: <b style="color:#00f2fe;">ADMIN (RBAC)</b></span>
            <a href="index.php" class="btn-back">← Lihat Toko</a>
            <a href="logout.php" style="color:#ef4444; text-decoration:none; font-weight:bold;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($_GET['pesan'])): ?>
            <div class="alert">✅ Data produk berhasil <b><?= htmlspecialchars($_GET['pesan']); ?></b>!</div>
        <?php endif; ?>

        <!-- FORM TAMBAH / EDIT PRODUK -->
        <div class="card-box">
            <h2><?= $edit_data ? '✏️ Edit Produk: ' . htmlspecialchars($edit_data['nama_app']) : '➕ Tambah Produk Baru'; ?></h2>
            <form method="POST">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id']; ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Aplikasi</label>
                        <input type="text" name="nama_app" placeholder="Contoh: Canva Pro" required value="<?= $edit_data ? htmlspecialchars($edit_data['nama_app']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Varian / Durasi</label>
                        <input type="text" name="varian" placeholder="Contoh: 1 Bulan Private" required value="<?= $edit_data ? htmlspecialchars($edit_data['varian']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Kategori Paket</label>
                        <select name="tipe_paket">
                            <option value="Pelajar" <?= ($edit_data && $edit_data['tipe_paket'] == 'Pelajar') ? 'selected' : ''; ?>>Pelajar / Mahasiswa</option>
                            <option value="Umum" <?= ($edit_data && $edit_data['tipe_paket'] == 'Umum') ? 'selected' : ''; ?>>Umum</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" placeholder="15000" required value="<?= $edit_data ? $edit_data['harga'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Stok Akun</label>
                        <input type="number" name="stok" placeholder="10" required value="<?= $edit_data ? $edit_data['stok'] : '10'; ?>">
                    </div>
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="update" class="btn-submit">💾 Simpan Perubahan</button>
                    <a href="admin.php" class="btn-cancel">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn-submit">➕ Tambahkan ke Katalog</button>
                <?php endif; ?>
            </form>
        </div>

        <!-- TABEL DAFTAR PRODUK (READ, UPDATE, DELETE) -->
        <div class="card-box" style="overflow-x: auto;">
            <h2>📦 Daftar Produk di Katalog</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Aplikasi</th>
                        <th>Varian</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($semua_produk)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= htmlspecialchars($row['nama_app']); ?></b></td>
                            <td><?= htmlspecialchars($row['varian']); ?></td>
                            <td>
                                <span class="badge <?= strtolower($row['tipe_paket']) == 'pelajar' ? 'pelajar' : 'umum'; ?>">
                                    <?= htmlspecialchars($row['tipe_paket']); ?>
                                </span>
                            </td>
                            <td style="color:#00f2fe; font-weight:bold;">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?= isset($row['stok']) ? $row['stok'] : 10; ?> pcs</td>
                            <td>
                                <a href="admin.php?edit=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                                <a href="admin.php?hapus=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin mau hapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>