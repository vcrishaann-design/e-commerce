<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // product info
    $product_id   = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price        = (float) $_POST['price'];
    $total_order  = (int) $_POST['quantity'];

    // customer info
    $customer_name  = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $address        = mysqli_real_escape_string($conn, $_POST['address']);

    // calculate total price
    $total_price = $price * $total_order;

    // check current stock
    $sql_stock = "SELECT stocks FROM products WHERE product_id = '$product_id'";
    $result_stock = mysqli_query($conn, $sql_stock);
    $row_stock = mysqli_fetch_assoc($result_stock);

    if (!$row_stock) {
        die("Error: Product not found in stock.");
    }

    $current_stock = (int) $row_stock['stocks'];

    if ($total_order > $current_stock) {
        echo "Order exceeds available stock! Only $current_stock left.";
    } else {

        // insert order INCLUDING customer details
        $sql_insert = "
            INSERT INTO data2 
            (product_id, product_name, customer_name, contact_number, address, price, quantity, total_price, order_time)
            VALUES 
            ('$product_id', '$product_name', '$customer_name', '$contact_number', '$address', '$price', '$total_order', '$total_price', NOW())
        ";

        if (mysqli_query($conn, $sql_insert)) {

            // deduct stock
            $new_stock = $current_stock - $total_order;
            $sql_update = "UPDATE products SET stocks = '$new_stock' WHERE product_id = '$product_id'";
            mysqli_query($conn, $sql_update);

            header("Location: products.php?order=success");
            exit;

        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
