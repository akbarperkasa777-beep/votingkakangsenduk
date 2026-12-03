<?php
require_once __DIR__.'/../config/koneksi.php';
require_login();verify_csrf();
$userId=(int)$_SESSION['user']['id'];$kontestanId=(int)($_POST['kontestan_id']??0);
try{
 $pdo->beginTransaction();
 $s=$pdo->prepare("SELECT * FROM kontestan WHERE id=? FOR UPDATE");$s->execute([$kontestanId]);$k=$s->fetch();
 if(!$k)throw new RuntimeException('Kontestan tidak ditemukan.');
 $period=$pdo->query("SELECT id FROM periode_voting WHERE status='Aktif' AND NOW() BETWEEN tanggal_mulai AND tanggal_selesai ORDER BY id DESC LIMIT 1 FOR UPDATE")->fetch();
 if(!$period)throw new RuntimeException('Periode voting tidak aktif.');
 $check=$pdo->prepare("SELECT id FROM voting WHERE user_id=? AND kategori=?");$check->execute([$userId,$k['kategori']]);
 if($check->fetch())throw new RuntimeException('Anda sudah memberikan suara pada kategori '.$k['kategori'].'.');
 $ins=$pdo->prepare("INSERT INTO voting(user_id,kontestan_id,kategori) VALUES(?,?,?)");$ins->execute([$userId,$kontestanId,$k['kategori']]);
 $pdo->commit();flash('success','Voting berhasil disimpan. Terima kasih telah berpartisipasi.');
 redirect('../pages/klasemen.php?kategori='.$k['kategori']);
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('danger',$e instanceof PDOException?'Voting gagal diproses. Pastikan Anda belum memilih kategori ini.':$e->getMessage());redirect('../pages/kontestan.php');}
