<?php require 'config.php';
$u = akses(); $err = '';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    cek_csrf(); $nama=trim($_POST['nama']??''); $un=trim($_POST['username']??''); $pw=$_POST['password']??'';
    if ($nama==='' || $un==='') $err='Nama dan username wajib diisi.';
    elseif (!password_verify($_POST['lama']??'', $u['password'])) $err='Password saat ini salah.';
    elseif ($pw!=='' && strlen($pw)<6) $err='Password baru minimal 6 karakter.';
    elseif ($pw!==($_POST['ulangi']??'')) $err='Konfirmasi password baru tidak sama.';
    elseif (q('SELECT id FROM users WHERE username=? AND id<>?',[$un,$u['id']])->num_rows) $err='Username sudah dipakai.';
    else {
        $foto=$u['foto']??null;
        if (!empty($_FILES['foto']['name'])) {
            $ext=strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));
            $allowed=['jpg','jpeg','png','webp'];
            if (!in_array($ext,$allowed) || $_FILES['foto']['error']!==UPLOAD_ERR_OK || !in_array(@getimagesize($_FILES['foto']['tmp_name'])['mime'] ?? '', ['image/jpeg','image/png','image/webp']) || $_FILES['foto']['size']>2*1024*1024) $err='Foto harus JPG, PNG, atau WEBP maksimal 2 MB.';
            else { if(!is_dir('uploads')) mkdir('uploads',0755,true); $namaFoto='user_'.$u['id'].'_'.bin2hex(random_bytes(4)).'.'.$ext; if(move_uploaded_file($_FILES['foto']['tmp_name'],'uploads/'.$namaFoto)){ if($foto && is_file('uploads/'.$foto)) @unlink('uploads/'.$foto); $foto=$namaFoto; } else $err='Gagal mengunggah foto.'; }
        }
        if(!$err){ q('UPDATE users SET nama=?,username=?,foto=? WHERE id=?',[$nama,$un,$foto,$u['id']]); if($pw!=='') q('UPDATE users SET password=? WHERE id=?',[password_hash($pw,PASSWORD_DEFAULT),$u['id']]); sukses('Profil berhasil disimpan', 'profil.php'); }
    }
    $u['nama']=$nama; $u['username']=$un;
}
atas('Profil & Pengaturan',$u); ?>
<div class="profile-grid"><section class="profile-card">
<?php if(!empty($u['foto'])): ?><img class="profile-photo" src="uploads/<?= e($u['foto']) ?>" alt="Foto profil"><?php else: ?><div class="profile-initial"><?= e(strtoupper(substr($u['nama'],0,1))) ?></div><?php endif ?>
<h3><?= e($u['nama']) ?></h3><p>@<?= e($u['username']) ?></p><span class="role-pill"><?= e(ucfirst($u['role'])) ?></span>
</section><form method="post" enctype="multipart/form-data" class="kotak">
<h2 class="form-title">Informasi profil</h2><?= csrf() ?>
<?php if($err): ?><p class="err"><?= e($err) ?></p><?php endif ?>
<?php if(isset($_GET['ok'])): ?><p class="success">✓ Profil berhasil diperbarui.</p><?php endif ?>
<label>Foto profil <input type="file" name="foto" accept="image/png,image/jpeg,image/webp"><small style="color:#8292ad">Format JPG, PNG, WEBP · Maksimal 2 MB</small></label>
<label>Nama lengkap<input name="nama" maxlength="100" value="<?= e($u['nama']) ?>" required></label>
<label>Username<input name="username" maxlength="50" value="<?= e($u['username']) ?>" required></label>
<h2 class="form-title" style="margin-top:26px">Keamanan akun</h2>
<label>Password saat ini<input type="password" name="lama" required></label>
<label>Password baru <small style="color:#8292ad">(kosongkan jika tidak ingin mengganti)</small><input type="password" name="password" minlength="6"></label>
<label>Ulangi password baru<input type="password" name="ulangi"></label>
<button type="submit">Simpan perubahan</button></form></div>
<?php bawah();
