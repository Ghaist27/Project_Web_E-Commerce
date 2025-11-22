<?php
include("header.php");


// Ambil data
$stmt = $pdo->prepare("SELECT name, created_at FROM analysis");
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Siapkan data untuk Chart.js
$names = [];
$dates = [];
foreach ($results as $row) {
    $names[] = $row['name'];
    $dates[] = $row['created_at'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grafik Analisis</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Grafik Analisis</h2>
    <canvas id="analysisChart" width="600" height="400"></canvas>

    <script>
        const ctx = document.getElementById('analysisChart').getContext('2d');
        const analysisChart = new Chart(ctx, {
            type: 'bar', // bisa diganti line, pie, dll
            data: {
                labels: <?php echo json_encode($names); ?>,
                datasets: [{
                    label: 'Tanggal Ditambahkan',
                    data: <?php echo json_encode(array_map(function($d){ return strtotime($d); }, $dates)); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: false,
                        ticks: {
                            callback: function(value) {
                                // convert timestamp ke tanggal
                                const date = new Date(value * 1000);
                                return date.toLocaleDateString();
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
