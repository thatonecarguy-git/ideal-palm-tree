<?php

$ip = $_SERVER['REMOTE_ADDR'];
$ua = $_SERVER['HTTP_USER_AGENT'];
$time = date('Y-m-d H:i:s');


$logFile = 'ips.txt';
$logEntry = "IP: $ip | Time: $time | UA: $ua\n";
file_put_contents($logFile, $logEntry, FILE_APPEND);


header("Location: https://www.flickr.com/photos/ronnyackerman667/6065510171");
exit();
?>
