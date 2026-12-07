<?php
require_once __DIR__ . '/../config/app.php';
require_role(['admin']);
$pageTitle = 'Dashboard'; $activePage = 'dashboard';
$metrics = [];
$queries = [
    'Jenis barang' => "SELECT COUNT(*) n FROM barang",
    'Total stok tersedia' => "SELECT COALESCE(SUM(stok),0) n FROM barang",
    'Menunggu persetujuan' => "SELECT COUNT(*) n FROM peminjaman WHERE status='menunggu'",
    'Sedang dipinjam' => "SELECT COUNT(*) n FROM peminjaman WHERE status='disetujui'",
];
foreach ($queries as $label => $sql) { $res = mysqli_query($conn, $sql); $metrics[$label] = $res ? (int) mysqli_fetch_assoc($res)['n'] : 0; }
$recent = mysqli_query($conn, "SELECT p.id_peminjaman,p.jumlah,p.tgl_pinjam,p.tgl_kembali_rencana,p.status,u.nama_lengkap,b.nama_barang FROM peminjaman p JOIN users u ON p.id_user=u.id_user JOIN barang b ON p.id_barang=b.id_barang ORDER BY p.tgl_pengajuan DESC LIMIT 6");
require __DIR__ . '/../partials/header.php';
?>
<section class="welcome-card mb-4"><h2>Halo, <?= e($currentUser['nama_lengkap']) ?> 👋</h2><p>Ringkasan inventaris dan aktivitas peminjaman sekolah hari ini.</p></section>
<div class="row g-3 mb-4"><?php foreach ($metrics as $label => $value): ?><div class="col-6 col-xl-3"><div class="stat-card"><div class="d-flex justify-content-between align-items-center"><span class="stat-label"><?= e($label) ?></span><span class="stat-icon">◈</span></div><div class="stat-number"><?= $value ?></div></div></div><?php endforeach; ?></div>
<section class="content-card"><div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h5>Aktivitas peminjaman terbaru</h5><div class="section-subtitle">Pembaruan pengajuan dan transaksi aset</div></div><a class="btn btn-dark" href="peminjaman.php">Kelola peminjaman</a></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Peminjam</th><th>Barang</th><th>Jumlah</th><th>Tanggal</th><th>Status</th></tr></thead><tbody><?php if ($recent): while ($row = mysqli_fetch_assoc($recent)): ?><tr><td><?= e($row['nama_lengkap']) ?></td><td><?= e($row['nama_barang']) ?></td><td><?= (int)$row['jumlah'] ?></td><td><?= e($row['tgl_pinjam']) ?> – <?= e($row['tgl_kembali_rencana']) ?></td><td><span class="badge rounded-pill text-bg-<?= $row['status']==='disetujui'?'success':($row['status']==='menunggu'?'warning':($row['status']==='ditolak'?'danger':'secondary')) ?>"><?= e(ucfirst($row['status'])) ?></span></td></tr><?php endwhile; else: ?><tr><td colspan="5" class="empty-state">Belum ada transaksi.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
