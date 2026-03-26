<?php

require "config.php";

error_reporting(E_ALL);
ini_set("display_errors", 1);

if (!isset($_POST["product_id"]) || !isset($_POST["quantity"])) {
	die("missing product_id or quantity: ");
}


$product_id = $_POST["product_id"];
$quantity = $_POST["quantity"];

if ($quantity < 1) {
        echo "<p><strong>Quantity must be at least 1.</strong></p>";
        echo "<p><a href='display_products.php'>Back to products</a></p>";
        exit;
}

$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = $mysqli->query($sql);

$row = $result->fetch_assoc();

if (!$row) {
	die("bad query");
}

$price = $row["price"];
$subtotal = $price * $quantity;
$tax = $subtotal * 0.08;
$total = $tax + $subtotal;

$sql2 = "INSERT INTO orders (product_id, quantity, subtotal, tax, price, total) VALUES ($product_id, $quantity, $subtotal, $tax, $price, $total)";


if ($mysqli->query($sql2)) {
	$order_id = $mysqli->insert_id;

	echo "<p><a href='view_order.php?order_id=$order_id'>View Order #$order_id</a></p>";
	echo "<h1>THANK YOU FOR YOUR PURCHASE.</h1>";
	echo "<p>Order Placed Successfully.</p>";
	echo "<p><a href='display_products.php'>Back to products</a></p>";
} else {
	echo "Error" . $mysqli->error;
}

?>
