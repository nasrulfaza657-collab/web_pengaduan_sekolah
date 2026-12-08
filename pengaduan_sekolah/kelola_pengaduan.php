<?php require 'config.php';
$u = akses('admin'); $err = '';
$id = (int)($_GET['id'] ?? 0);
$status = ['Baru','Diproses','Selesai'];
function hapus_bukti($id) {
    $b = q('SELECT bukti FROM complaints WHERE id=?', [$id])->fetch_assoc()['bukti'] ?? null;
    if ($b) @unlink(__DIR__.'/bukti/'.basename($b));
}
if ($_SERVER['REQUEST_METHOD']=='POST') {
    cek_csrf();
    // app.js menonaktifkan tombol, jadi id yang dihapus dikirim lewat input tersembunyi
    if (isset($_POST['hapus'])) {
        $h = (int)$_POST['hapus'];
        hapus_bukti($h); q('DELETE FROM complaints WHERE id=?', [$h]);
        sukses('Pengaduan dihapus', 'kelola_pengaduan.php');
    }
    $data = [(int)$_POST['user_id'], (int)$_POST['category_id'], trim($_POST['judul']), trim($_POST['isi']), $_POST['status']];
    if ($data[2]==='' || $data[3]==='' || !in_array($data[4], $status)
        || !q('SELECT id FROM users WHERE id=?', [$data[0]])->num_rows
        || !q('SELECT id FROM categories WHERE id=?', [$data[1]])->num_rows) $err = 'Data belum lengkap.';
    else {
        if ($id) {
            q('UPDATE complaints SET user_id=?,category_id=?,judul=?,isi=?,status=? WHERE id=?', [...$data, $id]);
            if (isset($_POST['buang_bukti'])) { hapus_bukti($id); q('UPDATE complaints SET bukti=NULL WHERE id=?', [$id]); }
        } else {
            q('INSERT INTO complaints (user_id,category_id,judul,isi,status,nomor_pengaduan,tanggal) VALUES (?,?,?,?,?,?,NOW())', [...$data, uniqid('tmp')]);
            $baru = $db->insert_id;
            q('UPDATE complaints SET nomor_pengaduan=? WHERE id=?', [sprintf('PGD-%s-%04d', date('Ymd'), $baru), $baru]);
        }
        sukses('Pengaduan disimpan', 'kelola_pengaduan.php');
    }
}
$f = q('SELECT * FROM complaints WHERE id=?', [$id])->fetch_assoc();
function opsi($v, $teks, $pilih) { echo '<option value="'.e($v).'"'.($v==$pilih?' selected':'').'>'.e($teks).'</option>'; }
atas('Kelola pengaduan', $u); ?>
<form method="post" class="kotak"><?= csrf() ?><p class="err"><?= e($err) ?></p>
<label>Pelapor<select name="user_id"><?php foreach (q('SELECT id,nama FROM users ORDER BY nama') as $x) opsi($x['id'], $x['nama'], $f['user_id'] ?? 0) ?></select></label>
<label>Kategori<select name="category_id"><?php foreach (q('SELECT * FROM categories') as $x) opsi($x['id'], $x['nama_kategori'], $f['category_id'] ?? 0) ?></select></label>
<label>Judul<input name="judul" maxlength="150" value="<?= e($f['judul'] ?? '') ?>" required></label>
<label>Isi<textarea name="isi" required><?= e($f['isi'] ?? '') ?></textarea></label>
<label>Status<select name="status"><?php foreach ($status as $s) opsi($s, $s, $f['status'] ?? 'Baru') ?></select></label>
<?php if (!empty($f['bukti'])): ?><p><a href="bukti.php?id=<?= $id ?>" target="_blank">Lihat bukti</a></p><label><input type="checkbox" name="buang_bukti"> Hapus bukti</label><?php endif ?>
<button><?= $f ? 'Simpan perubahan' : 'Tambah pengaduan' ?></button></form>
<div class="gulir"><table><tr><th>Nomor</th><th>Judul</th><th>Status</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM complaints ORDER BY id DESC') as $c): ?>
<tr><td><?= e($c['nomor_pengaduan']) ?></td><td><?= e($c['judul']) ?></td><td><?= e($c['status']) ?></td><td><a href="kelola_pengaduan.php?id=<?= $c['id'] ?>">Ubah</a>
<form method="post" onsubmit="return confirm('Hapus pengaduan ini?')"><?= csrf() ?><input type="hidden" name="hapus" value="<?= $c['id'] ?>"><button>Hapus</button></form></td></tr>
<?php endforeach ?></table></div>
<?php bawah();
