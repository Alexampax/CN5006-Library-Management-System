<?php

// Only allow POST requests

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: login.html");
    exit;

}
// Start session

session_start();


// Get form data

$email = trim($_POST["email"] ?? "");

$password = $_POST["password"] ?? "";


// Validate input

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {

    http_response_code(400);

    exit("Please enter valid login details.");

}
// Database connection

require_once __DIR__ . "/config/database.php";

try {

    // Find user by email

    $query = $pdo->prepare(
        "SELECT user_id, username, password_hash, role_id
         FROM users
         WHERE email = :email
         LIMIT 1"
    );

    $query->execute([
        "email" => $email
    ]);

    $user = $query->fetch();
    // Verify user credentials

if (!$user || !password_verify($password, $user["password_hash"])) {

    http_response_code(401);

    exit("Invalid email or password.");

}
// Regenerate session ID for security

session_regenerate_id(true);


// Store user information

$_SESSION["user_id"] = (int) $user["user_id"];

$_SESSION["username"] = $user["username"];

$_SESSION["role_id"] = (int) $user["role_id"];


// Redirect to dashboard

header("Location: dashboard.php");

exit;
} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    exit("A server error occurred. Please try again.");

}