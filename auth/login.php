<?php
require_once __DIR__.'/../config/koneksi.php';
if(is_logged_in()) redirect(is_admin()?'../admin/dashboard.php':'../pages/index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';$s=$pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");$s->execute([$email]);$u=$s->fetch();
 if($u&&password_verify($password,$u['password'])){session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'nama'=>$u['nama'],'email'=>$u['email'],'role'=>$u['role']];redirect($u['role']==='admin'?'../admin/dashboard.php':'../pages/index.php');}
 $error='Email atau password salah.';
}
$pageTitle='Login';$base='../';require '../includes/header.php';
?>
<div class="container"><div class="panel form-shell"><div class="section-kicker">Selamat datang</div><h2 class="section-title mb-3">Login Akun</h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-dark w-100">Masuk</button></form><p class="small text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar sebagai pemilih</a></p><hr><p class="small muted mb-0">Admin awal: admin@voting.local · password: password</p></div></div>
<?php require '../includes/footer.php'; ?>
