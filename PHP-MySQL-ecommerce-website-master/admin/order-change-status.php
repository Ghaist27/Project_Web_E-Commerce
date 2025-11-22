<?php require_once('header.php'); ?>

<?php
// Pastikan koneksi database tersedia
if (!isset($pdo)) {
    include('inc/config.php');
}

if (!isset($_REQUEST['id']) || !isset($_REQUEST['task'])) {
    header('location: logout.php');
    exit;
}

// Pastikan ID pembayaran valid
$statement = $pdo->prepare("SELECT * FROM tbl_payment WHERE id=?");
$statement->execute([$_REQUEST['id']]);
if ($statement->rowCount() == 0) {
    header('location: logout.php');
    exit;
}

// Update status pembayaran
$statement = $pdo->prepare("UPDATE tbl_payment SET payment_status=? WHERE id=?");
$statement->execute([$_REQUEST['task'], $_REQUEST['id']]);

// Ambil data pembayaran untuk laporan
$stmt_payment = $pdo->prepare("SELECT payment_id, paid_amount, payment_method, customer_name 
                               FROM tbl_payment WHERE id=?");
$stmt_payment->execute([$_REQUEST['id']]);
$payment = $stmt_payment->fetch(PDO::FETCH_ASSOC);

if ($payment) {
    $order_id = $payment['payment_id'];
    $desc = "Pendapatan dari pesanan pelanggan: " . $payment['customer_name'] .
            " (" . $payment['payment_method'] . ")";
    $amount = $payment['paid_amount'];

    if ($_REQUEST['task'] == 'Completed') {
        // Cek dulu apakah sudah ada di laporan
        $check = $pdo->prepare("SELECT * FROM income_reports WHERE order_id=?");
        $check->execute([$order_id]);

        if ($check->rowCount() == 0) {
            $insert = $pdo->prepare("INSERT INTO income_reports (order_id, description, amount, created_at)
                                     VALUES (?, ?, ?, NOW())");
            $insert->execute([$order_id, $desc, $amount]);
        }
    } elseif ($_REQUEST['task'] == 'Pending') {
        // Hapus dari laporan kalau status diubah jadi Pending
        $delete = $pdo->prepare("DELETE FROM income_reports WHERE order_id=?");
        $delete->execute([$order_id]);
    }
}

header('location: order.php');
exit;
?>