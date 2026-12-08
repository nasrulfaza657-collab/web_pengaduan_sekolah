<?php require 'config.php';
$u = akses('petugas','admin');
$jenis = $_GET['jenis'] ?? 'pengaduan';
$daftar = ['pengaduan'=>'Laporan Pengaduan', 'kategori'=>'Rekap per Kategori', 'status'=>'Rekap per Status'];
if ($u['role']=='admin') $daftar['akun'] = 'Laporan Akun';
if (!isset($daftar[$jenis])) $jenis = 'pengaduan';
$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$st = $_GET['status'] ?? '';
$w = 'DATE(c.tanggal) BETWEEN ? AND ?'; $p = [$dari, $sampai];
if (in_array($st, ['Baru','Diproses','Selesai'])) { $w .= ' AND c.status=?'; $p[] = $st; }

if ($jenis=='pengaduan') {
    $kolom = ['Nomor','Tanggal','Pembuat','Kategori','Judul','Isi','Status'];
    $r = q("SELECT c.nomor_pengaduan, c.tanggal, us.nama, k.nama_kategori, c.judul, c.isi, c.status FROM complaints c
            JOIN users us ON us.id=c.user_id JOIN categories k ON k.id=c.category_id WHERE $w ORDER BY c.tanggal", $p);
} elseif ($jenis=='kategori') {
    $kolom = ['Kategori','Jumlah'];
    $r = q("SELECT k.nama_kategori, COUNT(c.id) FROM categories k LEFT JOIN complaints c ON c.category_id=k.id AND $w GROUP BY k.id, k.nama_kategori", $p);
} elseif ($jenis=='status') {
    $kolom = ['Status','Jumlah'];
    $r = q("SELECT c.status, COUNT(*) FROM complaints c WHERE $w GROUP BY c.status", $p);
} else {
    $kolom = ['Nama','Username','Role'];
    $r = q('SELECT nama, username, role FROM users ORDER BY role, nama');
}
atas($daftar[$jenis], $u); ?>
<style>@media print{.sidebar,.topbar,header,nav,aside,.tanpa-cetak{display:none!important}body,main,div,table,th,td,h1,p{background:#fff!important;color:#000!important;margin-left:0!important;box-shadow:none!important;animation:none!important}th,td{border:1px solid #000}}</style>
<form method="get" class="kotak tanpa-cetak">
<label>Jenis laporan<select name="jenis"><?php foreach ($daftar as $k=>$t): ?><option value="<?= $k ?>" <?= $k==$jenis?'selected':'' ?>><?= $t ?></option><?php endforeach ?></select></label>
<label>Dari tanggal<input type="date" name="dari" value="<?= e($dari) ?>"></label>
<label>Sampai tanggal<input type="date" name="sampai" value="<?= e($sampai) ?>"></label>
<label>Status<select name="status"><option value="">Semua</option><?php foreach (['Baru','Diproses','Selesai'] as $s): ?><option <?= $s==$st?'selected':'' ?>><?= $s ?></option><?php endforeach ?></select></label>
<button>Tampilkan</button>
<button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
</form>
<p><b>Sistem Pengaduan Layanan Sekolah</b><br>
<?= $jenis=='akun' ? 'Data akun' : 'Periode '.e($dari).' s.d. '.e($sampai).', status: '.e($st ?: 'Semua') ?><br>Dicetak oleh <?= e($u['nama']) ?> pada <?= date('d-m-Y') ?></p>
<div class="gulir"><table><tr><?php foreach ($kolom as $k): ?><th><?= $k ?></th><?php endforeach ?></tr>
<?php foreach ($r->fetch_all(MYSQLI_NUM) as $baris): ?><tr><?php foreach ($baris as $v): ?><td><?= e($v) ?></td><?php endforeach ?></tr><?php endforeach ?>
<?php if (!$r->num_rows): ?><tr><td colspan="<?= count($kolom) ?>">Tidak ada data.</td></tr><?php endif ?>
</table></div>
<?php bawah();
