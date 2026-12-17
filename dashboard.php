<?php
require_once "koneksi.php";
if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}
$nama = htmlspecialchars($_SESSION["nama"] ?? "Pengguna", ENT_QUOTES, "UTF-8");
$role = htmlspecialchars($_SESSION["role"] ?? "-", ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - Kecamatan Kramatmulya</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
<aside class="sidebar">
    <div class="sidebar-brand">
        <img src = "logo.jpg" class="iconSmall" >
        <div><strong>KECAMATAN</strong><span>KRAMATMULYA</span></div>
    </div>
    <p class="menu-caption">MENU UTAMA</p>
    <a class="active" href="dashboard.php">Beranda</a>
    <a href="surat_masuk.php">Surat Masuk</a>
    <a href="surat_keluar.php">Surat Keluar</a>
    <a href="disposisi_surat.php">Disposisi Surat</a>
    <a href="kelola_surat.php">Kelola Surat</a>
    <?php if (strtolower($role) === "kasubag"): ?>
        <a href="laporan_surat.php">Laporan Surat</a>
    <?php endif; ?>
    <a class="logout-link" href="logout.php">Keluar</a>
</aside>
<main class="dashboard-main">
    <header class="topbar">
        <div><p class="eyebrow">SISTEM INFORMASI ADMINISTRASI SURAT</p><h1>Dashboard</h1></div>
        <div class="user-chip"><span class="user-avatar">U</span><span><strong><?php echo $nama; ?></strong><small><?php echo $role; ?></small></span></div>
    </header>
    <section class="welcome-panel">
        <p class="eyebrow">BERANDA</p>
        <h2>Selamat datang, <?php echo $nama; ?>.</h2>
        <p>Anda berhasil masuk ke Sistem Informasi Administrasi Surat Kecamatan Kramatmulya.</p>
        <div class="role-label">Jabatan: <?php echo $role; ?></div>
    </section>
    <section class="info-grid">
        <a href="surat_masuk.php" class="info-card"><img src = "SM.png" class="iconSM" ><h3>Surat Masuk</h3><p>Pengelolaan data surat masuk.</p></a>
        <a href="surat_keluar.php" class="info-card"><img src = "SK.jpeg" class="iconSK" ><h3>Surat Keluar</h3><p>Pengelolaan data surat keluar.</p></a>
        <a href="disposisi_surat.php" class="info-card"><img src = "DS.jpeg" class="iconDS" ><h3>Disposisi Surat</h3><p>Pencatatan disposisi surat.</p></a>
        <a href="kelola_surat.php" class="info-card"><img src = "KS.jpg" class="iconKS" ><h3>Kelola Surat</h3><p>Pengelolaan data arsip surat.</p></a>
    </section>
</main>
</body>
</html>