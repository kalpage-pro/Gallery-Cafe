<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['item-id']) && isset($_POST['table'])) {
        $item_id = $_POST['item-id'];
        $table = $_POST['table'];

        // Validate table name to prevent SQL injection
        $valid_tables = ['breakfast_items', 'dinner_items'];
        if (!in_array($table, $valid_tables)) {
            echo "Invalid table name";
            exit();
        }

        $sql = "DELETE FROM $table WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            // Debugging output
            echo "Deleting from table: " . $table . " with item ID: " . $item_id . "<br>";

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
    $conn->close();

    // Redirect back to the admin page
    header("Location: admin.php");
    exit();
}
?>







<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['item-id']) && isset($_POST['table'])) {
        $item_id = $_POST['item-id'];
        $table = $_POST['table'];

        // Debugging information
        echo "Item ID: " . htmlspecialchars($item_id) . "<br>";
        echo "Table: " . htmlspecialchars($table) . "<br>";

        // Validate table name to prevent SQL injection
        $valid_tables = ['wine_items', 'nonalcholic_items', 'beer_items', 'cocktails_items'];
        if (!in_array($table, $valid_tables)) {
            echo "Invalid table name.";
            exit();
        }

        $sql = "DELETE FROM $table WHERE id = ?";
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
    $conn->close();

    // Redirect back to the admin page
    header("Location: BAdmin.php");
    exit();
}
?>
