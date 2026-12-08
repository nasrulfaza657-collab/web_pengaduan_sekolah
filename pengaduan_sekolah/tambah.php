<?php require 'config.php';
$u = akses('pelapor','petugas','admin');
$err = '';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    cek_csrf();
    $kat = (int)$_POST['category_id']; $judul = trim($_POST['judul']); $isi = trim($_POST['isi']);
    if ($judul==='' || $isi==='' || !q('SELECT id FROM categories WHERE id=?', [$kat])->num_rows) {
        $err = 'Lengkapi kategori, judul, dan isi.';
    } else {
        $bukti = null;
        $f = $_FILES['bukti'];
        if ($f['error'] != UPLOAD_ERR_NO_FILE) { // bukti bersifat opsional
            $info = $f['error']==UPLOAD_ERR_OK ? @getimagesize($f['tmp_name']) : false;
            $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$info['mime'] ?? ''] ?? null;
            if (!$ext || $f['size'] > 2*1024*1024) $err = 'Bukti harus JPG, PNG, atau WEBP, maksimal 2 MB.';
            else {
                $bukti = bin2hex(random_bytes(12)).'.'.$ext;
                if (!move_uploaded_file($f['tmp_name'], __DIR__.'/bukti/'.$bukti)) $err = 'Bukti gagal disimpan.';
            }
        }
        if (!$err) {
        // nomor sementara, lalu diganti nomor berdasarkan id
        q("INSERT INTO complaints (nomor_pengaduan,user_id,category_id,judul,isi,tanggal,status) VALUES (?,?,?,?,?,NOW(),'Baru')",
          [uniqid('tmp'), $u['id'], $kat, $judul, $isi]);
        $id = $db->insert_id;
        q('UPDATE complaints SET nomor_pengaduan=? WHERE id=?', [sprintf('PGD-%s-%04d', date('Ymd'), $id), $id]);
        if ($bukti) q('UPDATE complaints SET bukti=? WHERE id=?', [$bukti, $id]);
        sukses('Pengaduan berhasil dikirim', 'pengaduan.php');
        }
    }
}
atas('Buat pengaduan', $u); ?>
<form method="post" class="kotak" enctype="multipart/form-data">
<?= csrf() ?><p class="err"><?= e($err) ?></p>
<label>Kategori<select name="category_id" required>
<?php foreach (q('SELECT * FROM categories ORDER BY nama_kategori') as $k): ?><option value="<?= $k['id'] ?>"><?= e($k['nama_kategori']) ?></option><?php endforeach ?>
</select></label>
<label>Judul<input name="judul" maxlength="150" required></label>
<label>Isi pengaduan<textarea name="isi" rows="5" required></textarea></label>
<label>Gambar bukti (opsional, maks. 2 MB)<input type="file" name="bukti" accept="image/jpeg,image/png,image/webp"></label>
<button>Kirim pengaduan</button>
</form>
<?php bawah();
