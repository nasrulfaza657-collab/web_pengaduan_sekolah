<?php require 'config.php';
$u = akses('admin'); $err = '';
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD']=='POST') {
    cek_csrf();
    if (isset($_POST['hapus'])) {
        $h = (int)$_POST['hapus'];
        if (q('SELECT id FROM complaints WHERE category_id=?', [$h])->num_rows) $err = 'Kategori masih dipakai pengaduan.';
        else { q('DELETE FROM categories WHERE id=?', [$h]); sukses('Kategori dihapus', 'kategori.php'); }
    } else {
        $nama = trim($_POST['nama']);
        if ($nama==='') $err = 'Nama kategori wajib diisi.';
        else {
            if ($id) q('UPDATE categories SET nama_kategori=? WHERE id=?', [$nama, $id]);
            else q('INSERT INTO categories (nama_kategori) VALUES (?)', [$nama]);
            sukses('Kategori disimpan', 'kategori.php');
        }
    }
}
$f = q('SELECT * FROM categories WHERE id=?', [$id])->fetch_assoc();
atas('Kelola kategori', $u); ?>
<form method="post" class="kotak"><?= csrf() ?><p class="err"><?= e($err) ?></p>
<label>Nama kategori<input name="nama" maxlength="100" value="<?= e($f['nama_kategori'] ?? '') ?>" required></label>
<button><?= $f ? 'Simpan perubahan' : 'Tambah kategori' ?></button></form>
<div class="gulir"><table><tr><th>Kategori</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM categories ORDER BY nama_kategori') as $k): ?>
<tr><td><?= e($k['nama_kategori']) ?></td><td><a href="kategori.php?id=<?= $k['id'] ?>">Ubah</a>
<form method="post" onsubmit="return confirm('Hapus kategori ini?')"><?= csrf() ?><input type="hidden" name="hapus" value="<?= $k['id'] ?>"><button>Hapus</button></form></td></tr>
<?php endforeach ?></table></div>
<?php bawah();
