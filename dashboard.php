<?php
require_once 'includes/auth.php';

$file = isset($_GET['file']) ? $_GET['file'] : '';

$file = __DIR__ . '/' . $file;
if (!file_exists($file)) {
    die("File not found: $file");
}

$data = array_map('str_getcsv', file($file));
array_shift($data);

$stocks = [];
foreach ($data as $row) {
    [$stock, $price, $date] = $row;
    $stocks[$stock][] = (float)$price;
}

// Calculate gains of every stock
$performance = [];
foreach ($stocks as $stock => $prices) {
    $first = reset($prices);
    $last = end($prices);
    $gain = $last - $first;
    $performance[$stock] = $gain;
}

// Sort price and pick top 5
arsort($performance);
$top5 = array_slice($performance, 0, 5, true);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Top 5 Performers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container mt-5">
    <h3>Top 5 Best Performing Stocks</h3>
    <canvas id="chart" height="100"></canvas>
    <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
</div>

<script>
    const ctx = document.getElementById('chart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($top5)); ?>,
            datasets: [{
                label: 'Price Gain',
                data: <?php echo json_encode(array_values($top5)); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
</body>
</html>
