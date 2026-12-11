<?php
require_once __DIR__ . '/../config/app.php';
require_role(['admin', 'petugas']);

$result = mysqli_query($conn, 'SELECT b.id_barang,b.kode_barang,b.barcode,b.nama_barang,b.stok,b.kondisi,k.nama_kategori FROM barang b LEFT JOIN kategori k ON k.id_kategori=b.id_kategori ORDER BY k.nama_kategori,b.nama_barang');
$allItems = [];
$totalStock = 0;
while ($item = mysqli_fetch_assoc($result)) {
    $item['jumlah_label'] = max(0, (int)$item['stok']);
    $item['kode_barcode'] = trim((string)$item['barcode']) !== '' ? $item['barcode'] : $item['kode_barang'];
    $allItems[] = $item;
    $totalStock += $item['jumlah_label'];
}
mysqli_free_result($result);

$printMode = array_key_exists('cetak', $_GET);
$printItems = [];
if ($printMode) {
    $target = (string)$_GET['cetak'];
    $printItems = $target === 'semua'
        ? array_values(array_filter($allItems, fn($item) => $item['jumlah_label'] > 0))
        : array_values(array_filter($allItems, fn($item) => (string)$item['id_barang'] === $target && $item['jumlah_label'] > 0));
    $labelCount = array_sum(array_column($printItems, 'jumlah_label'));
}

