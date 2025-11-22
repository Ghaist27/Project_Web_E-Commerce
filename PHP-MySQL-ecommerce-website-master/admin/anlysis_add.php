<?php
include("config.php"); // koneksi database
include("header.php");
$message = '';

if (isset($_POST['submit'])) {
    $analysis_name = $_POST['analysis_name'];
    $description = $_POST['description'];

    if (!empty($analysis_name)) {
        $stmt = $pdo->prepare("INSERT INTO analysis (name, description) VALUES (?, ?)");
        $stmt->execute([$analysis_name, $description]);
        $message = "Analisis berhasil ditambahkan!";
    } else {
        $message = "Nama analisis tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Analisis</title>
</head>
<body>
    <h2>Tambah Analisis</h2>

    <?php if($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Nama Analisis:</label><br>
        <input type="text" name="analysis_name" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="description" rows="4" cols="50"></textarea><br><br>

        <button type="submit" name="submit">Tambah Analisis</button>
    </form>
</body>
</html>
