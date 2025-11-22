<?php
require_once('header.php');

if (!isset($_GET['id'])) {
    header('Location: interaction.php');
    exit;
}

$id = $_GET['id'];

// Ambil data interaksi berdasarkan ID
$stmt = $pdo->prepare("
  SELECT i.*, l.nama AS lead_nama
  FROM interaction i
  JOIN leads l ON i.lead_id = l.id
  WHERE i.id = ?
");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='interaction.php';</script>";
    exit;
}

// Ambil semua lead untuk dropdown
$leads = $pdo->query("SELECT id, nama FROM leads ORDER BY nama ASC")->fetchAll(PDO::FETCH_ASSOC);

// Proses update
if (isset($_POST['update'])) {
    $lead_id = $_POST['lead_id'];
    $jenis_interaksi = $_POST['jenis_interaksi'];
    $catatan = $_POST['catatan'];
    $tanggal = $_POST['tanggal'];

    $update = $pdo->prepare("UPDATE interaction SET lead_id=?, jenis_interaksi=?, catatan=?, tanggal=? WHERE id=?");
    $result = $update->execute([$lead_id, $jenis_interaksi, $catatan, $tanggal, $id]);

    if ($result) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='interaction.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<section class="content-header">
  <h1>Edit Interaksi</h1>
</section>

<section class="content">
  <div class="box box-info">
    <div class="box-body">
      <form method="post">
        <div class="form-group">
          <label>Nama Lead</label>
          <select name="lead_id" class="form-control" required>
            <?php foreach ($leads as $lead): ?>
              <option value="<?= $lead['id'] ?>" <?= $lead['id'] == $data['lead_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($lead['nama']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Jenis Interaksi</label>
          <input type="text" name="jenis_interaksi" class="form-control" value="<?= htmlspecialchars($data['jenis_interaksi']) ?>" required>
        </div>

        <div class="form-group">
          <label>Catatan</label>
          <textarea name="catatan" class="form-control" required><?= htmlspecialchars($data['catatan']) ?></textarea>
        </div>

        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($data['tanggal']) ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-success">
          <i class="fa fa-save"></i> Simpan Perubahan
        </button>
        <a href="interaction.php" class="btn btn-default">Kembali</a>
      </form>
    </div>
  </div>
</section>

<?php require_once('footer.php'); ?>
