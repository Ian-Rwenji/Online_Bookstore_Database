<?php
$plain = "admin123"; // your chosen password
$hash = password_hash($plain, PASSWORD_DEFAULT);
echo $hash;
?>
