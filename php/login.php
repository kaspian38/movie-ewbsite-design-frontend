<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get username and password from form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);

    // Execute SQL statement
    $stmt->execute();

    // Check if user exists
    $stmt->store_result();
    if($stmt->num_rows == 1) {
        $_SESSION['username'] = $username;
        header("location: login.html");
    } else {
        $error = "Invalid username or password";
    }
}
?>
