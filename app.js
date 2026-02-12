setInterval(function(){
    fetch('monitor.php')
    .then(response => response.text())
    .then(data => console.log("Auto Threat Generated"));
}, 15000); // Every 15 seconds