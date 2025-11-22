<?php
require_once('header.php');

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header('Location: leads.php');
    exit;
}

$id = $_GET['id'];

// Hapus data berdasarkan ID
$stmt = $pdo->prepare("DELETE FROM leads WHERE id=?");
$result = $stmt->execute([$id]);

if ($result) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='leads.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location='leads.php';</script>";
}
?>
