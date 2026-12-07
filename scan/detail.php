<?php
require_once __DIR__ . '/../config/app.php';
$code = trim($_GET['kode'] ?? '');
$item = null;
$barcodeUnit = null;
if ($code !== '') {
    $stmt = mysqli_prepare($conn, 'SELECT b.kode_barang,b.barcode,b.nama_barang,b.stok,b.kondisi,b.keterangan,k.nama_kategori FROM barang b LEFT JOIN kategori k ON k.id_kategori=b.id_kategori WHERE b.barcode=? OR b.kode_barang=? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'ss', $code, $code);
    mysqli_stmt_execute($stmt);
    $item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$item && preg_match('/^(.+)-U([0-9]{4})$/', $code, $parts)) {
        $stmt = mysqli_prepare($conn, 'SELECT b.kode_barang,b.barcode,b.nama_barang,b.stok,b.kondisi,b.keterangan,k.nama_kategori FROM barang b LEFT JOIN kategori k ON k.id_kategori=b.id_kategori WHERE b.kode_barang=? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $parts[1]);
        mysqli_stmt_execute($stmt);
        $item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($item) $barcodeUnit = $code;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $item ? 'Detail barang' : 'Barang tidak ditemukan' ?> | Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>.detail-wrap{max-width:660px;margin:40px auto;padding:0 14px}.detail-card{padding:26px;background:#fff;border:1px solid #e7edf4;border-radius:16px;box-shadow:0 10px 35px #2039560b}.item-code{font:700 22px Manrope,Arial;color:#18283f}.detail-row{padding:13px 0;border-bottom:1px solid #edf1f6}.detail-label{color:#75839a;font-size:12px}.detail-value{font-weight:600}</style>
</head>
<body><main class="detail-wrap"><section class="detail-card">
    <?php if ($item): ?>
        <div class="eyebrow">HASIL PEMINDAIAN BARCODE</div><div class="item-code"><?= e($item['kode_barang']) ?></div><h1 class="h4 mt-2"><?= e($item['nama_barang']) ?></h1>
        <div class="mt-4">
            <?php $fields = ['Barcode' => $barcodeUnit ?: ($item['barcode'] ?: $item['kode_barang']), 'Kategori' => $item['nama_kategori'] ?: '-', 'Stok tersedia' => (int)$item['stok'], 'Kondisi' => ucfirst($item['kondisi']), 'Keterangan' => $item['keterangan'] ?: '-']; foreach ($fields as $label => $value): ?>
                <div class="detail-row row"><div class="col-5 detail-label"><?= e($label) ?></div><div class="col-7 detail-value"><?= e($value) ?></div></div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="eyebrow">BARANG TIDAK DITEMUKAN</div><h1 class="h4 mt-2">Kode “<?= e($code) ?>” tidak terdaftar.</h1><p class="text-secondary">Coba pindai ulang barcode atau periksa kode barang.</p>
    <?php endif; ?>
    <a href="index.php" class="btn btn-dark w-100 mt-4">Pindai barcode lain</a>
</section></main></body>
</html>
