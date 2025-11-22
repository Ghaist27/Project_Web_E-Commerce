<?php include('header.php'); ?>

<section class="content-header">
  <div class="content-header-left">
    <h1>Analitik & Statistik</h1>
  </div>
</section>

<section class="content">

<?php
// Laporan Pengunjung
$stmt_today = $pdo->query("SELECT COUNT(*) as total FROM visitors WHERE visit_date = CURDATE()");
$stmt_month = $pdo->query("SELECT COUNT(*) as total FROM visitors WHERE MONTH(visit_date) = MONTH(CURDATE())");
$stmt_total = $pdo->query("SELECT COUNT(*) as total FROM visitors");

$data_today = $stmt_today->fetch(PDO::FETCH_ASSOC);
$data_month = $stmt_month->fetch(PDO::FETCH_ASSOC);
$data_total = $stmt_total->fetch(PDO::FETCH_ASSOC);

// Laporan Penjualan
$stmt_sales_today = $pdo->query("SELECT SUM(paid_amount) as total FROM tbl_payment WHERE payment_status='Completed' AND DATE(payment_date)=CURDATE()");
$stmt_sales_month = $pdo->query("SELECT SUM(paid_amount) as total FROM tbl_payment WHERE payment_status='Completed' AND MONTH(payment_date)=MONTH(CURDATE())");
$stmt_sales_total = $pdo->query("SELECT SUM(paid_amount) as total FROM tbl_payment WHERE payment_status='Completed'");

$sales_today = $stmt_sales_today->fetch(PDO::FETCH_ASSOC);
$sales_month = $stmt_sales_month->fetch(PDO::FETCH_ASSOC);
$sales_total = $stmt_sales_total->fetch(PDO::FETCH_ASSOC);

// Produk Terlaris
$stmt_best = $pdo->query("
  SELECT product_name, SUM(quantity) as total_sold 
  FROM tbl_order 
  GROUP BY product_name 
  ORDER BY total_sold DESC 
  LIMIT 5
");
?>

<div class="row">
  <!-- Laporan Pengunjung -->
  <div class="col-md-4">
    <div class="box box-info">
      <div class="box-header with-border"><h3 class="box-title">Laporan Pengunjung</h3></div>
      <div class="box-body">
        <p>Hari ini: <?= $data_today['total'] ?? 0; ?></p>
        <p>Bulan ini: <?= $data_month['total'] ?? 0; ?></p>
        <p>Keseluruhan: <?= $data_total['total'] ?? 0; ?></p>
      </div>
    </div>
  </div>

  <!-- Laporan Penjualan -->
  <div class="col-md-4">
    <div class="box box-success">
      <div class="box-header with-border"><h3 class="box-title">Laporan Penjualan</h3></div>
      <div class="box-body">
        <p>Hari ini: Rp <?= number_format($sales_today['total'] ?? 0, 0, ',', '.'); ?></p>
        <p>Bulan ini: Rp <?= number_format($sales_month['total'] ?? 0, 0, ',', '.'); ?></p>
        <p>Total: Rp <?= number_format($sales_total['total'] ?? 0, 0, ',', '.'); ?></p>
      </div>
    </div>
  </div>

  <!-- Produk Terlaris -->
  <div class="col-md-4">
    <div class="box box-warning">
      <div class="box-header with-border"><h3 class="box-title">Produk Terlaris</h3></div>
      <div class="box-body">
        <table class="table table-bordered">
          <tr><th>Produk</th><th>Terjual</th></tr>
          <?php while ($row = $stmt_best->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr>
              <td><?= $row['product_name']; ?></td>
              <td><?= $row['total_sold']; ?></td>
            </tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>
</div>

</section>

<?php include('footer.php'); ?>