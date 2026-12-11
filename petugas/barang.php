<?php
require_once __DIR__ . '/../config/app.php';
require_role(['petugas']);

$pageTitle = 'Data barang';
$activePage = 'barang';
$search = trim($_GET['cari'] ?? '');
if ($search !== '') {
    $stmt = mysqli_prepare($conn, 'SELECT b.*, k.nama_kategori FROM barang b JOIN kategori k USING(id_kategori) WHERE b.kode_barang LIKE ? OR b.nama_barang LIKE ? ORDER BY b.nama_barang');
    $pattern = "%$search%";
    mysqli_stmt_bind_param($stmt, 'ss', $pattern, $pattern);
    mysqli_stmt_execute($stmt);
    $items = mysqli_stmt_get_result($stmt);
} else {
    $items = mysqli_query($conn, 'SELECT b.*, k.nama_kategori FROM barang b JOIN kategori k USING(id_kategori) ORDER BY b.nama_barang');
}
require __DIR__ . '/../partials/header.php';
?>
<section class="content-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h5>Daftar barang</h5><p class="section-subtitle mb-0">Lihat katalog inventaris dan stok tersedia.</p></div>
        <div class="d-flex gap-2">
            <form class="d-flex gap-2" method="get"><input class="form-control" name="cari" value="<?= e($search) ?>" placeholder="Cari barang"><button class="btn btn-outline-dark">Cari</button></form>
            <a class="btn btn-dark text-nowrap" href="../admin/barcode_barang.php">Cetak barcode stok</a>
        </div>
    </div>
    <div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Kode / Barang</th><th>Kategori</th><th>Stok</th><th>Barcode</th><th>Kondisi</th></tr></thead>
        <tbody><?php $count = 0; while ($row = mysqli_fetch_assoc($items)): $count++; ?>
            <tr><td><b><?= e($row['kode_barang']) ?></b><div><?= e($row['nama_barang']) ?></div></td><td><?= e($row['nama_kategori']) ?></td><td><?= (int) $row['stok'] ?></td><td><code><?= e($row['barcode'] ?: $row['kode_barang']) ?></code></td><td><?= e(ucfirst($row['kondisi'])) ?></td></tr>
        <?php endwhile; if (!$count): ?><tr><td colspan="5" class="empty-state">Barang tidak ditemukan.</td></tr><?php endif; ?></tbody>
    </table></div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
