<?php
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registerType = $_POST['register_type'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    // Validate inputs (Add more validation as needed)
    if (empty($username) || empty($password) || empty($email)) {
        die('All fields are required');
    }

    // Check if username and type already exist
    $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? AND type = ?');
    $stmt->bind_param('ss', $username, $registerType);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        die('Error: Username with the provided type already exists');
    }
    $stmt->close();

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Prepare SQL query
    $stmt = $conn->prepare('INSERT INTO users (username, password, email, type) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $username, $hashedPassword, $email, $registerType);
    if ($stmt->execute()) {
        echo 'Registration successful';
    } else {
        echo 'Error: ' . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
