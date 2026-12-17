<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('siswa');
$s = me($pdo); $d = daftar($pdo, $s['id_siswa']); top('Status & Hasil Seleksi');
if (!$d) { echo '<div class="alert alert-info">Anda belum mengirim pendaftaran.</div>'; bottom(); exit; }
$h = $pdo->prepare('SELECT * FROM riwayat_status WHERE id_pendaftaran=? ORDER BY id_riwayat DESC'); $h->execute([$d['id_pendaftaran']]); $h = $h->fetchAll(); ?>
<?php if (in_array($d['status'], ['Diterima','Ditolak'])): ?>
<div class="alert alert-<?= $d['status']=='Diterima' ? 'success' : 'danger' ?>"><b>Pengumuman:</b> <?= e($s['nama_lengkap']) ?> dinyatakan <b><?= e($d['status']) ?></b> pada jurusan <?= e($d['nama_jurusan']) ?>.</div>
<?php endif; ?>
<div class="card mb-3"><div class="card-body"><h2 class="h6">Bukti Pendaftaran</h2>
<table class="table table-sm mb-0">
<tr><th width="35%">No. Pendaftaran</th><td><?= nomor($d) ?></td></tr><tr><th>Nama</th><td><?= e($s['nama_lengkap']) ?></td></tr>
<tr><th>NISN</th><td><?= e($s['nisn']) ?></td></tr><tr><th>Asal Sekolah</th><td><?= e($s['asal_sekolah']) ?></td></tr>
<tr><th>Jurusan</th><td><?= e($d['nama_jurusan']) ?></td></tr><tr><th>Tahun Ajaran</th><td><?= e($d['tahun_ajaran']) ?></td></tr>
<tr><th>Tanggal Daftar</th><td><?= e($d['tanggal_daftar']) ?></td></tr><tr><th>Status</th><td><?= badge($d['status']) ?></td></tr></table>
<button class="btn btn-outline-primary btn-sm mt-3 d-print-none" onclick="print()">Cetak Bukti Pendaftaran</button></div></div>
<div class="card d-print-none"><div class="card-body"><h2 class="h6">Riwayat Status</h2>
<table class="table table-sm mb-0"><tr><th>Waktu</th><th>Status</th><th>Catatan</th></tr>
<?php foreach ($h as $r): ?><tr><td><?= e($r['tanggal_perubahan']) ?></td><td><?= badge($r['status_baru']) ?></td><td><?= e($r['catatan']) ?></td></tr><?php endforeach; ?></table></div></div>
<?php bottom();
