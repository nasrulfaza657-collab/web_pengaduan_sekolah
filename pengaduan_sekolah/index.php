<?php require 'config.php';
if (!empty($_SESSION['uid'])) go('dashboard.php');
$err = '';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    cek_csrf();
    $u = q('SELECT * FROM users WHERE username=?', [trim($_POST['username'])])->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        go('dashboard.php');
    }
    $err = 'Username atau password salah.';
}
atas('Login pengaduan sekolah'); ?>
<form method="post" class="kotak">
<?= csrf() ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif ?>
<label>Username<input name="username" required></label>
<label>Password<input type="password" name="password" required></label>
<button>Masuk</button>
<?php if (isset($_GET['daftar'])): ?><p>Pendaftaran berhasil, silakan login.</p><?php endif ?>
<p>Belum punya akun? <a href="register.php">Daftar</a></p>
</form>
<?php bawah();
