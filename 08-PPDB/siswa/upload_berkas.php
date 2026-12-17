<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('siswa');
$s = me($pdo); $d = daftar($pdo, $s['id_siswa']);
if (!$d) { flash('Kirim pendaftaran terlebih dahulu.', 'warning'); go('siswa/pendaftaran.php'); }
$J = ['KK'=>'Kartu Keluarga','Akta'=>'Akta Kelahiran','Rapor'=>'Rapor','Foto'=>'Pas Foto']; $lock = $d['status'] != 'Menunggu';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$lock) {
    $k = $_POST['jenis'] ?? ''; $f = $_FILES['file'] ?? null;
    if (!isset($J[$k]) || !$f || $f['error'] !== UPLOAD_ERR_OK) flash('Pilih file yang valid.', 'danger');
    elseif ($f['size'] > 2*1024*1024) flash('Ukuran file maksimal 2 MB.', 'danger');
    else {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ok = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','pdf'=>'application/pdf'];
        if (!isset($ok[$ext]) || $ok[$ext] !== $mime) flash('Format file harus JPG, JPEG, PNG, atau PDF.', 'danger');
        else {
            $nm = bin2hex(random_bytes(12)).'.'.$ext;
            if (move_uploaded_file($f['tmp_name'], __DIR__.'/../uploads/'.$nm)) {
                $o = $pdo->prepare('SELECT nama_file FROM berkas WHERE id_pendaftaran=? AND jenis_berkas=?'); $o->execute([$d['id_pendaftaran'], $k]);
                if ($old = $o->fetchColumn()) @unlink(__DIR__.'/../uploads/'.basename($old));
                $pdo->prepare('REPLACE INTO berkas(id_pendaftaran,jenis_berkas,nama_file) VALUES(?,?,?)')->execute([$d['id_pendaftaran'], $k, $nm]);
                flash('Berkas berhasil diunggah.');
            } else flash('Gagal menyimpan file.', 'danger');
        }
    }
    go('siswa/upload_berkas.php');
}
$q = $pdo->prepare('SELECT jenis_berkas,id_berkas,tanggal_upload FROM berkas WHERE id_pendaftaran=?'); $q->execute([$d['id_pendaftaran']]);
$B = $q->fetchAll(PDO::FETCH_UNIQUE);
top('Upload Berkas');
if ($lock) echo '<div class="alert alert-warning">Unggah berkas ditutup selama proses verifikasi.</div>'; ?>
<div class="card card-body"><p class="text-muted small">Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB per file.</p>
<?php foreach ($J as $k => $l): ?>
<div class="row g-2 align-items-center border-top py-2">
<div class="col-md-3 fw-bold"><?= $l ?></div>
<div class="col-md-3"><?= isset($B[$k]) ? '<a target="_blank" href="'.BASE.'/lihat_berkas.php?id='.$B[$k]['id_berkas'].'">Lihat berkas</a> <small class="text-muted">'.e($B[$k]['tanggal_upload']).'</small>' : '<span class="text-danger">Belum diunggah</span>' ?></div>
<div class="col-md-6"><?php if (!$lock): ?><form method="post" enctype="multipart/form-data" class="d-flex gap-2"><input type="hidden" name="jenis" value="<?= $k ?>"><input class="form-control form-control-sm" type="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required><button class="btn btn-sm btn-primary">Unggah</button></form><?php endif; ?></div>
</div>
<?php endforeach; ?></div>
<?php bottom();
