<?php
require_once __DIR__.'/../config/koneksi.php';
if(is_logged_in()) redirect(is_admin()?'../admin/dashboard.php':'../pages/index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$nama=trim($_POST['nama']??'');$email=strtolower(trim($_POST['email']??''));$hp=trim($_POST['no_hp']??'');$password=$_POST['password']??'';
 if($nama===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$hp===''||strlen($password)<8)$error='Lengkapi data dengan benar. Password minimal 8 karakter.';
 else{try{$s=$pdo->prepare("INSERT INTO users(nama,email,no_hp,password,role) VALUES(?,?,?,?, 'pemilih')");$s->execute([$nama,$email,$hp,password_hash($password,PASSWORD_DEFAULT)]);flash('success','Registrasi berhasil. Silakan login.');redirect('login.php');}catch(PDOException $e){$error=$e->getCode()==='23000'?'Email sudah terdaftar.':'Registrasi gagal.';}}
}
$pageTitle='Daftar';$base='../';require '../includes/header.php';
?>
<div class="container"><div class="panel form-shell"><div class="section-kicker">Buat akun pemilih</div><h2 class="section-title mb-3">Registrasi</h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label">Nama lengkap</label><input class="form-control" name="nama" required value="<?= e($_POST['nama']??'') ?>"></div><div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></div><div class="mb-3"><label class="form-label">Nomor HP</label><input class="form-control" name="no_hp" required></div><div class="mb-3"><label class="form-label">Password (minimal 8 karakter)</label><input class="form-control" type="password" name="password" minlength="8" required></div><button class="btn btn-dark w-100">Buat Akun</button></form><p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="login.php">Login</a></p></div></div>
<?php require '../includes/footer.php'; ?>
