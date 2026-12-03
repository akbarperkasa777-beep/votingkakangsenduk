<?php
$pageTitle='Dashboard';require '_init.php';
$stats=[
 'Kontestan'=>(int)$pdo->query("SELECT COUNT(*) FROM kontestan")->fetchColumn(),
 'Pemilih'=>(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='pemilih'")->fetchColumn(),
 'Suara Kakang'=>(int)$pdo->query("SELECT COUNT(*) FROM voting WHERE kategori='Kakang'")->fetchColumn(),
 'Suara Senduk'=>(int)$pdo->query("SELECT COUNT(*) FROM voting WHERE kategori='Senduk'")->fetchColumn()
];
$period=active_period($pdo);
$chart=$pdo->query("SELECT kategori,COUNT(*) jumlah FROM voting GROUP BY kategori")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="section-kicker">Ringkasan aplikasi</div><h1 class="section-title">Dashboard</h1></div><span class="badge <?= $period?'text-bg-success':'text-bg-secondary' ?>"><?= $period?'Voting Aktif':'Voting Nonaktif' ?></span></div>
<div class="row g-3"><?php foreach($stats as $label=>$value): ?><div class="col-sm-6"><div class="stat-card"><div class="muted small"><?= e($label) ?></div><div class="display-6 fw-bold"><?= $value ?></div></div></div><?php endforeach; ?></div>
<div class="panel p-4 mt-4"><h5 class="section-title">Perolehan suara per kategori</h5><canvas id="voteChart" height="120"></canvas></div>
<div class="panel p-4 mt-4"><h5 class="section-title">Akses cepat</h5><div class="d-flex flex-wrap gap-2"><a class="btn btn-dark" href="tambah-kontestan.php">Tambah Kontestan</a><a class="btn btn-outline-dark" href="periode.php">Atur Periode</a><a class="btn btn-outline-dark" href="hasil-voting.php">Lihat Hasil</a></div></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script>new Chart(document.getElementById('voteChart'),{type:'bar',data:{labels:<?= json_encode(array_column($chart,'kategori')) ?>,datasets:[{label:'Jumlah suara',data:<?= json_encode(array_map('intval',array_column($chart,'jumlah'))) ?>,backgroundColor:['#d9b66d','#1e3a66'],borderRadius:8}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});</script>
<?php require '_end.php'; ?>