if (!$printMode) {
    $pageTitle = 'Barcode barang';
    $activePage = 'barcode';
    $search = trim($_GET['cari'] ?? '');
    $items = array_values(array_filter($allItems, function ($item) use ($search) {
        return $search === '' || stripos($item['nama_barang'] . ' ' . $item['kode_barang'] . ' ' . $item['nama_kategori'], $search) !== false;
    }));
    require __DIR__ . '/../partials/header.php';
    ?>
    <section class="welcome-card mb-4"><h2>Barcode per jenis barang</h2><p>Setiap jenis ditampilkan terpisah. Jumlah label yang dicetak mengikuti stok barang.</p></section>
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-label">Jenis barang</div><div class="stat-number"><?= count($allItems) ?></div></div></div>
        <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-label">Total label dari stok</div><div class="stat-number"><?= $totalStock ?></div></div></div>
        <div class="col-12 col-lg-4 d-flex align-items-stretch"><a href="barcode_barang.php?cetak=semua" class="btn btn-dark w-100 d-flex align-items-center justify-content-center">Cetak semua jenis · <?= $totalStock ?> label</a></div>
    </div>
    <section class="content-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div><h5 class="mb-1">Daftar jenis barang</h5><div class="section-subtitle">Barcode satu jenis akan dicetak sebanyak stok yang tersedia.</div></div>
            <form method="get" class="d-flex gap-2"><input class="form-control" name="cari" value="<?= e($search) ?>" placeholder="Cari barang atau kategori"><button class="btn btn-outline-dark">Cari</button></form>
        </div>
        <div class="row g-3">
            <?php foreach ($items as $item): $barcode = rawurlencode($item['kode_barcode']); ?>
                <div class="col-md-6 col-xxl-4">
            <?php $sampleBarcode = $item['kode_barang'] . '-U0001'; $barcode = rawurlencode($sampleBarcode); ?>
            <article class="barcode-type-card">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div><span class="type-code"><?= e($item['kode_barang']) ?></span><h6 class="mt-2 mb-1"><?= e($item['nama_barang']) ?></h6><div class="small text-secondary"><?= e($item['nama_kategori'] ?? 'Tanpa kategori') ?></div></div>
                            <span class="stock-pill"><?= $item['jumlah_label'] ?> stok</span>
                        </div>
                        <div class="barcode-preview"><img src="https://bwipjs-api.metafloor.com/?bcid=code128&amp;text=<?= $barcode ?>&amp;scale=2&amp;height=10&amp;includetext" alt="Contoh barcode <?= e($sampleBarcode) ?>"><code><?= e($sampleBarcode) ?></code></div>
                        <div class="d-flex justify-content-between align-items-center mt-3"><span class="small text-secondary"><?= $item['jumlah_label'] ?> label akan dicetak</span><?php if ($item['jumlah_label'] > 0): ?><a class="btn btn-sm btn-dark" href="barcode_barang.php?cetak=<?= $item['id_barang'] ?>">Cetak jenis ini</a><?php else: ?><button class="btn btn-sm btn-outline-secondary" disabled>Stok kosong</button><?php endif; ?></div>
                    </article>
                </div>
            <?php endforeach; ?>
            <?php if (!$items): ?><div class="col-12"><div class="empty-state"><strong>Barang tidak ditemukan</strong>Coba kata pencarian lain.</div></div><?php endif; ?>
        </div>
        <p class="small text-secondary mt-4 mb-0">Setiap label memiliki kode unik berupa kode barang dan nomor urut. Saat dipindai, barcode membuka data jenis barang dan stoknya.</p>
    </section>
    <style>.barcode-type-card{height:100%;padding:18px;border:1px solid #e7edf4;border-radius:12px;background:#fff}.type-code{display:inline-block;padding:4px 8px;border-radius:6px;background:#eef4fb;color:#355c87;font-size:10px;font-weight:700}.stock-pill{white-space:nowrap;padding:6px 10px;border-radius:20px;background:#e8f5ee;color:#24764e;font-size:11px;font-weight:700}.barcode-preview{margin-top:17px;padding:7px 9px;border:1px solid #edf1f6;border-radius:8px;text-align:center;min-height:58px}.barcode-preview img{display:block;width:100%;height:34px;object-fit:contain}.barcode-preview code{font-size:9px}</style>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <?php exit; ?>
<?php } ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cetak barcode stok</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f3f6fb;color:#18283f;font:14px Arial,sans-serif}.toolbar{max-width:1000px;margin:22px auto;padding:0 16px;display:flex;justify-content:space-between;align-items:center;gap:12px}.toolbar h1{font-size:20px;margin:0 0 5px}.toolbar-sub{color:#75839a;font-size:12px}.toolbar-actions{display:flex;gap:8px}.toolbar-actions a,.toolbar-actions button{border:0;border-radius:8px;padding:10px 14px;background:#1b3455;color:#fff;text-decoration:none;font-weight:600;font-size:12px;cursor:pointer}.toolbar-actions a{background:#e9eef5;color:#263b57}.label-list{display:flex;flex-direction:column;align-items:center;gap:14px;padding:12px}.barcode-label{width:150mm;height:30mm;flex:0 0 30mm;padding:2.5mm 5mm;background:#fff;border:1px solid #dfe6ef;display:flex;align-items:center;gap:5mm;break-after:page;page-break-after:always;overflow:hidden}.school{color:#53647b;font-size:6pt;font-weight:700;letter-spacing:.2px}.barcode-info{min-width:0;flex:1}.item-name{margin-top:1mm;font-size:9pt;font-weight:700;overflow-wrap:anywhere}.item-code{margin-top:.5mm;color:#526178;font-size:7pt}.barcode-image{display:block;width:69mm;height:17mm;object-fit:fill}.barcode-text{margin-top:.5mm;text-align:center;font:7pt monospace;letter-spacing:.5px}.empty{padding:60px;color:#718096;text-align:center}@page{size:150mm 30mm;margin:0}@media print{body{background:#fff}.toolbar{display:none}.label-list{display:block;padding:0}.barcode-label{margin:0;border:0}.barcode-label:last-child{break-after:auto;page-break-after:auto}}
    </style>
</head>
<body>
<header class="toolbar"><div><h1><?= ($_GET['cetak'] ?? '') === 'semua' ? 'Semua jenis barang' : ($printItems ? e($printItems[0]['nama_barang']) : 'Label barcode') ?></h1><div class="toolbar-sub"><?= $labelCount ?> label untuk <?= count($printItems) ?> jenis barang · ukuran 25 × 5 cm landscape</div></div><div class="toolbar-actions"><button onclick="printWhenReady()">Cetak label</button><a href="barcode_barang.php">Kembali ke daftar</a></div></header>
<main class="label-list">
    <?php foreach ($printItems as $item): for ($copy = 1; $copy <= $item['jumlah_label']; $copy++): $unitCode = $item['kode_barang'] . '-U' . str_pad((string)$copy, 4, '0', STR_PAD_LEFT); $barcode = rawurlencode($unitCode); ?>
        <article class="barcode-label"><div class="barcode-info"><div class="school">SMK PGRI 2 PONOROGO · INVENTARIS</div><div class="item-name"><?= e($item['nama_barang']) ?></div><div class="item-code"><?= e($item['kode_barang']) ?> · <?= e($item['nama_kategori'] ?? '') ?></div></div><div><img class="barcode-image" src="https://bwipjs-api.metafloor.com/?bcid=code128&amp;text=<?= $barcode ?>&amp;scale=3&amp;height=12&amp;includetext" alt="Barcode <?= e($unitCode) ?>"><div class="barcode-text"><?= e($unitCode) ?></div></div></article>
    <?php endfor; endforeach; ?>
    <?php if (!$printItems): ?><div class="empty">Tidak ada stok untuk jenis barang ini.</div><?php endif; ?>
</main>
<script>function printWhenReady(){const images=[...document.querySelectorAll('.barcode-image')];Promise.all(images.map(image=>image.decode?.().catch(()=>{})||Promise.resolve())).then(()=>window.print())}</script>
</body>
</html>
