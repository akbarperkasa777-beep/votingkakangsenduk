<?php
$pageTitle='Data Kontestan';require '_init.php';
$rows=$pdo->query("SELECT k.*, (SELECT COUNT(*) FROM voting v WHERE v.kontestan_id=k.id) suara FROM kontestan k ORDER BY kategori,nomor_peserta")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="section-title">Data Kontestan</h1><a class="btn btn-gold" href="tambah-kontestan.php"><i class="bi bi-plus-lg"></i> Tambah</a></div>
<div class="panel p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kontestan</th><th>Kategori</th><th>Instansi</th><th>Suara</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><strong><?= e($r['nama']) ?></strong><div class="small muted">No. <?= e($r['nomor_peserta']) ?></div></td><td><?= e($r['kategori']) ?></td><td><?= e($r['asal_instansi']) ?></td><td><?= (int)$r['suara'] ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="edit-kontestan.php?id=<?= (int)$r['id'] ?>">Edit</a> <form class="d-inline" method="post" action="hapus-kontestan.php" data-confirm-submit="Hapus kontestan ini?"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5" class="text-center muted">Belum ada data.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require '_end.php'; ?>
