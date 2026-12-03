<?php
require_once __DIR__.'/../config/koneksi.php';
$_SESSION=[];session_destroy();session_start();flash('success','Anda berhasil keluar.');redirect('../pages/index.php');
