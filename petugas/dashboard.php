<?php
require_once __DIR__ . '/../config/app.php'; require_role(['petugas']);
$pageTitle='Dashboard petugas';$activePage='dashboard';
$waiting=(int)mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) n FROM peminjaman WHERE status='menunggu'"))['n'];
$borrowed=(int)mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) n FROM peminjaman WHERE status='disetujui'"))['n'];
$returns=(int)mysqli_fetch_assoc(mysqli_query($conn,'SELECT COUNT(*) n FROM pengembalian WHERE tgl_kembali=CURDATE()'))['n'];
require __DIR__ . '/../partials/header.php';
?>
<section class="welcome-card mb-4"><h2>Selamat bertugas, <?=e($currentUser['nama_lengkap'])?>.</h2><p>Kelola persetujuan peminjaman dan pencatatan pengembalian aset.</p></section><div class="row g-3"><div class="col-md-4"><div class="stat-card"><div class="stat-label">Menunggu persetujuan</div><div class="stat-number"><?=$waiting?></div><a href="peminjaman.php" class="btn btn-sm btn-outline-dark mt-3">Tinjau pengajuan</a></div></div><div class="col-md-4"><div class="stat-card"><div class="stat-label">Sedang dipinjam</div><div class="stat-number"><?=$borrowed?></div><a href="pengembalian.php" class="btn btn-sm btn-outline-dark mt-3">Proses pengembalian</a></div></div><div class="col-md-4"><div class="stat-card"><div class="stat-label">Dikembalikan hari ini</div><div class="stat-number"><?=$returns?></div></div></div></div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
