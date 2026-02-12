<?php include "includes/config.php"; ?>
<?php
$total = $conn->query("SELECT id FROM incidents")->num_rows;
$critical = $conn->query("SELECT id FROM incidents WHERE severity='Critical'")->num_rows;
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>Threat Dashboard</header>

<nav>
<a href="index.php">Home</a>
<a href="incidents.php">Incidents</a>
<a href="analytics.php">Analytics</a>
</nav>

<div class="container">
<div class="card">
<h3>Total Incidents: <?php echo $total; ?></h3>
<h3>Critical Threats: <?php echo $critical; ?></h3>
</div>
</div>

</body>
</html>