<?php
require_once __DIR__ . '/../config/app.php';
require_login();
$currentUser = $_SESSION['user'];
$pageTitle = $pageTitle ?? 'Inventaris';
$activePage = $activePage ?? '';
$role = $currentUser['role'];
$links = [
    'admin' => [
        ['dashboard', 'Dashboard', '▦', 'admin/dashboard.php'],
        ['barang', 'Data barang', '▤', 'admin/barang.php'],
        ['barcode', 'Barcode barang', '▥', 'admin/barcode_barang.php'],
        ['laporan', 'Laporan PDF', '▤', 'admin/laporan.php'],
        ['peminjaman', 'Peminjaman', '↗', 'admin/peminjaman.php'],
        ['pengembalian', 'Pengembalian', '↙', 'petugas/pengembalian.php'],
        ['scan', 'Scan barcode', '▥', 'scan/index.php'],
    ],
    'petugas' => [
        ['dashboard', 'Dashboard', '▦', 'petugas/dashboard.php'],
        ['barang', 'Data barang', '▤', 'petugas/barang.php'],
        ['barcode', 'Barcode barang', '#', 'admin/barcode_barang.php'],
        ['peminjaman', 'Peminjaman', '↗', 'petugas/peminjaman.php'],
        ['pengembalian', 'Pengembalian', '↙', 'petugas/pengembalian.php'],
        ['scan', 'Scan barcode', '▥', 'scan/index.php'],
    ],
    'peminjam' => [
        ['dashboard', 'Dashboard', '▦', 'peminjam/dashboard.php'],
        ['ajukan', 'Ajukan peminjaman', '+', 'peminjam/ajukan.php'],
        ['riwayat', 'Riwayat saya', '◷', 'peminjam/riwayat.php'],
        ['scan', 'Scan barcode', '▥', 'scan/index.php'],
    ],
];
$flashMessage = take_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Inventaris Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
</head>
<body class="app-body">
<aside class="sidebar">
    <a class="brand" href="<?= e(app_url(role_home($role))) ?>"><span class="brand-mark">I</span><span><b>Inventaris</b><small>SMK PGRI 2 Ponorogo</small></span></a>
    <div class="nav-caption">MENU UTAMA</div>
    <nav class="side-nav">
        <?php foreach ($links[$role] ?? [] as [$key, $label, $icon, $href]): ?>
            <a class="<?= $activePage === $key ? 'active' : '' ?>" href="<?= e(app_url($href)) ?>" <?= $activePage === $key ? 'aria-current="page"' : '' ?>><span class="nav-icon"><?= e($icon) ?></span><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-bottom">
        <div class="user-chip"><span class="avatar"><?= e(substr($currentUser['nama_lengkap'], 0, 1)) ?></span><span class="user-meta"><b><?= e($currentUser['nama_lengkap']) ?></b><small><?= e(ucfirst($role)) ?></small></span></div>
        <form method="post" action="<?= e(app_url('logout.php')) ?>"><?= csrf_field() ?><button class="logout-link" type="submit">Keluar dari akun</button></form>
    </div>
</aside>
<main class="main-content">
    <header class="topbar"><div><span class="eyebrow">SISTEM INVENTARIS SEKOLAH</span><h1><?= e($pageTitle) ?></h1></div><div class="topbar-user"><span class="online-dot"></span><span><?= e($currentUser['nama_lengkap']) ?></span></div></header>
    <div class="page-content">
        <?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?> alert-dismissible fade show" role="alert"><?= e($flashMessage['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div><?php endif; ?>
