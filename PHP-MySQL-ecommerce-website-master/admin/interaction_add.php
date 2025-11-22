<?php
include("header.php");

if (isset($_POST['submit'])) {
    $lead_id = $_POST['lead_id'];
    $tanggal = $_POST['tanggal'];
    $jenis_interaksi = $_POST['jenis_interaksi'];
    $catatan = $_POST['catatan'];

    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO interaction (lead_id, tanggal, jenis_interaksi, catatan) VALUES (?, ?, ?, ?)");
    $stmt->execute([$lead_id, $tanggal, $jenis_interaksi, $catatan]);

    // Redirect ke halaman utama interaksi
    header("Location: interaction.php?msg=success");
    
    exit;
}
?>

<?php include("header.php"); ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Tambah Riwayat Interaksi</h1>
    </section>

    <section class="content">
        <form action="" method="post">
            <div class="form-group">
                <label>Pilih Leads / Pelanggan</label>
                <select name="lead_id" class="form-control" required>
                    <option value="">-- Pilih Lead --</option>
                    <?php
                    $stmt = $pdo->query("SELECT id, nama FROM leads ORDER BY nama ASC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<option value="'.$row['id'].'">'.$row['nama'].'</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Interaksi</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Jenis Interaksi</label>
                <select name="jenis_interaksi" class="form-control" required>
                    <option value="Telepon">Telepon</option>
                    <option value="Email">Email</option>
                    <option value="Pertemuan">Pertemuan</option>
                    <option value="Chat">Chat</option>
                </select>
            </div>

            <div class="form-group">
                <label>Catatan Interaksi</label>
                <textarea name="catatan" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-success">Simpan</button>
            <a href="interaction.php" class="btn btn-default">Kembali</a>
        </form>
    </section>
</div>

<?php include("footer.php"); ?>
