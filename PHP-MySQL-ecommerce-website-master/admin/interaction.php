<?php require_once('header.php'); ?>

<section class="content-header">
  <h1>CRM - Riwayat Interaksi</h1>
</section>

<section class="content">
  <div class="box box-info">
    <div class="box-header with-border">
      <h3 class="box-title">Daftar Interaksi Pelanggan</h3>
      <div class="box-tools pull-right">
        <a href="interaction_add.php" class="btn btn-primary btn-sm">
          <i class="fa fa-plus"></i> Tambah Interaksi Baru
        </a>
      </div>
    </div>

    <div class="box-body">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>Nama Lead</th>
            <th>Jenis Interaksi</th>
            <th>Catatan</th>
            <th>Tanggal</th>
            <th style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $statement = $pdo->prepare("
            SELECT i.*, l.nama AS lead_nama
            FROM interaction i
            JOIN leads l ON i.lead_id = l.id
            ORDER BY i.id DESC
          ");
          $statement->execute();
          $result = $statement->fetchAll(PDO::FETCH_ASSOC);

          if (count($result) > 0) {
            foreach ($result as $row) {
              echo "<tr>
                      <td>{$row['lead_nama']}</td>
                      <td>{$row['jenis_interaksi']}</td>
                      <td>{$row['catatan']}</td>
                      <td>{$row['tanggal']}</td>
                      <td>
                        <a href='interaction_edit.php?id={$row['id']}' class='btn btn-xs btn-warning'>
                          <i class='fa fa-edit'></i> Edit
                        </a>
                        <a href='interaction_delete.php?id={$row['id']}' class='btn btn-xs btn-danger' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">
                          <i class='fa fa-trash'></i> Hapus
                        </a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='5' class='text-center'>Belum ada data interaksi</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require_once('footer.php'); ?>
