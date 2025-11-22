<?php require_once('header.php'); ?>

<section class="content-header">
  <h1>CRM - Pengaturan Leads / Pelanggan</h1>
</section>

<section class="content">
  <div class="box box-info">
    <div class="box-header with-border">
      <h3 class="box-title">Daftar Leads</h3>
      <a href="leads_add.php" class="btn btn-primary btn-sm pull-right">
        <i class="fa fa-plus"></i> Tambah Lead Baru
      </a>
    </div>
    <div class="box-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No. HP</th>
            <th>Status</th>
            <th>Catatan</th>
            <th>Tanggal</th>
            <th width="120">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $statement = $pdo->prepare("SELECT * FROM leads ORDER BY id DESC");
          $statement->execute();
          $result = $statement->fetchAll(PDO::FETCH_ASSOC);

          if (count($result) === 0) {
              echo "<tr><td colspan='8' class='text-center'>Belum ada data lead.</td></tr>";
          } else {
              foreach ($result as $row) {
                  echo "
                  <tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['nama']) . "</td>
                    <td>" . htmlspecialchars($row['email']) . "</td>
                    <td>" . htmlspecialchars($row['telepon']) . "</td>
                    <td>" . htmlspecialchars($row['status']) . "</td>
                    <td>" . htmlspecialchars($row['catatan']) . "</td>
                    <td>" . htmlspecialchars($row['tanggal_input']) . "</td>
                    <td>
                      <a href='leads_edit.php?id={$row['id']}' class='btn btn-warning btn-xs'>
                        <i class='fa fa-edit'></i> Edit
                      </a>
                      <a href='leads_delete.php?id={$row['id']}' class='btn btn-danger btn-xs' 
                         onclick=\"return confirm('Yakin ingin menghapus data ini?');\">
                        <i class='fa fa-trash'></i> Hapus
                      </a>
                    </td>
                  </tr>";
              }
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require_once('footer.php'); ?>
