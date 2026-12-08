<?php require 'config.php';
$u = akses('admin');
$roles = ['pelapor','petugas','admin'];
$err = '';
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD']=='POST') {
    cek_csrf();
    if (isset($_POST['hapus'])) {
        $h = (int)$_POST['hapus'];
        if ($h == $u['id']) $err = 'Tidak bisa menghapus akun sendiri.';
        elseif (q('SELECT id FROM complaints WHERE user_id=?', [$h])->num_rows) $err = 'Akun masih punya pengaduan. Hapus pengaduannya dulu.';
        else {
            $foto = q('SELECT foto FROM users WHERE id=?', [$h])->fetch_assoc()['foto'] ?? null;
            q('DELETE FROM users WHERE id=?', [$h]);
            if ($foto) @unlink(__DIR__.'/uploads/'.basename($foto));
            sukses('Akun dihapus', 'users.php');
        }
    } else {
    $nama = trim($_POST['nama']); $un = trim($_POST['username']); $pw = $_POST['password']; $role = $_POST['role'];
    if ($id == $u['id']) $role = 'admin'; // admin tidak boleh menurunkan role sendiri
    if ($nama==='' || $un==='' || !in_array($role,$roles) || (!$id && $pw==='')) $err = 'Data belum lengkap.';
    elseif (q('SELECT id FROM users WHERE username=? AND id<>?', [$un,$id])->num_rows) $err = 'Username sudah dipakai.';
    else {
        if ($id) q('UPDATE users SET nama=?,username=?,role=? WHERE id=?', [$nama,$un,$role,$id]);
        else { q("INSERT INTO users (nama,username,password,role) VALUES (?,?,'',?)", [$nama,$un,$role]); $baru = $db->insert_id; }
        if ($pw!=='') q('UPDATE users SET password=? WHERE id=?', [password_hash($pw, PASSWORD_DEFAULT), $id ?: $baru]);
        sukses('Akun berhasil disimpan', 'users.php');
    }
    }
}
$f = q('SELECT * FROM users WHERE id=?', [$id])->fetch_assoc() ?? ['nama'=>'','username'=>'','role'=>'pelapor'];
atas('Kelola akun', $u); ?>
<form method="post" class="kotak">
<?= csrf() ?><p class="err"><?= e($err) ?></p>
<label>Nama<input name="nama" value="<?= e($f['nama']) ?>" required></label>
<label>Username<input name="username" value="<?= e($f['username']) ?>" required></label>
<label>Password <?= $id?'(kosongkan jika tidak diubah)':'' ?><input type="password" name="password" <?= $id?'':'required' ?>></label>
<label>Role<select name="role"><?php foreach ($roles as $r): ?><option <?= $r==$f['role']?'selected':'' ?>><?= $r ?></option><?php endforeach ?></select></label>
<button><?= $id?'Simpan perubahan':'Tambah akun' ?></button>
</form>
<div class="gulir"><table><tr><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM users ORDER BY id') as $x): ?>
<tr><td><?= e($x['nama']) ?></td><td><?= e($x['username']) ?></td><td><?= e($x['role']) ?></td><td><a href="users.php?id=<?= $x['id'] ?>">Ubah</a>
<form method="post" onsubmit="return confirm('Hapus akun ini?')"><?= csrf() ?><input type="hidden" name="hapus" value="<?= $x['id'] ?>"><button>Hapus</button></form></td></tr>
<?php endforeach ?></table></div>
<?php bawah();
