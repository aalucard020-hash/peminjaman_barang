<?php
require_once __DIR__ . '/../config/app.php';
require_role(['admin']);

$pageTitle = 'Laporan peminjaman';
$activePage = 'laporan';
$from = trim($_GET['dari'] ?? '');
$to = trim($_GET['sampai'] ?? '');
$status = trim($_GET['status'] ?? '');
$validDate = static function (string $value): bool {
    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
};
if ($from !== '' && !$validDate($from)) $from = '';
if ($to !== '' && !$validDate($to)) $to = '';
$allowedStatuses = ['menunggu', 'disetujui', 'ditolak', 'dikembalikan'];
if (!in_array($status, $allowedStatuses, true)) $status = '';

$conditions = [];
if ($from !== '') $conditions[] = "DATE(p.tgl_pengajuan) >= '" . mysqli_real_escape_string($conn, $from) . "'";
if ($to !== '') $conditions[] = "DATE(p.tgl_pengajuan) <= '" . mysqli_real_escape_string($conn, $to) . "'";
if ($status !== '') $conditions[] = "p.status = '" . mysqli_real_escape_string($conn, $status) . "'";
$where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
$sql = "SELECT p.id_peminjaman,p.tgl_pengajuan,p.tgl_pinjam,p.tgl_kembali_rencana,p.jumlah,p.status,u.nama_lengkap,b.kode_barang,b.nama_barang,g.tgl_kembali,g.kondisi_kembali,g.denda FROM peminjaman p JOIN users u ON u.id_user=p.id_user JOIN barang b ON b.id_barang=p.id_barang LEFT JOIN pengembalian g ON g.id_peminjaman=p.id_peminjaman$where ORDER BY p.tgl_pengajuan DESC";
$rows = mysqli_query($conn, $sql);
if (!$rows) die('Laporan tidak dapat dimuat.');
$count = mysqli_num_rows($rows);
$totalUnits = 0;
$totalFine = 0;
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<section class="content-card mb-4 report-filters">
    <form method="get" class="row g-3 align-items-end">
        <div class="col-sm-6 col-lg-3"><label class="form-label" for="dari">Dari tanggal pengajuan</label><input class="form-control" type="date" id="dari" name="dari" value="<?= e($from) ?>"></div>
        <div class="col-sm-6 col-lg-3"><label class="form-label" for="sampai">Sampai tanggal</label><input class="form-control" type="date" id="sampai" name="sampai" value="<?= e($to) ?>"></div>
        <div class="col-sm-6 col-lg-3"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">Semua status</option><?php foreach ($allowedStatuses as $option): ?><option value="<?= e($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= e(ucfirst($option)) ?></option><?php endforeach; ?></select></div>
        <div class="col-sm-6 col-lg-3 d-flex gap-2"><button class="btn btn-dark flex-grow-1">Tampilkan</button><button class="btn btn-outline-dark text-nowrap" type="button" onclick="window.print()">Cetak / Simpan PDF</button></div>
    </form>
</section>
<section class="content-card report-content">
    <div class="d-flex justify-content-between align-items-start mb-3"><div><h5 class="mb-1">Laporan peminjaman barang</h5><p class="section-subtitle mb-0">SMK PGRI 2 Ponorogo · Dicetak <?= e(date('d-m-Y H:i')) ?></p></div></div>
    <div class="row g-3 mb-4 report-summary"><div class="col-6 col-md-4"><div class="stat-card"><div class="stat-label">Jumlah transaksi</div><div class="stat-number"><?= $count ?></div></div></div><div class="col-6 col-md-4"><div class="stat-card"><div class="stat-label">Total unit diajukan</div><div class="stat-number"><?php while ($summary = mysqli_fetch_assoc($rows)) $totalUnits += (int) $summary['jumlah']; mysqli_data_seek($rows, 0); echo $totalUnits; ?></div></div></div><div class="col-12 col-md-4"><div class="stat-card"><div class="stat-label">Total denda tercatat</div><div class="stat-number" style="font-size:20px">Rp <?= number_format((float) (mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(g.denda),0) total FROM peminjaman p LEFT JOIN pengembalian g ON g.id_peminjaman=p.id_peminjaman$where"))['total'] ?? 0), 0, ',', '.') ?></div></div></div></div>
    <div class="table-responsive"><table class="table table-sm table-hover align-middle"><thead><tr><th>No.</th><th>Peminjam</th><th>Barang</th><th>Jumlah</th><th>Pengajuan</th><th>Periode pinjam</th><th>Status</th><th>Pengembalian</th><th>Denda</th></tr></thead><tbody><?php $number = 0; while ($row = mysqli_fetch_assoc($rows)): $number++; ?><tr><td><?= $number ?></td><td><?= e($row['nama_lengkap']) ?></td><td><b><?= e($row['kode_barang']) ?></b><div><?= e($row['nama_barang']) ?></div></td><td><?= (int) $row['jumlah'] ?></td><td><?= e($row['tgl_pengajuan']) ?></td><td><?= e($row['tgl_pinjam']) ?><br>— <?= e($row['tgl_kembali_rencana']) ?></td><td><?= e(ucfirst($row['status'])) ?></td><td><?= e($row['tgl_kembali'] ?? '—') ?><?= $row['kondisi_kembali'] ? '<br>' . e($row['kondisi_kembali']) : '' ?></td><td>Rp <?= number_format((float) ($row['denda'] ?? 0), 0, ',', '.') ?></td></tr><?php endwhile; if (!$number): ?><tr><td colspan="9" class="text-center text-secondary py-4">Tidak ada transaksi pada filter ini.</td></tr><?php endif; ?></tbody></table></div>
</section>
<style>@media print{.sidebar,.topbar,.report-filters,.sidebar-bottom{display:none!important}.main-content{margin:0!important;padding:0!important}.page-content{padding:0!important}.content-card{box-shadow:none!important;border:0!important;padding:0!important}.report-summary .stat-card{border:1px solid #ccc;break-inside:avoid}body{background:#fff!important;font-size:10px}.table{font-size:9px}.table th,.table td{padding:4px!important}}</style>
<?php require __DIR__ . '/../partials/footer.php'; ?>
