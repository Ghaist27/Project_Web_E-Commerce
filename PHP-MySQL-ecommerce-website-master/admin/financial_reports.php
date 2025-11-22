<?php
include('header.php'); // config sudah di-include di sini

// ============= Bagian 1: DAFTAR LAPORAN KEUANGAN =============
?>
<section class="content-header">
  <div class="content-header-left">
    <h1>Laporan Keuangan</h1>
  </div>
</section>

<section class="content">
  <div class="row">
    <!-- Pendapatan -->
    <div class="col-md-4">
      <div class="box box-success">
        <div class="box-header with-border">
          <h3 class="box-title">Total Pendapatan</h3>
        </div>
        <div class="box-body">
          <?php
          $stmt_income = $pdo->prepare("SELECT SUM(paid_amount) AS total_income FROM tbl_payment WHERE payment_status = 'Completed'");
          $stmt_income->execute();
          $data_income = $stmt_income->fetch(PDO::FETCH_ASSOC);
          $total_income = $data_income['total_income'] ?? 0;
          echo "<h3>Rp " . number_format($total_income, 0, ',', '.') . "</h3>";
          ?>
        </div>
      </div>
    </div>

    <!-- Pengeluaran -->
    <div class="col-md-4">
      <div class="box box-danger">
        <div class="box-header with-border">
          <h3 class="box-title">Total Pengeluaran</h3>
        </div>
        <div class="box-body">
          <?php
          $stmt_expense = $pdo->query("SELECT SUM(amount) as total_expense FROM expenses");
          $data_expense = $stmt_expense->fetch(PDO::FETCH_ASSOC);
          $total_expense = $data_expense['total_expense'] ?? 0;
          echo "<h3>Rp " . number_format($total_expense, 0, ',', '.') . "</h3>";
          ?>
        </div>
      </div>
    </div>

    <!-- Keuntungan Bersih -->
    <div class="col-md-4">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Keuntungan Bersih</h3>
        </div>
        <div class="box-body">
          <?php
          $profit = $total_income - $total_expense;
          echo "<h3>Rp " . number_format($profit, 0, ',', '.') . "</h3>";
          ?>
        </div>
      </div>
    </div>
  </div>

  <hr>

  <!-- ============= Bagian 2: LAPORAN PENDAPATAN ============= -->
  <div class="box box-success">
    <div class="box-header with-border">
      <h3 class="box-title">Laporan Pendapatan</h3>
    </div>
    <div class="box-body table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>ID Order</th>
            <th>Deskripsi</th>
            <th>Jumlah (Rp)</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $stmt = $pdo->query("SELECT payment_id AS order_id, customer_name AS description, paid_amount AS amount, payment_date AS created_at 
                               FROM tbl_payment WHERE payment_status = 'Completed' ORDER BY payment_date DESC");
          while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "
              <tr>
                <td>{$no}</td>
                <td>{$row['order_id']}</td>
                <td>{$row['description']}</td>
                <td>Rp " . number_format($row['amount'], 0, ',', '.') . "</td>
                <td>{$row['created_at']}</td>
              </tr>
            ";
            $no++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ============= Bagian 3: LAPORAN PENGELUARAN ============= -->
  <div class="box box-danger">
    <div class="box-header with-border">
      <h3 class="box-title">Laporan Pengeluaran</h3>
    </div>
    <div class="box-body">
      <!-- Form Tambah Pengeluaran -->
      <form method="POST">
        <div class="form-group">
          <label>Nama Pengeluaran</label>
          <input type="text" name="expense_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Jumlah (Rp)</label>
          <input type="number" name="amount" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" name="expense_date" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Tambah Pengeluaran</button>
      </form>

      <hr>

      <!-- Tabel Pengeluaran -->
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pengeluaran</th>
            <th>Jumlah (Rp)</th>
            <th>Deskripsi</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (isset($_POST['submit'])) {
            $name = $_POST['expense_name'];
            $amount = $_POST['amount'];
            $desc = $_POST['description'];
            $date = $_POST['expense_date'];

            $insert = $pdo->prepare("INSERT INTO expenses (expense_name, amount, description, expense_date) 
                                     VALUES (?, ?, ?, ?)");
            $insert->execute([$name, $amount, $desc, $date]);

            echo "<script>window.location.href='financial_reports.php';</script>";
          }

          $no = 1;
          $stmt = $pdo->query("SELECT * FROM expenses ORDER BY expense_date DESC");
          while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "
              <tr>
                <td>{$no}</td>
                <td>{$row['expense_name']}</td>
                <td>Rp " . number_format($row['amount'], 0, ',', '.') . "</td>
                <td>{$row['description']}</td>
                <td>{$row['expense_date']}</td>
              </tr>
            ";
            $no++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>