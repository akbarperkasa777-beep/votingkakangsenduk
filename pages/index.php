<?php
require_once __DIR__ . '/../config/koneksi.php';
$pageTitle='Beranda'; $base='../';
$period=active_period($pdo);
$total=(int)$pdo->query("SELECT COUNT(*) FROM kontestan")->fetchColumn();
$votes=(int)$pdo->query("SELECT COUNT(*) FROM voting")->fetchColumn();
$stmt=$pdo->query("SELECT k.*,COUNT(v.id) total_suara FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id GROUP BY k.id ORDER BY total_suara DESC,k.id ASC LIMIT 3");
$top=$stmt->fetchAll();
require '../includes/header.php';
?>
<section class="hero"><div class="container"><div class="hero-content">
 <div class="eyebrow">Duta Wisata Kabupaten Ponorogo</div>
 <h1>Kenali Potensi,<br><span style="color:var(--gold)">Dukung Generasi.</span></h1>
 <p>Berikan dukungan Anda kepada calon Kakang dan Senduk Ponorogo. Kenali profil, pelajari visi-misi, dan ikuti perkembangan klasemen pemilihan.</p>
 <div class="d-flex flex-wrap gap-2 mt-4"><a class="btn btn-gold btn-lg px-4" href="kontestan.php">Lihat Kontestan</a><a class="btn btn-outline-light btn-lg px-4" href="klasemen.php">Lihat Klasemen</a></div>
 <div class="mt-4 small text-white-50"><i class="bi bi-clock me-1"></i><?= $period ? 'Periode voting sedang aktif' : 'Voting belum aktif atau di luar jadwal' ?></div>
</div></div></section>
<section class="section-space"><div class="container">
 <div class="row g-3 mb-5">
  <div class="col-md-4"><div class="stat-card d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-people"></i></div><div><div class="muted small">Total Kontestan</div><div class="fs-3 fw-bold"><?= $total ?></div></div></div></div>
  <div class="col-md-4"><div class="stat-card d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-check2-square"></i></div><div><div class="muted small">Suara Masuk</div><div class="fs-3 fw-bold"><?= $votes ?></div></div></div></div>
  <div class="col-md-4"><div class="stat-card d-flex align-items-center gap-3"><div class="stat-icon"><i class="bi bi-calendar-event"></i></div><div><div class="muted small">Status Pemilihan</div><div class="fs-5 fw-bold"><?= $period ? 'Berlangsung' : 'Tidak aktif' ?></div></div></div></div>
 </div>
 <div class="text-center mb-4"><div class="section-kicker">Pilihan masyarakat</div><h2 class="section-title display-6">Kandidat Teratas</h2><p class="muted">Perolehan suara sementara dari seluruh kategori.</p></div>
 <div class="row g-4"><?php foreach($top as $i=>$k): ?><div class="col-md-4"><div class="podium-card h-100"><div class="podium-rank">#<?= $i+1 ?></div><?php if($k['foto'] && is_file(__DIR__.'/../uploads/'.$k['foto'])): ?><img src="../uploads/<?= e($k['foto']) ?>" class="rounded-circle my-3" style="width:110px;height:110px;object-fit:cover"><?php else: ?><div class="candidate-placeholder rounded-circle mx-auto my-3" style="width:110px;height:110px;font-size:2rem">KS</div><?php endif; ?><h5><?= e($k['nama']) ?></h5><span class="tag-category"><?= e($k['kategori']) ?></span><div class="mt-3 fw-bold"><?= (int)$k['total_suara'] ?> suara</div></div></div><?php endforeach; ?></div>
</div></section>
<?php require '../includes/footer.php'; ?>
