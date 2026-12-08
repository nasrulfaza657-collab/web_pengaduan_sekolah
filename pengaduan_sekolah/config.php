<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'pengaduan_sekolah');
$db->set_charset('utf8mb4');

function q($sql, $p = []) {
    global $db;
    $s = $db->prepare($sql);
    if ($p) $s->bind_param(str_repeat('s', count($p)), ...$p);
    $s->execute();
    return $s->get_result();
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function go($url) { header("Location: $url"); exit; }
function token() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf() { return '<input type="hidden" name="csrf" value="'.token().'">'; }
function cek_csrf() {
    if (!hash_equals(token(), $_POST['csrf'] ?? '')) { http_response_code(403); exit('Token tidak valid.'); }
}
// Wajib login, dan (opsional) hanya untuk role tertentu
function akses(...$roles) {
    if (empty($_SESSION['uid'])) go('index.php');
    $u = q('SELECT * FROM users WHERE id=?', [$_SESSION['uid']])->fetch_assoc();
    if (!$u) go('logout.php');
    if ($roles && !in_array($u['role'], $roles)) { http_response_code(403); exit('403 - Akses ditolak. <a href="dashboard.php">Kembali</a>'); }
    return $u;
}
function sukses($pesan, $url) { $_SESSION['sukses'] = $pesan; go($url); }
function atas($judul, $u = null) {
    $foto = ($u && !empty($u['foto'])) ? 'uploads/'.e($u['foto']) : '';
    $inisial = $u ? strtoupper(substr($u['nama'], 0, 1)) : 'P';
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#090f1d"><title>'.e($judul).' · AduanKita</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css?v=4"></head><body>';
    if ($u) {
        echo '<aside class="sidebar"><a class="brand" href="dashboard.php"><span class="brand-mark">A</span><span>Aduan<span class="brand-light">Kita</span><small>PORTAL LAYANAN SEKOLAH</small></span></a><div class="nav-caption">MENU UTAMA</div><a class="nav-link" href="dashboard.php"><span>▦</span> Dashboard</a><a class="nav-link" href="pengaduan.php"><span>▤</span> Daftar Pengaduan</a>';
        if ($u['role']!='pelapor') echo '<a class="nav-link" href="laporan.php"><span>▤</span> Laporan</a>';
        echo '<a class="nav-link" href="tambah.php"><span>＋</span> Buat Pengaduan</a>';
        if ($u['role']=='admin') echo '<a class="nav-link" href="users.php"><span>♙</span> Kelola Pengguna</a><a class="nav-link" href="kategori.php"><span>▥</span> Kelola Kategori</a><a class="nav-link" href="kelola_pengaduan.php"><span>✎</span> Kelola Pengaduan</a>';
        echo '<div class="nav-caption nav-bottom-caption">AKUN</div><a class="nav-link" href="profil.php"><span>⚙</span> Profil & Pengaturan</a><a class="nav-link logout-link" href="logout.php"><span>↪</span> Keluar</a><div class="sidebar-foot"><span class="online-dot"></span> Sistem berjalan normal</div></aside><div class="app-main"><header class="topbar"><div class="mobile-brand">Aduan<span>Kita</span></div><div class="breadcrumb">Portal Sekolah <span>/</span> '.e($judul).'</div><a class="user-chip" href="profil.php">';
        if ($foto) echo '<img src="'.$foto.'" alt="Foto profil">'; else echo '<span class="avatar-fallback">'.e($inisial).'</span>';
        echo '<span class="user-meta"><b>'.e($u['nama']).'</b><small>'.e(ucfirst($u['role'])).'</small></span><span class="chevron">⌄</span></a></header><main><div class="page-heading"><div><div class="eyebrow">PORTAL PENGADUAN SEKOLAH</div><h1>'.e($judul).'</h1><p>Kelola dan pantau layanan pengaduan sekolah dengan mudah.</p></div><div class="date-pill">◷ &nbsp; '.date('d M Y').'</div></div>';
    } else {
        echo '<main class="auth-main"><a class="auth-brand" href="index.php"><span class="brand-mark">A</span> Aduan<span class="brand-light">Kita</span></a>';
    }
}
function bawah() {
    if (!empty($_SESSION['sukses'])) {
        echo '<div class="sukses" role="status"><i>&#10003;</i><b>'.e($_SESSION['sukses']).'</b></div>';
        unset($_SESSION['sukses']);
    }
    echo '</main></div><script src="app.js?v=2"></script></body></html>'; }
