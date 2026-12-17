<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('admin');
$ST = ['Menunggu','Diverifikasi','Diterima','Ditolak']; $id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id']; $new = $_POST['status'] ?? ''; $cat = trim($_POST['catatan'] ?? '');
    $q = $pdo->prepare('SELECT * FROM pendaftaran WHERE id_pendaftaran=?'); $q->execute([$id]); $p = $q->fetch();
    if (!$p || !in_array($new, $ST)) flash('Data tidak valid.', 'danger');
    elseif ($new == $p['status'] && $cat === '') flash('Tidak ada perubahan.', 'warning');
    else {
        $ok = true;
        if ($new == 'Diterima' && $p['status'] != 'Diterima') {
            $c = $pdo->prepare("SELECT j.kuota,(SELECT COUNT(*) FROM pendaftaran WHERE id_jurusan=j.id_jurusan AND status='Diterima') n FROM jurusan j WHERE j.id_jurusan=?");
            $c->execute([$p['id_jurusan']]); $c = $c->fetch();
            if ($c['n'] >= $c['kuota']) { $ok = false; flash('Kuota jurusan sudah penuh, pendaftar tidak dapat diterima.', 'danger'); }
        }
        if ($ok) {
            $pdo->beginTransaction();
            $pdo->prepare('UPDATE pendaftaran SET status=? WHERE id_pendaftaran=?')->execute([$new, $id]);
            $pdo->prepare('INSERT INTO riwayat_status(id_pendaftaran,status_sebelumnya,status_baru,catatan,id_admin) VALUES(?,?,?,?,?)')->execute([$id, $p['status'], $new, $cat, $_SESSION['u']['id']]);
            $pdo->commit(); flash('Status pendaftaran diperbarui.');
        }
    }
    go('admin/verifikasi.php?id='.$id);
}
if ($id) {
    $q = $pdo->prepare('SELECT p.*,s.nisn,s.nama_lengkap,s.jenis_kelamin,s.tempat_lahir,s.tanggal_lahir,s.alamat,s.asal_sekolah,s.no_hp,u.email,j.nama_jurusan FROM pendaftaran p JOIN siswa s ON s.id_siswa=p.id_siswa JOIN users u ON u.id_user=s.id_user JOIN jurusan j ON j.id_jurusan=p.id_jurusan WHERE p.id_pendaftaran=?');
    $q->execute([$id]); $p = $q->fetch(); if (!$p) go('admin/verifikasi.php');
    $b = $pdo->prepare('SELECT jenis_berkas,id_berkas FROM berkas WHERE id_pendaftaran=?'); $b->execute([$id]); $b = $b->fetchAll(PDO::FETCH_KEY_PAIR);
    $h = $pdo->prepare('SELECT r.*,u.nama admin FROM riwayat_status r LEFT JOIN users u ON u.id_user=r.id_admin WHERE r.id_pendaftaran=? ORDER BY r.id_riwayat DESC'); $h->execute([$id]); $h = $h->fetchAll();
    top('Verifikasi '.nomor($p)); ?>
<div class="row g-3"><div class="col-md-6"><div class="card card-body"><h2 class="h6">Biodata</h2><table class="table table-sm mb-0">
<?php foreach (['NISN'=>$p['nisn'],'Nama'=>$p['nama_lengkap'],'Email'=>$p['email'],'Jenis Kelamin'=>$p['jenis_kelamin']=='L' ? 'Laki-laki' : ($p['jenis_kelamin']=='P' ? 'Perempuan' : ''),'TTL'=>$p['tempat_lahir'].', '.$p['tanggal_lahir'],'Alamat'=>$p['alamat'],'Asal Sekolah'=>$p['asal_sekolah'],'No. HP'=>$p['no_hp'],'Jurusan'=>$p['nama_jurusan'],'Status'=>$p['status']] as $k => $v): ?>
<tr><th width="35%"><?= $k ?></th><td><?= $k == 'Status' ? badge($v) : e($v) ?></td></tr><?php endforeach; ?></table></div></div>
<div class="col-md-6"><div class="card card-body mb-3"><h2 class="h6">Dokumen</h2>
<?php foreach (['KK'=>'Kartu Keluarga','Akta'=>'Akta Kelahiran','Rapor'=>'Rapor','Foto'=>'Pas Foto'] as $k => $l): ?>
<div><?= $l ?>: <?= isset($b[$k]) ? '<a target="_blank" href="'.BASE.'/lihat_berkas.php?id='.$b[$k].'">Lihat</a>' : '<span class="text-danger">Belum diunggah</span>' ?></div><?php endforeach; ?></div>
<form method="post" class="card card-body"><h2 class="h6">Ubah Status</h2><input type="hidden" name="id" value="<?= $id ?>">
<select class="form-select mb-2" name="status"><?php foreach ($ST as $s): ?><option <?= $s == $p['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
<textarea class="form-control mb-2" name="catatan" rows="2" placeholder="Catatan / permintaan perbaikan (opsional)"></textarea>
<div class="small text-muted mb-2">Pilih "Menunggu" beserta catatan untuk meminta siswa memperbaiki data.</div><button class="btn btn-primary">Simpan Status</button></form></div></div>
<div class="card card-body mt-3"><h2 class="h6">Riwayat Status</h2><table class="table table-sm mb-0"><tr><th>Waktu</th><th>Dari</th><th>Ke</th><th>Catatan</th><th>Admin</th></tr>
<?php foreach ($h as $r): ?><tr><td><?= e($r['tanggal_perubahan']) ?></td><td><?= e($r['status_sebelumnya'] ?? '-') ?></td><td><?= badge($r['status_baru']) ?></td><td><?= e($r['catatan']) ?></td><td><?= e($r['admin'] ?? '-') ?></td></tr><?php endforeach; ?></table></div>
<a class="btn btn-light mt-3" href="verifikasi.php">&larr; Kembali</a>
<?php bottom(); exit; }
$f = $_GET['status'] ?? '';
$q = $pdo->prepare('SELECT p.*,s.nisn,s.nama_lengkap,j.kode_jurusan FROM pendaftaran p JOIN siswa s ON s.id_siswa=p.id_siswa JOIN jurusan j ON j.id_jurusan=p.id_jurusan WHERE p.tahun_ajaran=? AND (?=\'\' OR p.status=?) ORDER BY p.id_pendaftaran DESC');
$q->execute([TA, $f, $f]); $rows = $q->fetchAll();
top('Verifikasi & Seleksi'); ?>
<form class="mb-3 d-flex gap-2"><select class="form-select w-auto" name="status"><option value="">Semua status</option><?php foreach ($ST as $s): ?><option <?= $s == $f ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select><button class="btn btn-outline-primary">Filter</button></form>
<div class="card card-body table-responsive"><table class="table table-sm align-middle mb-0"><tr><th>No. Pendaftaran</th><th>Nama</th><th>NISN</th><th>Jurusan</th><th>Tanggal</th><th>Status</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= nomor($r) ?></td><td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['nisn']) ?></td><td><?= e($r['kode_jurusan']) ?></td><td><?= e($r['tanggal_daftar']) ?></td><td><?= badge($r['status']) ?></td><td><a class="btn btn-sm btn-primary" href="?id=<?= $r['id_pendaftaran'] ?>">Periksa</a></td></tr><?php endforeach; ?></table></div>
<?php bottom();
