<?php include "includes/config.php"; ?>
<?php
$high = $conn->query("SELECT id FROM incidents WHERE severity='High'")->num_rows;
$critical = $conn->query("SELECT id FROM incidents WHERE severity='Critical'")->num_rows;
$medium = $conn->query("SELECT id FROM incidents WHERE severity='Medium'")->num_rows;
$low = $conn->query("SELECT id FROM incidents WHERE severity='Low'")->num_rows;
?>
<!DOCTYPE html>
<html>
<head>
<title>Analytics</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>Threat Analytics</header>

<div class="container">
<div class="card">Critical: <?php echo $critical; ?></div>
<div class="card">High: <?php echo $high; ?></div>
<div class="card">Medium: <?php echo $medium; ?></div>
<div class="card">Low: <?php echo $low; ?></div>
</div>

</body>
</html>