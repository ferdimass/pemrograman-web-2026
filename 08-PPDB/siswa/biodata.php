<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('siswa');
$s = me($pdo); $d = daftar($pdo, $s['id_siswa']); $lock = $d && $d['status'] != 'Menunggu'; $err = [];
$F = ['nisn'=>'NISN','nama_lengkap'=>'Nama Lengkap','tempat_lahir'=>'Tempat Lahir','tanggal_lahir'=>'Tanggal Lahir','asal_sekolah'=>'Asal Sekolah','no_hp'=>'Nomor HP'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$lock) {
    $in = [];
    foreach (array_merge(array_keys($F), ['jenis_kelamin','alamat']) as $k) $in[$k] = trim($_POST[$k] ?? '');
    foreach ($in as $k => $v) if ($v === '') $err[] = ($F[$k] ?? ucfirst(str_replace('_',' ',$k))).' wajib diisi.';
    if (!preg_match('/^[0-9]{10}$/', $in['nisn'])) $err[] = 'NISN harus 10 digit angka.';
    if (!in_array($in['jenis_kelamin'], ['L','P'])) $err[] = 'Jenis kelamin tidak valid.';
    if (!strtotime($in['tanggal_lahir'])) $err[] = 'Tanggal lahir tidak valid.';
    if (!preg_match('/^[0-9+() -]{9,18}$/', $in['no_hp'])) $err[] = 'Nomor HP tidak valid.';
    $c = $pdo->prepare('SELECT COUNT(*) FROM siswa WHERE nisn=? AND id_siswa<>?'); $c->execute([$in['nisn'], $s['id_siswa']]);
    if ($c->fetchColumn()) $err[] = 'NISN sudah digunakan.';
    if (!$err) {
        $pdo->prepare('UPDATE siswa SET nisn=?,nama_lengkap=?,jenis_kelamin=?,tempat_lahir=?,tanggal_lahir=?,alamat=?,asal_sekolah=?,no_hp=? WHERE id_siswa=?')
            ->execute([$in['nisn'],$in['nama_lengkap'],$in['jenis_kelamin'],$in['tempat_lahir'],$in['tanggal_lahir'],$in['alamat'],$in['asal_sekolah'],$in['no_hp'],$s['id_siswa']]);
        flash('Biodata berhasil disimpan.'); go('siswa/biodata.php');
    }
    $s = array_merge($s, $in);
}
top('Biodata Siswa');
if ($lock) echo '<div class="alert alert-warning">Biodata dikunci selama proses verifikasi.</div>';
foreach ($err as $m) echo '<div class="alert alert-danger py-2">'.e($m).'</div>';
$dis = $lock ? 'disabled' : ''; ?>
<form method="post" class="card card-body"><div class="row g-3">
<div class="col-md-6"><label class="form-label">Email</label><input class="form-control" value="<?= e($s['email']) ?>" disabled></div>
<?php foreach ($F as $k => $l): ?>
<div class="col-md-6"><label class="form-label"><?= $l ?></label><input class="form-control" name="<?= $k ?>" type="<?= $k=='tanggal_lahir' ? 'date' : 'text' ?>" value="<?= e($s[$k]) ?>" <?= $dis ?>></div>
<?php endforeach; ?>
<div class="col-md-6"><label class="form-label">Jenis Kelamin</label><select class="form-select" name="jenis_kelamin" <?= $dis ?>><option value="">- Pilih -</option><option value="L" <?= $s['jenis_kelamin']=='L' ? 'selected' : '' ?>>Laki-laki</option><option value="P" <?= $s['jenis_kelamin']=='P' ? 'selected' : '' ?>>Perempuan</option></select></div>
<div class="col-12"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="3" <?= $dis ?>><?= e($s['alamat']) ?></textarea></div>
<?php if (!$lock): ?><div class="col-12"><button class="btn btn-primary">Simpan Biodata</button></div><?php endif; ?>
</div></form>
<?php bottom();
