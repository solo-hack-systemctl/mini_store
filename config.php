<?php

$host = "localhost";
$user = "test";
$pass = "Password123!";
$db = "web_products";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
	die("connection failed" . $sqli->connect_error);
}

?>

