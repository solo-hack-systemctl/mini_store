<?php

require "config.php";

error_reporting(E_ALL);
ini_set("display_errors", 1);

if (!isset($_POST["product_id"]) || !isset($_POST["quantity"])) {
	echo "<h1>product_id or quantity missing.<h1>";
	echo "<p><a href='display_products.php'>View Products</a></p>";
	exit;
}

$product_id = (int) $_POST["product_id"];
$quantity = (int) $_POST["quantity"];



if ($quantity < 1) {
        echo "<p><strong>Quantity must be at least 1.</strong></p>";
	echo "<p><a href='display_products.php'>Back to products</a></p>";
	exit;
}

$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = $mysqli->query($sql);

$row = $result->fetch_assoc();
if (!$row) {
	echo "<p><strong>Product not found.</strong></p>";
	echo "<p><a href='display_products.php'>Back to products</a></p>";
	exit;
}

echo "<h1>Order Summary</h1>";

echo "<p>" . $row["product_name"] . "</p>";

$price = $row["price"];
$subtotal = $price * $quantity;
$tax = $subtotal * 0.08;
$total = $subtotal + $tax;

echo "<p>Quantity: " . $quantity . "</p>";
echo "<p>Price: $" . number_format($price, 2) . "</p>";
echo "<p>Subtotal: $" . number_format($subtotal, 2) . "</p>";
echo "<p>Tax: $" . number_format($tax, 2) . "</p>";
echo "<p>Total: $" . number_format($total, 2) . "</p>";


?>

<form method="POST" action="place_order.php">
	<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
	<input type="hidden" name="quantity" value="<?php echo $quantity; ?>">
	<button type="submit">place order</button>
</form>

