<?php
$pageTitle='Tambah Kontestan';require '_init.php';$data=[];$error='';
function upload_foto(): ?string {
 if(empty($_FILES['foto']['name']))return null;
 if($_FILES['foto']['error']!==UPLOAD_ERR_OK)throw new RuntimeException('Upload foto gagal.');
 if($_FILES['foto']['size']>2*1024*1024)throw new RuntimeException('Ukuran foto maksimal 2 MB.');
 $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($_FILES['foto']['tmp_name']);
 $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
 if(!$ext)throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
 $name=bin2hex(random_bytes(16)).'.'.$ext;
 if(!move_uploaded_file($_FILES['foto']['tmp_name'],__DIR__.'/../uploads/'.$name))throw new RuntimeException('Tidak dapat menyimpan foto.');
 return $name;
}
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();try{$foto=upload_foto();$s=$pdo->prepare("INSERT INTO kontestan(nomor_peserta,nama,kategori,foto,asal_instansi,tempat_lahir,tanggal_lahir,visi,misi,prestasi,deskripsi) VALUES(?,?,?,?,?,?,?,?,?,?,?)");$s->execute([trim($_POST['nomor_peserta']),trim($_POST['nama']),$_POST['kategori'],$foto,trim($_POST['asal_instansi']??''),trim($_POST['tempat_lahir']??''),($_POST['tanggal_lahir']??'')?:null,trim($_POST['visi']??''),trim($_POST['misi']??''),trim($_POST['prestasi']??''),trim($_POST['deskripsi']??'')]);flash('success','Kontestan berhasil ditambahkan.');redirect('kontestan.php');}catch(Throwable $e){$error=$e->getMessage();}}
?>
<h1 class="section-title mb-4">Tambah Kontestan</h1><div class="panel p-4"><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Nomor peserta *</label><input class="form-control" name="nomor_peserta" required value="<?= e($data['nomor_peserta']??'') ?>"></div>
<div class="col-md-6"><label class="form-label">Kategori *</label><select class="form-select" name="kategori" required><option value="Kakang" <?= ($data['kategori']??'')==='Kakang'?'selected':'' ?>>Kakang</option><option value="Senduk" <?= ($data['kategori']??'')==='Senduk'?'selected':'' ?>>Senduk</option></select></div>
<div class="col-12"><label class="form-label">Nama lengkap *</label><input class="form-control" name="nama" required value="<?= e($data['nama']??'') ?>"></div>
<div class="col-12"><label class="form-label">Asal sekolah / instansi</label><input class="form-control" name="asal_instansi" value="<?= e($data['asal_instansi']??'') ?>"></div>
<div class="col-md-6"><label class="form-label">Tempat lahir</label><input class="form-control" name="tempat_lahir" value="<?= e($data['tempat_lahir']??'') ?>"></div>
<div class="col-md-6"><label class="form-label">Tanggal lahir</label><input class="form-control" type="date" name="tanggal_lahir" value="<?= e($data['tanggal_lahir']??'') ?>"></div>
<div class="col-12"><label class="form-label">Foto kontestan</label><input class="form-control" type="file" name="foto" accept="image/jpeg,image/png,image/webp"><div class="form-text">Format JPG, PNG, WEBP. Maksimal 2 MB.</div><?php if(!empty($data['foto'])): ?><div class="small mt-2">Foto saat ini: <?= e($data['foto']) ?></div><?php endif; ?></div>
<div class="col-12"><label class="form-label">Visi</label><textarea class="form-control" name="visi" rows="2"><?= e($data['visi']??'') ?></textarea></div>
<div class="col-12"><label class="form-label">Misi</label><textarea class="form-control" name="misi" rows="3"><?= e($data['misi']??'') ?></textarea></div>
<div class="col-12"><label class="form-label">Prestasi</label><textarea class="form-control" name="prestasi" rows="2"><?= e($data['prestasi']??'') ?></textarea></div>
<div class="col-12"><label class="form-label">Deskripsi profil</label><textarea class="form-control" name="deskripsi" rows="3"><?= e($data['deskripsi']??'') ?></textarea></div></div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-dark">Simpan</button><a class="btn btn-outline-secondary" href="kontestan.php">Batal</a></div></form></div>
<?php require '_end.php'; ?>
