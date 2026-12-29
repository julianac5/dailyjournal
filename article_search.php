<?php
session_start();
require_once 'koneksi.php';
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    exit('<tr><td colspan="5" class="text-center text-danger">Sesi login berakhir. Silakan login kembali.</td></tr>');
}
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$keyword = trim($_POST['keyword'] ?? '');
$like = '%' . $keyword . '%';
$stmt = $conn->prepare('SELECT id, judul, isi, gambar, tanggal, username FROM article WHERE judul LIKE ? OR isi LIKE ? OR username LIKE ? ORDER BY id DESC');
$stmt->bind_param('sss', $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo '<tr><td colspan="5" class="text-center text-secondary py-4">Data artikel tidak ditemukan.</td></tr>';
} else {
    $no = 1;
    while ($row = $result->fetch_assoc()) {
        $img = basename($row['gambar'] ?? '');
        echo '<tr>';
        echo '<td>' . $no++ . '</td>';
        echo '<td><strong>' . h($row['judul']) . '</strong><br><small class="text-secondary">pada: ' . h($row['tanggal']) . '<br>oleh: ' . h($row['username']) . '</small></td>';
        echo '<td class="article-content">' . nl2br(h($row['isi'])) . '</td><td>';
        if ($img !== '' && is_file(__DIR__ . '/img/' . $img)) {
            echo '<img class="article-thumb" src="img/' . rawurlencode($img) . '" alt="Gambar Artikel">';
        } else { echo '<span class="text-secondary small">Tidak ada gambar</span>'; }
        echo '</td><td class="text-center text-secondary small">Gunakan daftar awal untuk aksi edit/hapus.</td></tr>';
    }
}
$stmt->close();
