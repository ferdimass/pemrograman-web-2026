<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['aksi'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    try {
        if ($a == 'simpan') {
            $v = [strtoupper(trim($_POST['kode_jurusan'] ?? '')), trim($_POST['nama_jurusan'] ?? ''), max(0, (int)($_POST['kuota'] ?? 0)), trim($_POST['deskripsi'] ?? '')];
            if ($v[0] === '' || $v[1] === '') throw new Exception('Kode dan nama jurusan wajib diisi.');
            if ($id) { $v[] = $id; $pdo->prepare('UPDATE jurusan SET kode_jurusan=?,nama_jurusan=?,kuota=?,deskripsi=? WHERE id_jurusan=?')->execute($v); }
            else $pdo->prepare('INSERT INTO jurusan(kode_jurusan,nama_jurusan,kuota,deskripsi) VALUES(?,?,?,?)')->execute($v);
            flash('Jurusan berhasil disimpan.');
        } elseif ($a == 'aktif') { $pdo->prepare('UPDATE jurusan SET aktif=1-aktif WHERE id_jurusan=?')->execute([$id]); flash('Status jurusan diubah.'); }
        elseif ($a == 'hapus') { $pdo->prepare('DELETE FROM jurusan WHERE id_jurusan=?')->execute([$id]); flash('Jurusan dihapus.'); }
    } catch (PDOException $x) { flash($a == 'hapus' ? 'Jurusan sudah dipakai pendaftaran, nonaktifkan saja.' : 'Kode jurusan sudah digunakan.', 'danger'); }
    catch (Exception $x) { flash($x->getMessage(), 'danger'); }
    go('admin/jurusan.php');
}
$ed = null;
if (isset($_GET['edit'])) { $q = $pdo->prepare('SELECT * FROM jurusan WHERE id_jurusan=?'); $q->execute([(int)$_GET['edit']]); $ed = $q->fetch(); }
$rows = $pdo->query("SELECT j.*,(SELECT COUNT(*) FROM pendaftaran p WHERE p.id_jurusan=j.id_jurusan AND p.status='Diterima') terima FROM jurusan j ORDER BY kode_jurusan")->fetchAll();
top('Data Jurusan'); ?>
<form method="post" class="card card-body mb-3"><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="<?= $ed['id_jurusan'] ?? 0 ?>">
<div class="row g-2">
<div class="col-md-2"><input class="form-control" name="kode_jurusan" placeholder="Kode" value="<?= e($ed['kode_jurusan'] ?? '') ?>" required></div>
<div class="col-md-4"><input class="form-control" name="nama_jurusan" placeholder="Nama jurusan" value="<?= e($ed['nama_jurusan'] ?? '') ?>" required></div>
<div class="col-md-2"><input class="form-control" type="number" min="0" name="kuota" placeholder="Kuota" value="<?= e($ed['kuota'] ?? '') ?>" required></div>
<div class="col-md-4"><input class="form-control" name="deskripsi" placeholder="Deskripsi" value="<?= e($ed['deskripsi'] ?? '') ?>"></div>
<div class="col-12"><button class="btn btn-primary"><?= $ed ? 'Simpan Perubahan' : 'Tambah Jurusan' ?></button> <?php if ($ed): ?><a class="btn btn-light" href="jurusan.php">Batal</a><?php endif; ?></div>
</div></form>
<div class="card card-body table-responsive"><table class="table table-sm align-middle mb-0"><tr><th>Kode</th><th>Nama</th><th>Kuota</th><th>Diterima</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['kode_jurusan']) ?></td><td><?= e($r['nama_jurusan']) ?></td><td><?= $r['kuota'] ?></td><td><?= $r['terima'] ?></td>
<td><?= $r['aktif'] ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
<td><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $r['id_jurusan'] ?>">Edit</a> <?= pbtn('aktif', $r['id_jurusan'], $r['aktif'] ? 'Nonaktifkan' : 'Aktifkan') ?><?= pbtn('hapus', $r['id_jurusan'], 'Hapus', 'danger', 'Hapus jurusan ini?') ?></td></tr><?php endforeach; ?></table></div>
<?php bottom();
