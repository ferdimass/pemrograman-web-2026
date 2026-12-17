<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('admin');
$st = $pdo->prepare('SELECT status,COUNT(*) n FROM pendaftaran WHERE tahun_ajaran=? GROUP BY status'); $st->execute([TA]); $st = $st->fetchAll(PDO::FETCH_KEY_PAIR);
$akun = $pdo->query('SELECT COUNT(*) FROM siswa')->fetchColumn();
$rj = $pdo->prepare("SELECT j.kode_jurusan,j.nama_jurusan,j.kuota,COUNT(p.id_pendaftaran) daftar,COALESCE(SUM(p.status='Diterima'),0) terima FROM jurusan j LEFT JOIN pendaftaran p ON p.id_jurusan=j.id_jurusan AND p.tahun_ajaran=? GROUP BY j.id_jurusan ORDER BY j.kode_jurusan");
$rj->execute([TA]); $rj = $rj->fetchAll();
top('Dashboard Admin'); ?>
<div class="row g-3 mb-4">
<?php foreach ([['Akun Siswa',$akun],['Total Pendaftar',array_sum($st)],['Menunggu',$st['Menunggu'] ?? 0],['Diverifikasi',$st['Diverifikasi'] ?? 0],['Diterima',$st['Diterima'] ?? 0],['Ditolak',$st['Ditolak'] ?? 0]] as [$k,$v]): ?>
<div class="col-6 col-md-2"><div class="card text-center"><div class="card-body"><div class="fs-3 fw-bold"><?= $v ?></div><small class="text-muted"><?= $k ?></small></div></div></div>
<?php endforeach; ?></div>
<div class="card"><div class="card-body"><h2 class="h6">Pendaftar per Jurusan (TA <?= TA ?>)</h2>
<table class="table table-sm mb-0"><tr><th>Jurusan</th><th>Kuota</th><th>Pendaftar</th><th>Diterima</th><th>Sisa Kuota</th></tr>
<?php foreach ($rj as $r): ?><tr><td><?= e($r['kode_jurusan'].' - '.$r['nama_jurusan']) ?></td><td><?= $r['kuota'] ?></td><td><?= $r['daftar'] ?></td><td><?= $r['terima'] ?></td><td><?= $r['kuota'] - $r['terima'] ?></td></tr><?php endforeach; ?></table></div></div>
<?php bottom();
