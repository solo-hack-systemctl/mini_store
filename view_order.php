<?php

require "config.php";

error_reporting(E_ALL);
ini_set("display_errors", 1);

if (!isset($_GET["order_id"])) {
	die("missing ORDER_ID");
}

$order_id = (int) $_GET["order_id"];

$sql = "SELECT orders.order_id, products.product_name, orders.quantity, orders.subtotal, orders.tax, orders.price, orders.total FROM orders JOIN products ON orders.product_id = products.product_id WHERE orders.order_id = $order_id";

$result = $mysqli->query($sql);

$row = $result->fetch_assoc();

if (!$row) {
	die("order not found");
}

echo "<h1>Order Details</h1>";
echo "<p><strong>Order #:</strong> " . $row["order_id"] . "</p>";
echo "<p><strong>Product: </strong>" . $row["product_name"] . "</p>";
echo "<p><strong>Quantity: </strong>" . $row["quantity"] . "</p>";
echo "<p><strong>Subtotal: </strong> $" . $row["subtotal"] . "</p>";
echo "<p><strong>Tax: </strong> $". $row["tax"] . "</p>";
echo "<p><strong>Total: </strong> $" . $row["total"] . "</p>";


echo "<p><a href='display_products.php'>Back to Products</a></p>";


?>


