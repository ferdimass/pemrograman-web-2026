<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('siswa');
$s = me($pdo); $d = daftar($pdo, $s['id_siswa']); top('Dashboard Siswa'); ?>
<?php if ($d && in_array($d['status'], ['Diterima','Ditolak'])): ?>
<div class="alert alert-<?= $d['status']=='Diterima' ? 'success' : 'danger' ?>">Pengumuman: pendaftaran Anda <b><?= e($d['status']) ?></b>.</div>
<?php endif; ?>
<div class="row g-3 mb-3">
<?php foreach ([['Nama',$s['nama_lengkap']],['No. Pendaftaran',$d ? nomor($d) : 'Belum mendaftar'],['Status',$d['status'] ?? '-'],['Jurusan Pilihan',$d['nama_jurusan'] ?? '-']] as [$k,$v]): ?>
<div class="col-md-3"><div class="card h-100"><div class="card-body"><small class="text-muted"><?= $k ?></small><div class="fw-bold"><?= e($v) ?></div></div></div></div>
<?php endforeach; ?>
</div>
<div class="card"><div class="card-body"><h2 class="h6">Jadwal PPDB <?= TA ?></h2>
<ul class="mb-0"><li>Pendaftaran: 1 – 20 Juni 2026</li><li>Verifikasi: 1 – 22 Juni 2026</li><li>Seleksi: 23 – 25 Juni 2026</li><li>Pengumuman: 26 Juni 2026</li></ul></div></div>
<?php bottom();
