<?php
require_once('header.php');

if (!isset($_GET['id'])) {
    header('Location: interaction.php');
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM interaction WHERE id=?");
$result = $stmt->execute([$id]);

if ($result) {
    echo "<script>alert('Data interaksi berhasil dihapus!'); window.location='interaction.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data.'); window.location='interaction.php';</script>";
}
?>
