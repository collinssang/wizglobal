<?php
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv'])) {
    $file = $_FILES['csv']['tmp_name'];

    if (is_uploaded_file($file)) {

        $filename = basename($_FILES['csv']['name']);
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        $dest = 'uploads/' . $filename;
        if (is_uploaded_file($file)) {
            if (move_uploaded_file($file, $dest)) {
                echo "File uploaded to: $dest<br>";
                header("Location: dashboard.php?file=" . urlencode($dest));
                exit;
            } else {
                echo "Move failed! Check permissions or path.";
            }
        } else {
            echo "Upload failed! No file detected.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload Stock Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Upload Stock Prices CSV</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <input type="file" name="csv" class="form-control" accept=".csv" required>
        </div>
        <button class="btn btn-success">Upload & View Chart</button>
    </form>
</div>
</body>
</html>
