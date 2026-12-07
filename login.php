<?php
require_once __DIR__ . '/config/app.php';
if (!empty($_SESSION['user'])) go(role_home($_SESSION['user']['role']));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $stmt = mysqli_prepare($conn, "SELECT id_user,nama_lengkap,username,password,role,status FROM users WHERE username=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    $stored = (string) ($user['password'] ?? '');
    $valid = $user && ($stored === hash('sha256', $password) || password_verify($password, $stored));
    if ($valid && $user['status'] === 'aktif') {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        go(role_home($user['role']));
    }
    $error = 'Username atau kata sandi tidak cocok, atau akun sedang nonaktif.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk | Inventaris Aset</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>"></head>
<body><main class="login-page"><section class="login-intro"><div class="login-brand"><span class="brand-mark">I</span> INVENTARIS ASET</div><h1>Kelola aset sekolah dengan lebih mudah.</h1><p>Satu tempat untuk mencatat barang, memantau unit, dan mengatur peminjaman di SMK PGRI 2 Ponorogo.</p></section><section class="login-panel"><div class="login-box"><h2>Selamat datang</h2><p class="sub">Masuk dengan akun inventaris kamu.</p><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" autocomplete="username" required autofocus></div><div class="mb-4"><label class="form-label" for="password">Kata sandi</label><input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required></div><button class="btn btn-dark w-100 py-2" type="submit">Masuk ke aplikasi</button></form><p class="small text-secondary mt-4 mb-0">Gunakan akun yang dibuat oleh administrator sekolah.</p></div></section></main></body></html>
