<?php
require __DIR__.'/../config/database.php';
if (!empty($_SESSION['u'])) go($_SESSION['u']['role'].'/dashboard.php');
$err = []; $ok = getflash(); $old = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = trim($_POST['email'] ?? '');
    $s = $pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([$old]); $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['u'] = ['id'=>$u['id_user'], 'nama'=>$u['nama'], 'role'=>$u['role']];
        go($u['role'].'/dashboard.php');
    }
    $err[] = 'Email atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Login calon siswa PPDB Online SMK Nusantara.">
<title>Login Siswa | PPDB Online SMK Nusantara</title><link rel="stylesheet" href="../assets/css/auth.css">
</head><body>
<header class="auth-header">
  <a class="brand" href="../index.php"><span class="brand-logo">⌂</span><span>SMK<br><b>Nusantara</b></span></a>
  <a class="back-link" href="../index.php">← Kembali ke Beranda</a>
</header>
<main class="auth-layout">
  <section class="welcome-panel">
    <div class="welcome-content">
      <span class="tag">PPDB ONLINE 2026/2027</span>
      <h1>Selamat Datang<br>Calon Siswa!</h1>
      <p>Masuk ke akun PPDB Online SMK Nusantara untuk melanjutkan proses pendaftaran dan memantau status seleksi.</p>
      <div class="welcome-points">
        <div><span>✓</span> Pantau status pendaftaran</div>
        <div><span>✓</span> Perbarui biodata dan dokumen</div>
        <div><span>✓</span> Lihat informasi hasil seleksi</div>
      </div>
    </div>
    <div class="decor-circle circle-one"></div><div class="decor-circle circle-two"></div>
    <div class="school-illustration" aria-hidden="true"><div class="ill-cloud"></div><div class="ill-roof"></div>
      <div class="ill-building"><div class="ill-sign">SMK NUSANTARA</div><div class="ill-windows"><i></i><i></i><i></i></div><div class="ill-door"></div></div><div class="ill-ground"></div>
    </div>
  </section>
  <section class="form-panel"><div class="form-card">
    <div class="form-brand-mark">SN</div><p class="form-eyebrow">PORTAL PESERTA DIDIK</p>
    <h2>Login Siswa</h2><p class="form-intro">Silakan masuk menggunakan email dan password yang telah didaftarkan.</p>
    <?= box($err) ?><?= box($ok[0] ?? null, true) ?>
    <form action="" method="post">
      <label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($old) ?>" placeholder="nama@email.com" autocomplete="username" required>
      <label for="password">Password</label><input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required>
      <div class="form-options"><label class="remember"><input type="checkbox" name="remember"><span>Ingat saya</span></label><a href="#" class="text-link" onclick="return false;">Lupa password?</a></div>
      <button class="submit-button" type="submit">Masuk ke Akun <span>→</span></button>
    </form>
    <div class="form-divider"><span>Belum memiliki akun?</span></div>
    <a class="outline-button" href="register.php">Registrasi Siswa</a>
    <p class="back-home"><a href="../index.php">← Kembali ke halaman utama</a></p>
  </div><p class="copyright">© 2026 SMK Nusantara · PPDB Online</p></section>
</main></body></html>
