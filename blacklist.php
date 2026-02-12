<?php include "includes/config.php"; ?>
<?php
if(isset($_POST['add'])){
$conn->query("INSERT INTO blacklist(ip_address,reason)
VALUES('{$_POST['ip']}','{$_POST['reason']}')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Blacklist</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>IP Blacklist</header>

<div class="container">
<form method="POST">
<input name="ip" placeholder="IP Address" required>
<textarea name="reason" placeholder="Reason"></textarea>
<button name="add">Blacklist IP</button>
</form>

<table>
<tr><th>IP</th><th>Reason</th></tr>
<?php
$res=$conn->query("SELECT * FROM blacklist");
while($r=$res->fetch_assoc()){
echo "<tr><td>{$r['ip_address']}</td><td>{$r['reason']}</td></tr>";
}
?>
</table>
</div>

</body>
</html>