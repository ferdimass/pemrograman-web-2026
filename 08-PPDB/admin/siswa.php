<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('admin');
$F = ['nisn'=>'NISN','nama_lengkap'=>'Nama Lengkap','tempat_lahir'=>'Tempat Lahir','tanggal_lahir'=>'Tanggal Lahir','asal_sekolah'=>'Asal Sekolah','no_hp'=>'Nomor HP'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['aksi'] ?? '') == 'hapus') {
        $f = $pdo->prepare('SELECT b.nama_file FROM berkas b JOIN pendaftaran p ON p.id_pendaftaran=b.id_pendaftaran WHERE p.id_siswa=?'); $f->execute([$id]);
        foreach ($f->fetchAll(PDO::FETCH_COLUMN) as $n) @unlink(__DIR__.'/../uploads/'.basename($n));
        $pdo->prepare('DELETE FROM users WHERE id_user=(SELECT id_user FROM siswa WHERE id_siswa=?)')->execute([$id]);
        flash('Data siswa dihapus.'); go('admin/siswa.php');
    }
    $in = []; foreach (array_merge(array_keys($F), ['jenis_kelamin','alamat']) as $k) $in[$k] = trim($_POST[$k] ?? '');
    $c = $pdo->prepare('SELECT COUNT(*) FROM siswa WHERE nisn=? AND id_siswa<>?'); $c->execute([$in['nisn'], $id]);
    if (!preg_match('/^[0-9]{10}$/', $in['nisn']) || $in['nama_lengkap'] === '') flash('NISN harus 10 digit dan nama wajib diisi.', 'danger');
    elseif ($c->fetchColumn()) flash('NISN sudah digunakan.', 'danger');
    else {
        $in['jenis_kelamin'] = in_array($in['jenis_kelamin'], ['L','P']) ? $in['jenis_kelamin'] : null;
        $in['tanggal_lahir'] = strtotime($in['tanggal_lahir']) ? $in['tanggal_lahir'] : null;
        $pdo->prepare('UPDATE siswa SET nisn=?,nama_lengkap=?,jenis_kelamin=?,tempat_lahir=?,tanggal_lahir=?,alamat=?,asal_sekolah=?,no_hp=? WHERE id_siswa=?')
            ->execute([$in['nisn'],$in['nama_lengkap'],$in['jenis_kelamin'],$in['tempat_lahir'],$in['tanggal_lahir'],$in['alamat'],$in['asal_sekolah'],$in['no_hp'],$id]);
        flash('Data siswa diperbarui.');
    }
    go('admin/siswa.php');
}
$ed = null;
if (isset($_GET['edit'])) { $q = $pdo->prepare('SELECT * FROM siswa WHERE id_siswa=?'); $q->execute([(int)$_GET['edit']]); $ed = $q->fetch(); }
$k = trim($_GET['q'] ?? '');
$q = $pdo->prepare('SELECT s.*,u.email,p.status,j.kode_jurusan FROM siswa s JOIN users u ON u.id_user=s.id_user LEFT JOIN pendaftaran p ON p.id_siswa=s.id_siswa AND p.tahun_ajaran=? LEFT JOIN jurusan j ON j.id_jurusan=p.id_jurusan WHERE s.nama_lengkap LIKE ? OR s.nisn LIKE ? ORDER BY s.id_siswa DESC');
$q->execute([TA, "%$k%", "%$k%"]); $rows = $q->fetchAll();
top('Data Siswa'); ?>
<?php if ($ed): ?>
<form method="post" class="card card-body mb-3"><input type="hidden" name="id" value="<?= $ed['id_siswa'] ?>"><div class="row g-2">
<?php foreach ($F as $f => $l): ?><div class="col-md-4"><label class="form-label small"><?= $l ?></label><input class="form-control" name="<?= $f ?>" type="<?= $f=='tanggal_lahir' ? 'date' : 'text' ?>" value="<?= e($ed[$f]) ?>"></div><?php endforeach; ?>
<div class="col-md-4"><label class="form-label small">Jenis Kelamin</label><select class="form-select" name="jenis_kelamin"><option value="">-</option><option value="L" <?= $ed['jenis_kelamin']=='L' ? 'selected' : '' ?>>Laki-laki</option><option value="P" <?= $ed['jenis_kelamin']=='P' ? 'selected' : '' ?>>Perempuan</option></select></div>
<div class="col-md-8"><label class="form-label small">Alamat</label><input class="form-control" name="alamat" value="<?= e($ed['alamat']) ?>"></div>
<div class="col-12"><button class="btn btn-primary">Simpan</button> <a class="btn btn-light" href="siswa.php">Batal</a></div></div></form>
<?php endif; ?>
<form class="mb-3 d-flex gap-2"><input class="form-control" name="q" placeholder="Cari nama atau NISN" value="<?= e($k) ?>"><button class="btn btn-outline-primary">Cari</button></form>
<div class="card card-body table-responsive"><table class="table table-sm align-middle mb-0"><tr><th>NISN</th><th>Nama</th><th>Email</th><th>Asal Sekolah</th><th>Jurusan</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['nisn']) ?></td><td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['asal_sekolah']) ?></td><td><?= e($r['kode_jurusan'] ?? '-') ?></td><td><?= $r['status'] ? badge($r['status']) : '-' ?></td>
<td><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $r['id_siswa'] ?>">Edit</a> <?= pbtn('hapus', $r['id_siswa'], 'Hapus', 'danger', 'Hapus siswa beserta pendaftaran dan berkasnya?') ?></td></tr><?php endforeach; ?></table></div>
<?php bottom();
