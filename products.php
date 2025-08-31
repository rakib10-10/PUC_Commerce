<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['product-name']);
    $category = $conn->real_escape_string($_POST['product-category']);
    $price = $conn->real_escape_string($_POST['product-price']);
    $status = $conn->real_escape_string($_POST['product-status']);

    $sql = "INSERT INTO products (name, category, price, status) VALUES ('$name', '$category', '$price', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "New product added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
