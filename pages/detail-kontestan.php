<?php
require_once __DIR__ . '/../config/koneksi.php';
$id=(int)($_GET['id']??0);$stmt=$pdo->prepare("SELECT * FROM kontestan WHERE id=?");$stmt->execute([$id]);$k=$stmt->fetch();
if(!$k){http_response_code(404);exit('Kontestan tidak ditemukan.');}
$pageTitle='Detail '.$k['nama'];$base='../';require '../includes/header.php';
?>
<section class="section-space"><div class="container"><a href="kontestan.php" class="text-decoration-none muted"><i class="bi bi-arrow-left"></i> Kembali ke kontestan</a><div class="row g-4 mt-2 align-items-start">
<div class="col-lg-5"><?php if($k['foto']&&is_file(__DIR__.'/../uploads/'.$k['foto'])): ?><img class="detail-photo" src="../uploads/<?= e($k['foto']) ?>" alt="<?= e($k['nama']) ?>"><?php else: ?><div class="candidate-placeholder rounded-4" style="height:430px"><i class="bi bi-person"></i></div><?php endif; ?></div>
<div class="col-lg-7"><span class="tag-category"><?= e($k['kategori']) ?> · Nomor <?= e($k['nomor_peserta']) ?></span><h1 class="section-title display-5 mt-3"><?= e($k['nama']) ?></h1><p class="muted"><?= e($k['asal_instansi']) ?></p><div class="panel p-4 mt-4">
<h5>Profil</h5><p><?= nl2br(e($k['deskripsi']??'Belum ada deskripsi.')) ?></p>
<?php if($k['tempat_lahir']||$k['tanggal_lahir']): ?><p><strong>Tempat, tanggal lahir:</strong> <?= e($k['tempat_lahir']) ?> <?= $k['tanggal_lahir']?'· '.date('d-m-Y',strtotime($k['tanggal_lahir'])):'' ?></p><?php endif; ?>
<hr><h5>Visi</h5><p><?= nl2br(e($k['visi']??'-')) ?></p><h5>Misi</h5><p><?= nl2br(e($k['misi']??'-')) ?></p><h5>Prestasi</h5><p><?= nl2br(e($k['prestasi']??'-')) ?></p>
<a href="../proses/pilih-voting.php?id=<?= (int)$k['id'] ?>" class="btn btn-gold mt-2">Dukung Kontestan Ini</a>
</div></div></div></div></section>
<?php require '../includes/footer.php'; ?>
