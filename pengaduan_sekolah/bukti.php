<?php require 'config.php';
$u = akses();
$c = q('SELECT user_id, bukti FROM complaints WHERE id=?', [(int)($_GET['id'] ?? 0)])->fetch_assoc();
if (!$c || !$c['bukti'] || ($u['role']=='pelapor' && $c['user_id']!=$u['id'])) { http_response_code(404); exit('Bukti tidak ditemukan.'); }
$path = __DIR__.'/bukti/'.basename($c['bukti']);
if (!is_file($path)) { http_response_code(404); exit('Bukti tidak ditemukan.'); }
header('Content-Type: '.getimagesize($path)['mime']);
header('X-Content-Type-Options: nosniff');
readfile($path);
