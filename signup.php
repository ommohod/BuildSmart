<?php
include("db.php"); // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user input
    $username = $_POST["username"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    // Check if passwords match
    if ($password !== $confirmPassword) {
        die("Passwords do not match. <a href='Sign Up.html'>Try Again</a>");
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Check if email already exists
    $checkQuery = "SELECT * FROM users WHERE email = $1";
    $checkResult = pg_query_params($conn, $checkQuery, array($email));

    if (pg_num_rows($checkResult) > 0) {
        die("Email already exists. <a href='login.html'>Login Here</a>");
    }

    // Insert the new user into the database
    $query = "INSERT INTO users (username, email, phone, password) VALUES ($1, $2, $3, $4)";
    $result = pg_query_params($conn, $query, array($username, $email, $phone, $hashedPassword));

    if ($result) {
        // Redirect to login page after successful signup
        header("Location: login.html");
        exit();
    } else {
        echo "Error: " . pg_last_error($conn);
    }
}
?>
