<?php
include 'config.php';

// Handle Add Item Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add-item'])) {
    if (isset($_POST['item-name']) && isset($_POST['item-price']) && isset($_POST['item-image']) && isset($_POST['item-category'])) {
        $name = $_POST['item-name'];
        $price = $_POST['item-price'];
        $image = $_POST['item-image'];
        $category = $_POST['item-category'];

        if ($category == 'Wine') {
            $sql = "INSERT INTO wine_items(name, price, image) VALUES (?, ?, ?)";
        } else if ($category == 'NonAlcoholic') {
            $sql = "INSERT INTO nonalcholic_items(name, price, image) VALUES (?, ?, ?)";
        } else if ($category == 'Beer') {
            $sql = "INSERT INTO beer_items(name, price, image) VALUES (?, ?, ?)";
        } else if ($category == 'Cocktails') {
            $sql = "INSERT INTO cocktails_items(name, price, image) VALUES (?, ?, ?)";
        }

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sds", $name, $price, $image);
            if ($stmt->execute()) {
                echo "New item added successfully";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Handle Delete Item Request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete-item'])) {
    if (isset($_POST['item-id']) && isset($_POST['item-category'])) {
        $item_id = $_POST['item-id'];
        $category = $_POST['item-category'];

        if ($category == 'Wine') {
            $sql = "DELETE FROM wine_items WHERE id = ?";
        } else if ($category == 'NonAlcoholic') {
            $sql = "DELETE FROM nonalcholic_items WHERE id = ?";
        } else if ($category == 'Beer') {
            $sql = "DELETE FROM beer_items WHERE id = ?";
        } else if ($category == 'Cocktails') {
            $sql = "DELETE FROM cocktails_items WHERE id = ?";
        }

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $item_id);
            if ($stmt->execute()) {
                echo "Item deleted successfully";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Required data is missing.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Admin - Manage Items</title>
</head>
<body>

<div class="item-category">
    <h2>Add New Item</h2>
    <form id="add-item-form" method="POST" action="">
        <label for="item-category">Category:</label>
        <select id="item-category" name="item-category" required>
            <option value="Wine">Wine</option>
            <option value="NonAlcoholic">Non-Alcoholic</option>
            <option value="Beer">Beer</option>
            <option value="Cocktails">Cocktails</option>
        </select>
        
        <label for="item-name">Item Name:</label>
        <input type="text" id="item-name" name="item-name" required>
        
        <label for="item-price">Price:</label>
        <input type="text" id="item-price" name="item-price" required>
        
        <label for="item-image">Image URL:</label>
        <input type="text" id="item-image" name="item-image" required>
        
        <button type="submit" name="add-item">Add Item</button>
    </form>
</div>

<div class="item-category">
    <h2>Delete Item</h2>
    <form id="delete-item-form" method="POST" action="">
        <label for="item-category">Category:</label>
        <select id="item-category" name="item-category" required>
            <option value="Wine">Wine</option>
            <option value="NonAlcoholic">Non-Alcoholic</option>
            <option value="Beer">Beer</option>
            <option value="Cocktails">Cocktails</option>
        </select>
        
        <label for="item-id">Item ID:</label>
        <input type="number" id="item-id" name="item-id" required>
        
        <button type="submit" name="delete-item">Delete Item</button>
    </form>
</div>

</body>
</html>
