<?php require 'config.php';
$u = akses();
$status = ['Baru','Diproses','Selesai'];
if ($_SERVER['REQUEST_METHOD']=='POST') {
    akses('petugas','admin'); cek_csrf();
    if (in_array($_POST['status'], $status))
        q('UPDATE complaints SET status=? WHERE id=?', [$_POST['status'], (int)$_POST['id']]);
    sukses('Status berhasil disimpan', 'pengaduan.php');
}
$milik = $u['role']=='pelapor';
$r = q('SELECT c.*, us.nama, k.nama_kategori FROM complaints c
        JOIN users us ON us.id=c.user_id JOIN categories k ON k.id=c.category_id '
        .($milik?'WHERE c.user_id=? ':'').'ORDER BY c.id DESC', $milik?[$u['id']]:[]);
atas('Daftar pengaduan', $u); ?>
<div class="gulir"><table>
<tr><th>Nomor</th><th>Tanggal</th><th>Pelapor</th><th>Kategori</th><th>Pengaduan</th><th>Status</th></tr>
<?php foreach ($r as $c): ?>
<tr><td><?= e($c['nomor_pengaduan']) ?></td><td><?= e($c['tanggal']) ?></td><td><?= e($c['nama']) ?></td><td><?= e($c['nama_kategori']) ?></td>
<td><b><?= e($c['judul']) ?></b><br><?= nl2br(e($c['isi'])) ?>
<?php if (!empty($c['bukti'])): ?><br><a href="bukti.php?id=<?= $c['id'] ?>" target="_blank">Lihat bukti</a><?php endif ?></td><td>
<?php if (in_array($u['role'], ['petugas','admin'])): ?>
<form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
<select name="status"><?php foreach ($status as $s): ?><option <?= $s==$c['status']?'selected':'' ?>><?= $s ?></option><?php endforeach ?></select>
<button>Simpan</button></form>
<?php else: ?><span class="label <?= e($c['status']) ?>"><?= e($c['status']) ?></span><?php endif ?>
</td></tr>
<?php endforeach ?>
<?php if (!$r->num_rows): ?><tr><td colspan="6">Belum ada pengaduan.</td></tr><?php endif ?>
</table></div>
<?php bawah();
