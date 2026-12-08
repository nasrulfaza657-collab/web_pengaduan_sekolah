<?php require 'config.php';
$u = akses();
$milik = $u['role']=='pelapor';
$r = q('SELECT status, COUNT(*) n FROM complaints'.($milik?' WHERE user_id=?':'').' GROUP BY status', $milik?[$u['id']]:[]);
$n = ['Baru'=>0,'Diproses'=>0,'Selesai'=>0];
foreach ($r as $x) $n[$x['status']] = $x['n'];
atas('Dashboard '.ucfirst($u['role']), $u); ?>
<div class="welcome-strip" style="margin-bottom:20px;padding:18px 22px;border:1px solid #2b3b58;border-radius:14px;background:linear-gradient(110deg,#182b4a,#142136);color:#cbd7ec"><b style="color:#fff">Halo, <?= e($u['nama']) ?> 👋</b><div style="color:#91a0b8;margin-top:5px"><?= $milik?'Berikut ringkasan pengaduan yang telah kamu kirim.':'Pantau seluruh pengaduan dan perkembangan layanan sekolah di sini.' ?></div></div>
<div class="ringkas">
<?php foreach ($n as $s=>$j): ?><div class="<?= $s ?>"><strong><?= $j ?></strong><?= $s ?></div><?php endforeach ?>
</div>
<?php bawah();
