<?php
require_once __DIR__.'/../config/koneksi.php';
require_admin();
$pageTitle=$pageTitle??'Administrator';$base='../';
require __DIR__.'/../includes/header.php';
?>
<section class="section-space pt-4"><div class="container"><div class="row g-4"><aside class="col-lg-3"><div class="admin-sidebar"><div class="text-white fw-bold px-2 pb-2">MENU ADMIN</div><a href="dashboard.php"><i class="bi bi-grid me-2"></i>Dashboard</a><a href="kontestan.php"><i class="bi bi-people me-2"></i>Data Kontestan</a><a href="pemilih.php"><i class="bi bi-person-lines-fill me-2"></i>Data Pemilih</a><a href="hasil-voting.php"><i class="bi bi-bar-chart me-2"></i>Hasil Voting</a><a href="periode.php"><i class="bi bi-calendar-event me-2"></i>Periode Voting</a></div></aside><div class="col-lg-9">
