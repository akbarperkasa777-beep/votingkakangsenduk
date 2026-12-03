<?php
require_once __DIR__ . '/../config/koneksi.php';
$pageTitle='Klasemen';$base='../';$kategori=$_GET['kategori']??'Kakang';
if(!in_array($kategori,['Kakang','Senduk'],true))$kategori='Kakang';
$stmt=$pdo->prepare("SELECT k.id,k.nama,k.nomor_peserta,k.kategori,k.foto,k.asal_instansi,COUNT(v.id) total_suara FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id WHERE k.kategori=? GROUP BY k.id ORDER BY total_suara DESC,k.nomor_peserta ASC");
$stmt->execute([$kategori]);$rows=$stmt->fetchAll();$total=array_sum(array_column($rows,'total_suara'));
require '../includes/header.php';
?>
<section class="section-space"><div class="container"><div class="section-kicker">Perolehan suara</div><h1 class="section-title display-5">Klasemen Sementara</h1><p class="muted">Ranking diperbarui berdasarkan data voting yang tersimpan.</p>
<div class="d-flex gap-2 my-4"><a class="btn <?= $kategori==='Kakang'?'btn-dark':'btn-outline-dark' ?>" href="?kategori=Kakang">Kakang</a><a class="btn <?= $kategori==='Senduk'?'btn-dark':'btn-outline-dark' ?>" href="?kategori=Senduk">Senduk</a></div>
<div class="panel p-3 p-md-4"><div class="d-flex justify-content-between mb-3"><strong>Total suara <?= e($kategori) ?></strong><span class="badge text-bg-secondary"><?= $total ?> suara</span></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Rank</th><th>Kontestan</th><th>Suara</th><th>Persentase</th></tr></thead><tbody>
<?php foreach($rows as $i=>$r):$pct=$total?round($r['total_suara']/$total*100,1):0; ?><tr><td class="fw-bold">#<?= $i+1 ?></td><td><div class="d-flex align-items-center gap-3"><?php if($r['foto']&&is_file(__DIR__.'/../uploads/'.$r['foto'])): ?><img src="../uploads/<?= e($r['foto']) ?>" class="rounded-circle" style="width:46px;height:46px;object-fit:cover"><?php else: ?><div class="stat-icon"> <i class="bi bi-person"></i></div><?php endif; ?><div><div class="fw-semibold"><?= e($r['nama']) ?></div><small class="muted">No. <?= e($r['nomor_peserta']) ?> · <?= e($r['asal_instansi']) ?></small></div></div></td><td class="fw-bold"><?= (int)$r['total_suara'] ?></td><td style="min-width:130px"><div class="d-flex justify-content-between small"><span><?= $pct ?>%</span></div><div class="progress" style="height:7px"><div class="progress-bar bg-warning" style="width:<?= $pct ?>%"></div></div></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="4" class="text-center muted py-4">Belum ada data kontestan.</td></tr><?php endif; ?>
</tbody></table></div><div class="small muted mt-2">Terakhir dibuka: <?= date('d-m-Y H:i') ?></div></div></div></section>
<?php require '../includes/footer.php'; ?>
