<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"] ?? 'user'; // Optional role handling

    // Demo credentials only
    $demo_email = "demo@example.com";
    $demo_password = "demo123";

    if ($email === $demo_email && $password === $demo_password) {
        $_SESSION["username"] = "DemoUser";
        $_SESSION["email"] = $demo_email;
        $_SESSION["role"] = $role;

        // Set a session flag for popup display on main1.html
        $_SESSION["showPopup"] = true;

        // Properly redirect using PHP header
        header("Location: main1.html");
        exit();
    } else {
        echo "Invalid email or password. <a href='login.html'>Try Again</a>";
    }
} else {
    // Only POST requests allowed here
    http_response_code(405);
    echo "Method Not Allowed. Please use the login form.";
}
?>
