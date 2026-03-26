<?php

require "config.php";

error_reporting(E_ALL);
ini_set("display_errors", 1);


$sql = "SELECT * FROM products";
$result = $mysqli->query($sql);

while ($row = $result->fetch_assoc()) {
	echo "<p>" . $row["product_name"] . " - $" . $row["price"] . "</p>";
	echo "<p><a href='order.php?product_id=" . $row["product_id"] . "'>view product</a></p>";

}
?>

