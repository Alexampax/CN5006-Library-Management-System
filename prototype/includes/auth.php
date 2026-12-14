<?php

// Start session if not already started

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Check if user is logged in

function requireLogin(): void {

    if (!isset($_SESSION["user_id"])) {

        header("Location: login.html");
        exit;

    }

}


// Check user role

function requireRole(array $allowedRoles): void {

    requireLogin();

    $roleId = (int) ($_SESSION["role_id"] ?? 0);

    if (!in_array($roleId, $allowedRoles, true)) {

        http_response_code(403);

        exit("Forbidden Action");

    }

}