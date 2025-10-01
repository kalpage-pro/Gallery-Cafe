<?php
include 'config.php'; // Make sure this file contains the correct database connection details

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $parking_availability = $_POST['parking'];
    $capacity = $_POST['capacity'];

    // Prepare the SQL statement
    $sql = "INSERT INTO reservations (name, email, number, location, date, time, parking_availability, table_capacity) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters and execute statement
        $stmt->bind_param("ssssssss", $name, $email, $number, $location, $date, $time, $parking_availability, $capacity);
        if ($stmt->execute()) {
            echo "Reservation saved successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
