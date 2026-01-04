<?php
$password = "Admin123"; // password yang admin akan guna semasa login
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "<br>";
echo "Hash: " . $hash . "<br>";
?>
