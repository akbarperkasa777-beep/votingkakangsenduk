<?php
$pageTitle = $pageTitle ?? 'Kakang Senduk Ponorogo';
$base = $base ?? '';
$flash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Kakang Senduk Ponorogo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
 <div class="container">
  <a class="navbar-brand fw-bold" href="<?= $base ?>pages/index.php"><span class="brand-mark">KS</span> Kakang Senduk</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="navMain">
   <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
    <li class="nav-item"><a class="nav-link" href="<?= $base ?>pages/index.php">Beranda</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= $base ?>pages/kontestan.php">Kontestan</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= $base ?>pages/klasemen.php">Klasemen</a></li>
    <?php if (is_admin()): ?>
      <li class="nav-item"><a class="nav-link" href="<?= $base ?>admin/dashboard.php">Dashboard</a></li>
    <?php endif; ?>
    <?php if (is_logged_in()): ?>
      <li class="nav-item"><span class="nav-link small text-white-50"><?= e($_SESSION['user']['nama']) ?></span></li>
      <li class="nav-item"><a class="btn btn-sm btn-outline-light" href="<?= $base ?>auth/logout.php">Keluar</a></li>
    <?php else: ?>
      <li class="nav-item"><a class="nav-link" href="<?= $base ?>auth/login.php">Masuk</a></li>
      <li class="nav-item"><a class="btn btn-sm btn-gold" href="<?= $base ?>auth/register.php">Daftar</a></li>
    <?php endif; ?>
   </ul>
  </div>
 </div>
</nav>
<main>
<?php if ($flash): ?>
<div class="container pt-3"><div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show"><?= e($flash['message']) ?><button class="btn-close" data-bs-dismiss="alert"></button></div></div>
<?php endif; ?>
