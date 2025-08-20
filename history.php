<?php
// history.php
include 'config.php';

// Get the service name from URL
$service = isset($_GET['service']) ? escapeshellcmd($_GET['service']) : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Service History - <?= htmlspecialchars($service); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3><i class="bi bi-clock-history"></i> History for <span class="text-primary"><?= htmlspecialchars($service); ?></span></h3>
    <hr>

    <div class="card shadow-sm">
      <div class="card-body">
        <pre style="max-height: 500px; overflow-y: auto; background: #f8f9fa; padding: 15px;">
<?php
if ($service) {
    // Fetch last 50 log lines
    $output = shell_exec("journalctl -u " . $service . " -n 50 --no-pager 2>&1");
    echo htmlspecialchars($output ?: "No logs found or insufficient permissions.");
} else {
    echo "No service specified.";
}
?>
        </pre>
      </div>
    </div>

    <a href="index.php" class="btn btn-secondary mt-3"><i class="bi bi-arrow-left"></i> Back</a>
  </div>
</body>
</html>

