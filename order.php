<?php

require "config.php";

error_reporting(E_ALL);
ini_set("display_errors", 1);

if (!isset($_GET["product_id"])) {
	echo "<p><strong>Product_id not found.";
	echo "<p><a href='display_products.php'>View Products</a></p>";
	exit;
}


$product_id = (int)$_GET["product_id"];


$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = $mysqli->query($sql);

$row = $result->fetch_assoc();

if (!$row) {
	echo "<p><strong>Product not found.</strong></p>";
	echo "<p><a href='display_products.php'>View Products</a></p>";
	exit;
}

	echo "<p>" . $row["product_name"] . " - $" . $row["price"] . "</p>";
	echo "<form method='POST' action='checkout.php'>";
	echo "<input type='hidden' name='product_id' value='" . $row["product_id"] . "'>";
	echo "Quantity: <input type='number' name='quantity' value='1' min='1'>";
	echo "<button type='submit'>confirm</button>";
	echo "</form>";



?>

