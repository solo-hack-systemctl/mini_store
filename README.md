Mini Store Readme

Summary:
Mini Store is a beginner PHP and MySQL web application build to practice the full requeset flow of a small e-commerts
system. The project lets a user browse products, choose a quantity, review an order summary, place and order, and view
the saved order details.

This project was build to strengthen backend fundamentals such as:
- connect PHP to MySQL
- handling GET and POST request
- validating user input
- querying and inserting database records
- joining tables to display related data
- testing and debugging edge cases

Used
- PHP
- MySQL/MariaDB
- Apache on WSL
- HTML

Features
- Display products from the database.
- Select a product and quantity.
- Generate and order summart with subtatal, tax, and total.
- Insert order into the database.
- View saved order details by order ID.
- Handle common invalid-input cases with user-friendly messages.

Porject Flow

+ display_products.php
+ order.php (GET product_id)
+ checkout.php (POST product_id, quantity)
+ place_order.php (INSERT order into database)
+ view_order.php (GET order_id)

What I Practiced

+ Backend request flow
	I used both $_GET and $_POST to pass data between pages and learned when each one should be used.

+ Database inertaction
	I queried product data, inserted order records, and used a join to show saved order details with the related
product name.

+ Validation and debugging
	I tested the application with missing and invalid inputs, then updated the code to stop bad requests cleanly 
instead of showing warnings or blank pages.

Testing and Debugging Notes

1. Missing product_id in order.php
Test: Accessed order.php without product_id in the URL
Result: PHP warning: undefined array key product_id
Fix: Added (!isset($_GET["product_id"]) check, displayed a user-friendly message, and stopped execution
Lession: Always validate GET input before using it.

2. Fake product_id in order.php
Test: Accessed order.php with a non-existing product_id such as 999999
Result: Blank page because no database row was returned
Fix: Checked the query resuly with fetch_assoc() and displayed a "product not found" message when no record existed
Lession: A successful query does not gurantee that data exists.

3. Direct access to checkout.php
Test: Opened checkout.php without submitting the form first
Result: Required POST data was missing
Fix: Added validation for $_POST["product_id"] and $_POST["quantity"], then displayed a message and navigation link
Lesson: Pages taht depend on POST data must validate required input before running calculations or queries.

4. Fake product_id submitted to checkout.php
Test: Modified the hidden input to send a non-exestent product_id
Result: The flow continued until later pages failed because no valid product existed
Fix: Checked whether the database query returned a real product before showing the summary page
Lesson: Submitted IDs must always be validated against the database.

5. Invalid quantity values
Test: Submitted quantity values such as 0, negative numbers, or empty input
Result: The order logic could continue with invalid data
Fix: Added quantity validation before calculations and order
Lesson: Input validation protects both the user experience and database integrity.

Key Concepts Learned
- $_GET VS $_POST
- isset() for input validation
- fetch_assoc() for reading query results
- why single-row queries should not use a while loop
	while only when you expect MANY row
	fetch_assoc() when you expect ONE
- why input must be validated at every step
	Every page must protect itself independently
- why query success in different from "record exists"
	query success does not mean data found
	"SELECT * FROM products WHERE product_id=99999"
	query will run but it doesnt meant that product_id exists
- how to use insert_id to retrive the last inserted order ID
	$sql = "INSERT INTO orders (.....) VALUES (.......)";
	$result = $mysqli->query($sql);
this are new data that gets inserted into db
	$order_id = $mysqli->insert_id;
this will get the new ID that was inserted!

Next Project 
My next project will build on this foundation by adding:
- user registration
- login and logout
- session-based authentication
- protected product pages
- user-specific order history

This project represents my starting point in building database-driven PHP application, while the next project will focus
on authentication and access control.
