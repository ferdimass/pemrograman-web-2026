<?php require __DIR__.'/../config/database.php'; require __DIR__.'/../config/layout.php'; need('siswa');
$s = me($pdo); $d = daftar($pdo, $s['id_siswa']);
if (!lengkap($s)) { flash('Lengkapi biodata terlebih dahulu sebelum mendaftar.', 'warning'); go('siswa/biodata.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $j = (int)($_POST['id_jurusan'] ?? 0);
    $c = $pdo->prepare('SELECT COUNT(*) FROM jurusan WHERE id_jurusan=? AND aktif=1'); $c->execute([$j]);
    if (!$c->fetchColumn()) flash('Jurusan tidak valid.', 'danger');
    elseif ($d) {
        if ($d['status'] != 'Menunggu') flash('Data dikunci selama proses verifikasi.', 'danger');
        else { $pdo->prepare('UPDATE pendaftaran SET id_jurusan=? WHERE id_pendaftaran=?')->execute([$j, $d['id_pendaftaran']]); flash('Jurusan berhasil diubah.'); }
    } else {
        try {
            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO pendaftaran(id_siswa,id_jurusan,tahun_ajaran) VALUES(?,?,?)')->execute([$s['id_siswa'], $j, TA]);
            $id = $pdo->lastInsertId();
            $pdo->prepare("INSERT INTO riwayat_status(id_pendaftaran,status_sebelumnya,status_baru,catatan) VALUES(?,NULL,'Menunggu','Pendaftaran dikirim')")->execute([$id]);
            $pdo->commit();
            flash('Pendaftaran berhasil. Nomor pendaftaran Anda: '.nomor(['tahun_ajaran'=>TA,'id_pendaftaran'=>$id]).'. Lanjutkan dengan mengunggah berkas.');
        } catch (PDOException $x) { $pdo->rollBack(); flash('Gagal mengirim pendaftaran.', 'danger'); }
    }
    go('siswa/pendaftaran.php');
}
$J = $pdo->query("SELECT j.*,(SELECT COUNT(*) FROM pendaftaran p WHERE p.id_jurusan=j.id_jurusan AND p.status='Diterima') terima FROM jurusan j WHERE aktif=1 ORDER BY kode_jurusan")->fetchAll();
top('Pendaftaran'); $lock = $d && $d['status'] != 'Menunggu'; ?>
<?php if ($d): ?><div class="alert alert-info">No. pendaftaran: <b><?= nomor($d) ?></b> &middot; Status: <?= badge($d['status']) ?></div><?php endif; ?>
<form method="post" class="card card-body">
<label class="form-label">Pilih Jurusan</label>
<select class="form-select mb-3" name="id_jurusan" required <?= $lock ? 'disabled' : '' ?>><option value="">- Pilih jurusan -</option>
<?php foreach ($J as $r): ?><option value="<?= $r['id_jurusan'] ?>" <?= $d && $d['id_jurusan']==$r['id_jurusan'] ? 'selected' : '' ?>><?= e($r['kode_jurusan'].' - '.$r['nama_jurusan']) ?> (kuota <?= $r['kuota'] ?>)</option><?php endforeach; ?>
</select>
<?php if ($lock): ?><div class="text-muted">Pilihan jurusan dikunci selama proses verifikasi.</div>
<?php else: ?><div><button class="btn btn-primary"><?= $d ? 'Ubah Jurusan' : 'Kirim Pendaftaran' ?></button></div><?php endif; ?>
</form>
<?php bottom();
