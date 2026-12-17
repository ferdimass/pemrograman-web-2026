<?php
require __DIR__.'/config/database.php';
if (empty($_SESSION['u'])) { http_response_code(403); exit('Akses ditolak.'); }
$s = $pdo->prepare('SELECT b.nama_file,s.id_user FROM berkas b JOIN pendaftaran p ON p.id_pendaftaran=b.id_pendaftaran JOIN siswa s ON s.id_siswa=p.id_siswa WHERE b.id_berkas=?');
$s->execute([(int)($_GET['id'] ?? 0)]); $r = $s->fetch();
$f = $r ? __DIR__.'/uploads/'.basename($r['nama_file']) : '';
if (!$r || !is_file($f) || ($_SESSION['u']['role'] !== 'admin' && $r['id_user'] != $_SESSION['u']['id'])) { http_response_code(404); exit('Berkas tidak ditemukan.'); }
header('Content-Type: '.(new finfo(FILEINFO_MIME_TYPE))->file($f));
header('Content-Disposition: inline; filename="'.basename($f).'"');
readfile($f);
