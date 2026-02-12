<?php
include "includes/config.php";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=incident_report.xls");

$res=$conn->query("SELECT * FROM incidents");

echo "ID\tTitle\tSeverity\tIP\tCountry\tRisk\tStatus\n";

while($row=$res->fetch_assoc()){
echo "{$row['id']}\t{$row['title']}\t{$row['severity']}\t{$row['source_ip']}\t{$row['country']}\t{$row['risk_score']}\t{$row['status']}\n";
}
?>