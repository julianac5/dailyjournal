<?php
function upload_foto($file, $folder = "img/") {
    if (!isset($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return ['status'=>false,'message'=>'Silakan pilih gambar terlebih dahulu.'];
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) return ['status'=>false,'message'=>'Upload gambar gagal.'];
    if (($file['size'] ?? 0) > 500*1024) return ['status'=>false,'message'=>'Ukuran gambar maksimal 500 KB.'];
    $types=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif','webp'=>'image/webp'];
    $ext=strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!isset($types[$ext]) || mime_content_type($file['tmp_name']) !== $types[$ext]) return ['status'=>false,'message'=>'Format gambar harus JPG, JPEG, PNG, GIF, atau WEBP.'];
    if (!is_dir($folder)) mkdir($folder,0775,true);
    $name=date('YmdHis').'_'.bin2hex(random_bytes(4)).'.'.$ext;
    if (move_uploaded_file($file['tmp_name'],rtrim($folder,'/\\').DIRECTORY_SEPARATOR.$name)) return ['status'=>true,'message'=>$name];
    return ['status'=>false,'message'=>'Gagal menyimpan gambar.'];
}
?>
