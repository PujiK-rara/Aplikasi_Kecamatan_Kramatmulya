<?php
require_once "koneksi.php";
if (!isset($_SESSION["id_user"])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan Surat</title><link rel="stylesheet" href="style.css"></head>
<body class="dashboard-body">
<aside class="sidebar"><div class="sidebar-brand"><img src = "logo.jpg" class="iconSmall" ><div><strong>KECAMATAN</strong><span>KRAMATMULYA</span></div></div>
<p class="menu-caption">MENU UTAMA</p>
<a href="dashboard.php">Beranda</a><a href="surat_masuk.php">Surat Masuk</a><a href="surat_keluar.php">Surat Keluar</a>
<a href="disposisi_surat.php">Disposisi Surat</a><a href="kelola_surat.php">Kelola Surat</a><a class="active" href="laporan_surat.php">Laporan Surat</a><a class="logout-link" href="logout.php">Keluar</a></aside>
<main class="dashboard-main"><header class="topbar"><div><p class="eyebrow">SISTEM INFORMASI ADMINISTRASI SURAT</p><h1>Laporan Surat</h1></div></header>
<section class="crud-panel"><h2>Menu Laporan</h2><p>Halaman laporan akan dikembangkan setelah format laporan yang dibutuhkan ditentukan.</p><a class="secondary-button" href="dashboard.php">Kembali ke Dashboard</a></section></main>
</body></html>