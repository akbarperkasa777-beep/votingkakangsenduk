<?php
require_once __DIR__ . '/../config/koneksi.php';
$pageTitle='Daftar Kontestan'; $base='../';
$kategori=$_GET['kategori']??'';
$search=trim($_GET['q']??'');
$sql="SELECT * FROM kontestan WHERE 1=1"; $params=[];
if(in_array($kategori,['Kakang','Senduk'],true)){ $sql.=" AND kategori=?"; $params[]=$kategori; }
if($search!==''){ $sql.=" AND (nama LIKE ? OR nomor_peserta LIKE ? OR asal_instansi LIKE ?)"; $like="%{$search}%"; array_push($params,$like,$like,$like); }
$sql.=" ORDER BY kategori,nomor_peserta";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
require '../includes/header.php';
?>
<section class="section-space"><div class="container">
 <div class="mb-4"><div class="section-kicker">Kenali para calon</div><h1 class="section-title display-5">Daftar Kontestan</h1><p class="muted">Temukan profil calon Kakang dan Senduk Ponorogo.</p></div>
 <form class="panel p-3 mb-4" method="get"><div class="row g-2"><div class="col-md-7"><input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Cari nama, nomor, atau instansi..."></div><div class="col-md-3"><select class="form-select" name="kategori"><option value="">Semua kategori</option><option <?= $kategori==='Kakang'?'selected':'' ?>>Kakang</option><option <?= $kategori==='Senduk'?'selected':'' ?>>Senduk</option></select></div><div class="col-md-2 d-grid"><button class="btn btn-dark">Cari</button></div></div></form>
 <div class="row g-4"><?php foreach($rows as $k): ?><div class="col-sm-6 col-lg-4"><div class="candidate-card"><?php if($k['foto'] && is_file(__DIR__.'/../uploads/'.$k['foto'])): ?><img class="candidate-photo" src="../uploads/<?= e($k['foto']) ?>" alt="<?= e($k['nama']) ?>"><?php else: ?><div class="candidate-placeholder"><i class="bi bi-person"></i></div><?php endif; ?><div class="card-body"><div class="d-flex justify-content-between align-items-center mb-2"><span class="tag-category"><?= e($k['kategori']) ?></span><span class="small muted">No. <?= e($k['nomor_peserta']) ?></span></div><h5 class="fw-bold mb-1"><?= e($k['nama']) ?></h5><p class="small muted mb-3"><?= e($k['asal_instansi']??'Instansi belum diisi') ?></p><a class="btn btn-outline-dark w-100" href="detail-kontestan.php?id=<?= (int)$k['id'] ?>">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a></div></div></div><?php endforeach; ?>
 <?php if(!$rows): ?><div class="col-12"><div class="panel p-5 text-center muted">Belum ada kontestan yang sesuai.</div></div><?php endif; ?></div>
</div></section>
<?php require '../includes/footer.php'; ?>
