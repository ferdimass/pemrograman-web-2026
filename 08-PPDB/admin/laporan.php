<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('admin');
$fj = (int)($_GET['jurusan'] ?? 0); $fs = $_GET['status'] ?? ''; $fk = $_GET['jk'] ?? ''; $k = trim($_GET['q'] ?? '');
$q = $pdo->prepare("SELECT p.id_pendaftaran,p.tahun_ajaran,p.tanggal_daftar,p.status,s.nisn,s.nama_lengkap,s.jenis_kelamin,s.asal_sekolah,j.nama_jurusan FROM pendaftaran p JOIN siswa s ON s.id_siswa=p.id_siswa JOIN jurusan j ON j.id_jurusan=p.id_jurusan WHERE p.tahun_ajaran=? AND (?=0 OR p.id_jurusan=?) AND (?='' OR p.status=?) AND (?='' OR s.jenis_kelamin=?) AND (s.nama_lengkap LIKE ? OR s.nisn LIKE ?) ORDER BY p.id_pendaftaran");
$q->execute([TA, $fj, $fj, $fs, $fs, $fk, $fk, "%$k%", "%$k%"]); $rows = $q->fetchAll();
if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="laporan_ppdb_'.date('Ymd').'.csv"');
    $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['No. Pendaftaran','NISN','Nama','Jenis Kelamin','Asal Sekolah','Jurusan','Tanggal Daftar','Status'], ';');
    foreach ($rows as $r) fputcsv($o, [nomor($r),$r['nisn'],$r['nama_lengkap'],$r['jenis_kelamin']=='L' ? 'Laki-laki' : 'Perempuan',$r['asal_sekolah'],$r['nama_jurusan'],$r['tanggal_daftar'],$r['status']], ';');
    exit;
}
$J = $pdo->query('SELECT id_jurusan,nama_jurusan FROM jurusan ORDER BY kode_jurusan')->fetchAll(PDO::FETCH_KEY_PAIR);
$rk = ['jurusan'=>[], 'status'=>[], 'jk'=>['L'=>0,'P'=>0]];
foreach ($rows as $r) { $rk['jurusan'][$r['nama_jurusan']] = ($rk['jurusan'][$r['nama_jurusan']] ?? 0) + 1; $rk['status'][$r['status']] = ($rk['status'][$r['status']] ?? 0) + 1; if ($r['jenis_kelamin']) $rk['jk'][$r['jenis_kelamin']]++; }
top('Laporan PPDB'); ?>
<form class="row g-2 mb-3 d-print-none">
<div class="col-md-3"><select class="form-select" name="jurusan"><option value="0">Semua jurusan</option><?php foreach ($J as $i => $n): ?><option value="<?= $i ?>" <?= $i == $fj ? 'selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><select class="form-select" name="status"><option value="">Semua status</option><?php foreach (['Menunggu','Diverifikasi','Diterima','Ditolak'] as $s): ?><option <?= $s == $fs ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><select class="form-select" name="jk"><option value="">Semua gender</option><option value="L" <?= $fk=='L' ? 'selected' : '' ?>>Laki-laki</option><option value="P" <?= $fk=='P' ? 'selected' : '' ?>>Perempuan</option></select></div>
<div class="col-md-3"><input class="form-control" name="q" placeholder="Cari nama / NISN" value="<?= e($k) ?>"></div>
<div class="col-md-2 d-flex gap-1"><button class="btn btn-primary">Filter</button><button class="btn btn-success" name="export" value="1">Excel</button><button type="button" class="btn btn-outline-secondary" onclick="print()">PDF</button></div></form>
<div class="card card-body mb-3"><b>Total pendaftar: <?= count($rows) ?></b> &middot; Laki-laki: <?= $rk['jk']['L'] ?> &middot; Perempuan: <?= $rk['jk']['P'] ?>
<div class="small text-muted mt-1">Jurusan: <?php foreach ($rk['jurusan'] as $n => $c) echo e($n).' ('.$c.') '; ?><br>Status: <?php foreach ($rk['status'] as $n => $c) echo e($n).' ('.$c.') '; ?></div></div>
<div class="card card-body table-responsive"><table class="table table-sm mb-0"><tr><th>No. Pendaftaran</th><th>NISN</th><th>Nama</th><th>JK</th><th>Asal Sekolah</th><th>Jurusan</th><th>Status</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= nomor($r) ?></td><td><?= e($r['nisn']) ?></td><td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['jenis_kelamin']) ?></td><td><?= e($r['asal_sekolah']) ?></td><td><?= e($r['nama_jurusan']) ?></td><td><?= badge($r['status']) ?></td></tr><?php endforeach; ?></table></div>
<?php bottom();
