<?php
$pageTitle='Data Pemilih';require '_init.php';
$rows=$pdo->query("SELECT u.id,u.nama,u.email,u.no_hp,u.created_at,COUNT(v.id) jumlah_vote FROM users u LEFT JOIN voting v ON v.user_id=u.id WHERE u.role='pemilih' GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
?>
<h1 class="section-title mb-4">Data Pemilih</h1><div class="panel p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Jumlah Vote</th><th>Terdaftar</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['nama']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['no_hp']) ?></td><td><?= (int)$r['jumlah_vote'] ?></td><td><?= date('d-m-Y',strtotime($r['created_at'])) ?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="5" class="text-center muted">Belum ada pemilih.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require '_end.php'; ?>
