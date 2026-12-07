<?php
require_once __DIR__ . '/../config/app.php';
require_role(['admin','petugas']);
$pageTitle='Peminjaman'; $activePage='peminjaman'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf(); $id=(int)($_POST['id_peminjaman']??0); $action=$_POST['action']??'';
    try{
        mysqli_begin_transaction($conn);
        $stmt=mysqli_prepare($conn,'SELECT * FROM peminjaman WHERE id_peminjaman=? FOR UPDATE'); mysqli_stmt_bind_param($stmt,'i',$id); mysqli_stmt_execute($stmt); $loan=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if(!$loan || $loan['status']!=='menunggu') throw new RuntimeException('Pengajuan sudah diproses atau tidak ditemukan.');
        if($action==='tolak'){
            $stmt=mysqli_prepare($conn,"UPDATE peminjaman SET status='ditolak',id_petugas=? WHERE id_peminjaman=?"); mysqli_stmt_bind_param($stmt,'ii',$_SESSION['user']['id_user'],$id); mysqli_stmt_execute($stmt);
            mysqli_commit($conn); flash('success','Pengajuan peminjaman ditolak.');
        }elseif($action==='setujui'){
            $stmt=mysqli_prepare($conn,'SELECT stok FROM barang WHERE id_barang=? FOR UPDATE'); mysqli_stmt_bind_param($stmt,'i',$loan['id_barang']); mysqli_stmt_execute($stmt); $item=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            if(!$item || (int)$item['stok']<(int)$loan['jumlah']) throw new RuntimeException('Stok tersedia tidak cukup untuk memenuhi pengajuan ini.');
            $stmt=mysqli_prepare($conn,'UPDATE barang SET stok=stok-? WHERE id_barang=?'); mysqli_stmt_bind_param($stmt,'ii',$loan['jumlah'],$loan['id_barang']); mysqli_stmt_execute($stmt);
            $stmt=mysqli_prepare($conn,"UPDATE peminjaman SET status='disetujui',id_petugas=? WHERE id_peminjaman=?"); mysqli_stmt_bind_param($stmt,'ii',$_SESSION['user']['id_user'],$id); mysqli_stmt_execute($stmt);
            mysqli_commit($conn); flash('success','Peminjaman disetujui dan stok tersedia sudah diperbarui.');
        }else throw new RuntimeException('Aksi tidak dikenal.');
        go(($_SESSION['user']['role']==='admin'?'admin':'petugas').'/peminjaman.php');
    }catch(Throwable $ex){mysqli_rollback($conn);$error=$ex->getMessage();}
}
$statusFilter=$_GET['status']??'';
$sql="SELECT p.*,u.nama_lengkap,b.kode_barang,b.nama_barang FROM peminjaman p JOIN users u ON p.id_user=u.id_user JOIN barang b ON p.id_barang=b.id_barang";
if($statusFilter && in_array($statusFilter,['menunggu','disetujui','ditolak','dikembalikan'],true)){$stmt=mysqli_prepare($conn,$sql.' WHERE p.status=? ORDER BY p.tgl_pengajuan DESC');mysqli_stmt_bind_param($stmt,'s',$statusFilter);mysqli_stmt_execute($stmt);$loans=mysqli_stmt_get_result($stmt);}else $loans=mysqli_query($conn,$sql.' ORDER BY p.tgl_pengajuan DESC');
require __DIR__ . '/../partials/header.php';
?>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<section class="content-card"><div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h5>Daftar peminjaman</h5><p class="section-subtitle mb-0">Tinjau pengajuan dan kelola stok barang.</p></div><form method="get"><select class="form-select" name="status" onchange="this.form.submit()"><option value="">Semua status</option><?php foreach(['menunggu','disetujui','ditolak','dikembalikan'] as $s):?><option value="<?=$s?>" <?=$statusFilter===$s?'selected':''?>><?=e(ucfirst($s))?></option><?php endforeach;?></select></form></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Peminjam</th><th>Barang</th><th>Jumlah</th><th>Tanggal pinjam</th><th>Rencana kembali</th><th>Status / aksi</th></tr></thead><tbody><?php $count=0;while($loan=mysqli_fetch_assoc($loans)):$count++;?><tr><td><?=e($loan['nama_lengkap'])?></td><td><b><?=e($loan['kode_barang'])?></b><div><?=e($loan['nama_barang'])?></div></td><td><?= (int)$loan['jumlah']?></td><td><?=e($loan['tgl_pinjam'])?></td><td><?=e($loan['tgl_kembali_rencana'])?></td><td><?php if($loan['status']==='menunggu'):?><form class="d-flex gap-1" method="post"><?=csrf_field()?><input type="hidden" name="id_peminjaman" value="<?=$loan['id_peminjaman']?>"><button class="btn btn-sm btn-success" name="action" value="setujui">Setujui</button><button class="btn btn-sm btn-outline-danger" name="action" value="tolak">Tolak</button></form><?php else:?><span class="badge rounded-pill text-bg-<?= $loan['status']==='disetujui'?'success':($loan['status']==='ditolak'?'danger':'secondary')?>"><?=e(ucfirst($loan['status']))?></span><?php endif;?></td></tr><?php endwhile;?><?php if(!$count):?><tr><td colspan="6" class="empty-state"><strong>Belum ada pengajuan</strong>Pengajuan baru akan tampil di sini.</td></tr><?php endif;?></tbody></table></div></section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
