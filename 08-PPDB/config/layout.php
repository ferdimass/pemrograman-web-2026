<?php
function badge($s){
    $c = ['Menunggu'=>'warning text-dark','Diverifikasi'=>'info text-dark','Diterima'=>'success','Ditolak'=>'danger'][$s] ?? 'secondary';
    return "<span class='badge bg-$c'>".e($s).'</span>';
}
function pbtn($a, $id, $label, $c='secondary', $confirm=''){
    return '<form method="post" class="d-inline"'.($confirm ? ' onsubmit="return confirm(\''.$confirm.'\')"' : '').'><input type="hidden" name="aksi" value="'.$a.'"><input type="hidden" name="id" value="'.(int)$id.'"><button class="btn btn-sm btn-outline-'.$c.'">'.$label.'</button></form> ';
}
function top($t){
    $u = $_SESSION['u'];
    $m = $u['role']=='admin'
        ? ['dashboard'=>'Dashboard','siswa'=>'Data Siswa','jurusan'=>'Jurusan','verifikasi'=>'Verifikasi & Seleksi','laporan'=>'Laporan']
        : ['dashboard'=>'Dashboard','biodata'=>'Biodata','pendaftaran'=>'Pendaftaran','upload_berkas'=>'Upload Berkas','status'=>'Status & Hasil'];
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($t).' | PPDB SMK Nusantara</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light">';
    echo '<nav class="navbar navbar-expand-lg navbar-dark bg-primary d-print-none"><div class="container"><a class="navbar-brand" href="'.BASE.'/index.php">SMK Nusantara</a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#n"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="n"><ul class="navbar-nav me-auto">';
    foreach ($m as $f=>$l) echo '<li class="nav-item"><a class="nav-link" href="'.BASE.'/'.$u['role'].'/'.$f.'.php">'.$l.'</a></li>';
    echo '</ul><span class="navbar-text me-3">'.e($u['nama']).'</span><a class="btn btn-light btn-sm" href="'.BASE.'/auth/logout.php">Logout</a></div></div></nav><main class="container py-4"><h1 class="h4 mb-3">'.e($t).'</h1>';
    if ($f = getflash()) echo "<div class='alert alert-$f[1]'>".e($f[0]).'</div>';
}
function bottom(){ echo '</main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>'; }
