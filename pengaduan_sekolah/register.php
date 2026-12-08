<?php require 'config.php';
if (!empty($_SESSION['uid'])) go('dashboard.php');
$err = ''; $nama = ''; $un = '';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    cek_csrf();
    $nama = trim($_POST['nama']); $un = trim($_POST['username']); $pw = $_POST['password'];
    if ($nama==='' || $un==='') $err = 'Nama dan username wajib diisi.';
    elseif (strlen($pw) < 6) $err = 'Password minimal 6 karakter.';
    elseif ($pw !== $_POST['ulangi']) $err = 'Konfirmasi password tidak sama.';
    elseif (q('SELECT id FROM users WHERE username=?', [$un])->num_rows) $err = 'Username sudah dipakai.';
    else {
        // pendaftaran mandiri selalu menjadi pelapor
        q("INSERT INTO users (nama,username,password,role) VALUES (?,?,?,'pelapor')", [$nama, $un, password_hash($pw, PASSWORD_DEFAULT)]);
        sukses('Pendaftaran berhasil, silakan login', 'index.php');
    }
}
atas('Daftar akun pelapor'); ?>
<form method="post" class="kotak">
<?= csrf() ?><p class="err"><?= e($err) ?></p>
<label>Nama<input name="nama" maxlength="100" value="<?= e($nama) ?>" required></label>
<label>Username<input name="username" maxlength="50" value="<?= e($un) ?>" required></label>
<label>Password<input type="password" name="password" minlength="6" required></label>
<label>Ulangi password<input type="password" name="ulangi" required></label>
<button>Daftar</button>
<p>Sudah punya akun? <a href="index.php">Login</a></p>
</form>
<?php bawah();
