<?php
require_once('header.php');

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header('Location: leads.php');
    exit;
}

$id = $_GET['id'];

// Ambil data berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM leads WHERE id=?");
$stmt->execute([$id]);
$lead = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika data tidak ditemukan
if (!$lead) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='leads.php';</script>";
    exit;
}

// Jika tombol update ditekan
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $status = $_POST['status'];
    $catatan = $_POST['catatan'];

    // Update ke database
    $update = $pdo->prepare("UPDATE leads SET nama=?, email=?, telepon=?, status=?, catatan=? WHERE id=?");
    $result = $update->execute([$nama, $email, $telepon, $status, $catatan, $id]);

    if ($result) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='leads.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<section class="content-header">
  <h1>Edit Data Lead</h1>
</section>

<section class="content">
  <div class="box box-info">
    <div class="box-body">
      <form method="post">
        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($lead['nama']) ?>" required>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($lead['email']) ?>" required>
        </div>

        <div class="form-group">
          <label>No. Telepon</label>
          <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($lead['telepon']) ?>" required>
        </div>

        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="Prospek" <?= $lead['status']=='Prospek'?'selected':'' ?>>Prospek</option>
            <option value="Aktif" <?= $lead['status']=='Aktif'?'selected':'' ?>>Aktif</option>
            <option value="Tidak Aktif" <?= $lead['status']=='Tidak Aktif'?'selected':'' ?>>Tidak Aktif</option>
          </select>
        </div>

        <div class="form-group">
          <label>Catatan</label>
          <textarea name="catatan" class="form-control"><?= htmlspecialchars($lead['catatan']) ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-success">
          <i class="fa fa-save"></i> Simpan Perubahan
        </button>
        <a href="leads.php" class="btn btn-default">Kembali</a>
      </form>
    </div>
  </div>
</section>

<?php require_once('footer.php'); ?>
