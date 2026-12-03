<?php
require_once __DIR__.'/../config/koneksi.php';require_admin();verify_csrf();
$id=(int)($_POST['id']??0);$s=$pdo->prepare("SELECT foto FROM kontestan WHERE id=?");$s->execute([$id]);$k=$s->fetch();
if($k){$d=$pdo->prepare("DELETE FROM kontestan WHERE id=?");$d->execute([$id]);if($k['foto']&&is_file(__DIR__.'/../uploads/'.$k['foto']))unlink(__DIR__.'/../uploads/'.$k['foto']);flash('success','Kontestan berhasil dihapus.');}else flash('warning','Kontestan tidak ditemukan.');
redirect('kontestan.php');
