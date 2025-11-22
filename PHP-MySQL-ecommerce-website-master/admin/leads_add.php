<?php
include("header.php");
// pastikan file ini berisi koneksi ke database

if (isset($_POST['submit'])) {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $status = $_POST['status'];
    $catatan = $_POST['catatan'];

    // Simpan ke database (tabel leads)
    $query = $pdo->prepare("INSERT INTO leads (nama, email, telepon, status, catatan) VALUES (?, ?, ?, ?, ?)");
    $result = $query->execute([$nama, $email, $telepon, $status, $catatan]);
    

    if ($result) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='leads.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Tambah Leads / Pelanggan</h1>
    </div>
    <div class="content-header-right">
        <a href="leads.php" class="btn btn-primary btn-sm">Lihat Semua</a>
    </div>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <form action="" method="post">
                <div class="box box-info">
                    <div class="box-body">
                        <div class="form-group">
                            <label>Nama:</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email:</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>No. Telepon:</label>
                            <input type="text" name="telepon" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <option value="Prospek">Prospek</option>
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Catatan:</label>
                            <textarea name="catatan" class="form-control"></textarea>
                        </div>

                        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
                        <a href="leads.php" class="btn btn-default">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>
