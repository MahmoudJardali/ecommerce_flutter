<?php 

$to = "mahmoudjardali8@gmail.com";
$title = "Subject";
$body = "Message";
$header = "From: support@gmail.com" ."\n" . "CC: mahmoud@gmail.com";

mail($to, $title, $body, $header);

?>