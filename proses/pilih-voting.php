<?php
require_once __DIR__.'/../config/koneksi.php';
require_login();
$id=(int)($_GET['id']??0);$s=$pdo->prepare("SELECT * FROM kontestan WHERE id=?");$s->execute([$id]);$k=$s->fetch();
if(!$k){flash('danger','Kontestan tidak ditemukan.');redirect('../pages/kontestan.php');}
$period=active_period($pdo);
if(!$period){flash('warning','Voting sedang tidak aktif atau di luar periode.');redirect('../pages/kontestan.php');}
if(has_voted($pdo,(int)$_SESSION['user']['id'],$k['kategori'])){flash('warning','Anda sudah memilih kategori '.$k['kategori'].'.');redirect('../pages/klasemen.php?kategori='.$k['kategori']);}
$pageTitle='Konfirmasi Voting';$base='../';require '../includes/header.php';
?>
<section class="section-space"><div class="container"><div class="panel p-4 mx-auto" style="max-width:600px"><div class="section-kicker">Konfirmasi pilihan</div><h2 class="section-title">Pastikan pilihan Anda</h2><div class="d-flex gap-3 align-items-center my-4"><?php if($k['foto']&&is_file(__DIR__.'/../uploads/'.$k['foto'])): ?><img src="../uploads/<?= e($k['foto']) ?>" class="rounded-3" style="width:100px;height:120px;object-fit:cover"><?php else: ?><div class="candidate-placeholder rounded-3" style="width:100px;height:120px">KS</div><?php endif; ?><div><span class="tag-category"><?= e($k['kategori']) ?></span><h4 class="mt-2 mb-1"><?= e($k['nama']) ?></h4><small class="muted">Nomor <?= e($k['nomor_peserta']) ?></small></div></div><div class="alert alert-warning small">Setiap akun hanya dapat memilih satu kontestan untuk kategori <?= e($k['kategori']) ?>. Suara yang sudah dikirim tidak dapat diubah.</div>
<form method="post" action="simpan-voting.php" data-confirm-submit="Kirim suara untuk <?= e($k['nama']) ?>? Pilihan tidak dapat diubah."><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="kontestan_id" value="<?= (int)$k['id'] ?>"><button class="btn btn-gold w-100">Ya, Kirim Suara</button><a class="btn btn-link w-100 mt-2" href="../pages/kontestan.php">Batalkan</a></form></div></div></section>
<?php require '../includes/footer.php'; ?>
