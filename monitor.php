<?php
include "includes/config.php";

$titles = ["SQL Injection Attempt","Brute Force Login","Malware Upload","DDoS Attack","XSS Attack"];
$ips = ["192.168.0.1","45.23.12.90","103.21.55.11","88.45.22.67"];
$countries = ["USA","China","Russia","Germany","Nigeria"];

$title = $titles[array_rand($titles)];
$ip = $ips[array_rand($ips)];
$country = $countries[array_rand($countries)];
$risk = rand(20,100);

if($risk > 80) $severity="Critical";
elseif($risk > 60) $severity="High";
elseif($risk > 40) $severity="Medium";
else $severity="Low";

$conn->query("INSERT INTO incidents(title,description,severity,source_ip,country,risk_score)
VALUES('$title','Auto detected suspicious activity','$severity','$ip','$country',$risk)");
?>