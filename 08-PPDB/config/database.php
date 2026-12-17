<?php
session_start();
$__root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$__app  = str_replace('\\', '/', realpath(__DIR__.'/..'));
define('BASE', rtrim(substr($__app, strlen($__root)), '/'));   // terdeteksi otomatis dari lokasi folder
const TA   = '2026/2027';   // tahun ajaran aktif
try {
    $pdo = new PDO('mysql:host=localhost;dbname=db_ppdb_smk;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $x) { die('Koneksi database gagal. Pastikan MySQL XAMPP aktif dan database.sql sudah diimpor.'); }

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function go($p){ header('Location: '.BASE.'/'.$p); exit; }
function need($role){ if (empty($_SESSION['u']) || $_SESSION['u']['role'] !== $role) go('auth/login.php'); }
function flash($m, $t='success'){ $_SESSION['f'] = [$m, $t]; }
function getflash(){ $f = $_SESSION['f'] ?? null; unset($_SESSION['f']); return $f; }
function nomor($r){ return 'PPDB-'.substr($r['tahun_ajaran'],0,4).'-'.str_pad($r['id_pendaftaran'],4,'0',STR_PAD_LEFT); }
function box($m, $ok=false){
    if (!$m) return ''; $m = (array)$m;
    return '<div style="padding:10px 14px;border-radius:8px;margin-bottom:14px;font-size:14px;background:'.($ok?'#e7f6ec;color:#166534':'#fdecea;color:#b42318').'">'.implode('<br>', array_map('e',$m)).'</div>';
}
function me($pdo){
    $s = $pdo->prepare('SELECT s.*,u.email FROM siswa s JOIN users u ON u.id_user=s.id_user WHERE s.id_user=?');
    $s->execute([$_SESSION['u']['id']]); return $s->fetch();
}
function daftar($pdo, $idSiswa){
    $s = $pdo->prepare('SELECT p.*,j.nama_jurusan,j.kode_jurusan FROM pendaftaran p JOIN jurusan j ON j.id_jurusan=p.id_jurusan WHERE p.id_siswa=? AND p.tahun_ajaran=?');
    $s->execute([$idSiswa, TA]); return $s->fetch();
}
function lengkap($s){
    foreach (['nisn','nama_lengkap','jenis_kelamin','tempat_lahir','tanggal_lahir','alamat','asal_sekolah','no_hp'] as $k) if (empty($s[$k])) return false;
    return true;
}
