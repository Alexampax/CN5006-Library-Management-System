<?php

// Database configuration

$dbHost = "sql204.infinityfree.com";
$dbName = "if0_43397864_librarysys";
$dbUsername = "if0_43397864";
$dbPassword = "WXjWDIES3dUjz";

// Create database connection

try {

$dsn = "mysql:host=$dbHost;port=3306;dbname=$dbName;charset=utf8mb4";

$pdo = new PDO($dsn, $dbUsername, $dbPassword);

    // Enable PDO error handling
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Fetch database results as associative arrays
    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    error_log($e->getMessage());

    die("Database connection failed.");

}