<?php
session_start(); require_once 'koneksi.php';
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit; }
require_once 'upload_foto.php';
$username=$_SESSION['username']; $pesan=''; $jenis='success';
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['simpan'])) {
  $judul=trim($_POST['judul']??''); $isi=trim($_POST['isi']??''); $tanggal=date('Y-m-d H:i:s');
  if($judul===''||$isi===''){ $pesan='Judul dan isi artikel wajib diisi.'; $jenis='danger'; }
  else {
    $hasFile=isset($_FILES['gambar']) && $_FILES['gambar']['error']!==UPLOAD_ERR_NO_FILE;
    $id=(int)($_POST['id']??0);
    if($hasFile){
      $up=upload_foto($_FILES['gambar'],__DIR__.'/img/');
      if(!$up['status']){$pesan=$up['message'];$jenis='danger';}
      else {
        $gambar=$up['message'];
        if($id>0){
          $old=basename($_POST['gambar_lama']??'');
          $st=$conn->prepare('UPDATE article SET judul=?,isi=?,gambar=?,tanggal=?,username=? WHERE id=?');
          $st->bind_param('sssssi',$judul,$isi,$gambar,$tanggal,$username,$id); $ok=$st->execute(); $st->close();
          if($ok){if($old!==''&&is_file(__DIR__.'/img/'.$old))unlink(__DIR__.'/img/'.$old);$pesan='Data artikel berhasil diperbarui.';}else{$pesan='Gagal memperbarui artikel.';$jenis='danger';}
        } else {
          $st=$conn->prepare('INSERT INTO article(judul,isi,gambar,tanggal,username) VALUES(?,?,?,?,?)');
          $st->bind_param('sssss',$judul,$isi,$gambar,$tanggal,$username);$ok=$st->execute();$st->close();
          if($ok)$pesan='Data artikel berhasil ditambahkan.';else{$pesan='Gagal menambahkan artikel.';$jenis='danger';}
        }
      }
    } elseif($id>0){
      $st=$conn->prepare('UPDATE article SET judul=?,isi=?,tanggal=?,username=? WHERE id=?');
      $st->bind_param('ssssi',$judul,$isi,$tanggal,$username,$id);$ok=$st->execute();$st->close();
      if($ok)$pesan='Data artikel berhasil diperbarui.';else{$pesan='Gagal memperbarui artikel.';$jenis='danger';}
    } else {$pesan='Silakan pilih gambar artikel.';$jenis='danger';}
  }
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['hapus'])){
  $id=(int)($_POST['id_hapus']??0);$st=$conn->prepare('SELECT gambar FROM article WHERE id=?');$st->bind_param('i',$id);$st->execute();$data=$st->get_result()->fetch_assoc();$st->close();
  if($data){$st=$conn->prepare('DELETE FROM article WHERE id=?');$st->bind_param('i',$id);$ok=$st->execute();$st->close();if($ok){$old=basename($data['gambar']??'');if($old!==''&&is_file(__DIR__.'/img/'.$old))unlink(__DIR__.'/img/'.$old);$pesan='Data artikel berhasil dihapus.';}else{$pesan='Gagal menghapus artikel.';$jenis='danger';}}
  else{$pesan='Data artikel tidak ditemukan.';$jenis='danger';}
}
$result=$conn->query('SELECT * FROM article ORDER BY id DESC');
if(!$result)die('Tabel article belum tersedia. Import webdailyjournal.sql. Detail: '.h($conn->error));
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Article - My Daily Journal</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"><style>body{background:#f8f9fa}.navbar{background:#212529}.article-thumb{width:150px;height:100px;object-fit:cover;border-radius:4px}.article-content{min-width:230px;max-width:380px}textarea{min-height:110px!important}</style></head><body>
<nav class="navbar navbar-dark"><div class="container"><a class="navbar-brand fw-bold" href="admin.php">My Daily Journal</a><div class="d-flex gap-3 align-items-center"><span class="text-white small">admin: <?=h($username)?></span><a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a></div></div></nav>
<main class="container py-5"><div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h2 fw-bold mb-0">Article</h1><a class="btn btn-outline-secondary btn-sm" href="admin.php">Dashboard</a></div>
<?php if($pesan!==''):?><div class="alert alert-<?=h($jenis)?> alert-dismissible fade show"><?=h($pesan)?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif;?>
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg me-1"></i>Tambah Article</button>
<div class="mb-3"><label for="keyword" class="form-label fw-semibold">Search Data</label><input type="search" id="keyword" class="form-control" placeholder="Ketik judul atau isi artikel..."></div><div class="table-responsive"><table class="table table-bordered table-hover align-middle bg-white"><thead class="table-dark"><tr><th>No</th><th>Judul</th><th>Isi</th><th>Gambar</th><th>Aksi</th></tr></thead><tbody id="hasil-pencarian">
<?php if($result->num_rows===0):?><tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data article.</td></tr><?php else:$no=1;while($row=$result->fetch_assoc()):$rid=(int)$row['id'];?>
<tr><td><?=$no++?></td><td><strong><?=h($row['judul'])?></strong><br><small class="text-secondary">pada: <?=h($row['tanggal'])?><br>oleh: <?=h($row['username'])?></small></td><td class="article-content"><?=nl2br(h($row['isi']))?></td><td><?php $img=basename($row['gambar']??'');if($img!==''&&is_file(__DIR__.'/img/'.$img)):?><img class="article-thumb" src="img/<?=rawurlencode($img)?>" alt="Gambar Artikel"><?php else:?><span class="text-secondary small">Tidak ada gambar</span><?php endif;?></td><td class="text-center"><a href="#" class="badge rounded-pill text-bg-success text-decoration-none" title="edit" data-bs-toggle="modal" data-bs-target="#edit<?=$rid?>"><i class="bi bi-pencil-square"></i></a> <a href="#" class="badge rounded-pill text-bg-danger text-decoration-none" title="delete" data-bs-toggle="modal" data-bs-target="#hapus<?=$rid?>"><i class="bi bi-trash"></i></a></td></tr>
<div class="modal fade" id="edit<?=$rid?>" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post" enctype="multipart/form-data"><div class="modal-header"><h5 class="modal-title">Edit Article</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="id" value="<?=$rid?>"><input type="hidden" name="gambar_lama" value="<?=h($row['gambar'])?>"><div class="mb-3"><label class="form-label">Judul</label><input class="form-control" name="judul" value="<?=h($row['judul'])?>" placeholder="Tuliskan Judul Artikel" required></div><div class="mb-3"><label class="form-label">Isi</label><textarea class="form-control" name="isi" placeholder="Tuliskan Isi Artikel" required><?=h($row['isi'])?></textarea></div><div class="mb-3"><label class="form-label">Gambar (opsional untuk mengganti)</label><input class="form-control" type="file" name="gambar" accept="image/*"></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" name="simpan" value="1" class="btn btn-primary">Save changes</button></div></form></div></div></div>
<div class="modal fade" id="hapus<?=$rid?>" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post"><div class="modal-header"><h5 class="modal-title">Hapus Article</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">Yakin ingin menghapus artikel <strong><?=h($row['judul'])?></strong>?<input type="hidden" name="id_hapus" value="<?=$rid?>"></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" name="hapus" value="1" class="btn btn-danger">Delete</button></div></form></div></div></div>
<?php endwhile;endif;?></tbody></table></div><p class="small text-secondary">Upload gambar maksimal 500 KB. Format JPG, JPEG, PNG, GIF, atau WEBP.</p></main>
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><form method="post" enctype="multipart/form-data"><div class="modal-header"><h5 class="modal-title" id="modalTambahLabel">Tambah Article</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label class="form-label">Judul</label><input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" required></div><div class="mb-3"><label class="form-label">Isi</label><textarea class="form-control" name="isi" placeholder="Tuliskan Isi Artikel" required></textarea></div><div class="mb-3"><label class="form-label">Gambar</label><input type="file" class="form-control" name="gambar" accept="image/*" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" name="simpan" value="1" class="btn btn-primary">Simpan</button></div></form></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function(){
  $('#keyword').on('keyup', function(){
    $.ajax({url:'article_search.php', method:'POST', data:{keyword:$(this).val()},
      success:function(response){$('#hasil-pencarian').html(response);},
      error:function(){$('#hasil-pencarian').html('<tr><td colspan="5" class="text-center text-danger">Gagal mengambil data. Periksa koneksi.</td></tr>');}
    });
  });
});
</script></body></html>
