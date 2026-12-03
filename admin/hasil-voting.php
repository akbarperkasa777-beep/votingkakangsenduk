<?php
$pageTitle='Hasil Voting';require '_init.php';
$rows=$pdo->query("SELECT k.id,k.nama,k.nomor_peserta,k.kategori,COUNT(v.id) total_suara FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id GROUP BY k.id ORDER BY k.kategori,total_suara DESC")->fetchAll();
?>
<h1 class="section-title mb-4">Hasil Voting</h1><div class="panel p-3"><div class="table-responsive"><table class="table"><thead><tr><th>Kategori</th><th>Nomor</th><th>Nama Kontestan</th><th>Jumlah Suara</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['kategori']) ?></td><td><?= e($r['nomor_peserta']) ?></td><td><?= e($r['nama']) ?></td><td class="fw-bold"><?= (int)$r['total_suara'] ?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="4" class="text-center muted">Belum ada data.</td></tr><?php endif; ?></tbody></table></div><button class="btn btn-outline-dark" onclick="window.print()">Cetak hasil</button></div>
<?php require '_end.php'; ?>
