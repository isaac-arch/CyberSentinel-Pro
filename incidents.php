<?php include "includes/config.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Incidents</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>Incident Log</header>

<nav>
<a href="index.php">Home</a>
<a href="dashboard.php">Dashboard</a>
</nav>

<div class="container">
<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Severity</th>
<th>IP</th>
<th>Country</th>
<th>Risk</th>
<th>Status</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM incidents ORDER BY id DESC");
while($row = $result->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['title']}</td>
<td>{$row['severity']}</td>
<td>{$row['source_ip']}</td>
<td>{$row['country']}</td>
<td>{$row['risk_score']}</td>
<td>{$row['status']}</td>
</tr>";
}
?>
</table>
</div>

</body>
</html>