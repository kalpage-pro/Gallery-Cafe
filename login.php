<?php
session_start();
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginType = $_POST['login_type'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate inputs (Add more validation as needed)
    if (empty($username) || empty($password)) {
        die('Username and password are required');
    }

    // Prepare SQL query
    $stmt = $conn->prepare('SELECT * FROM users WHERE username = ? AND type = ?');
    $stmt->bind_param('ss', $username, $loginType);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user['type'];
            
            // Redirect based on user type
            if ($user['type'] === 'admin') {
                header('Location: Admin.php');
            } elseif ($user['type'] === 'user') {
                header('Location: The Gallery Cafe.html');
            } else {
                header('Location: Opstaff.php');
            }
            exit();
        } else {
            echo 'Invalid password';
        }
    } else {
        echo 'No user found with the provided username and type';
    }
}
?>
