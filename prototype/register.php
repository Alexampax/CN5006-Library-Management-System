<?php

// Only allow POST requests

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html");
    exit;
}


// Get form data

$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";
$registrationCode = trim($_POST["registration_code"] ?? "");


// Server-side validation

$errors = [];

if (strlen($username) < 3 || strlen($username) > 50) {
    $errors[] = "Το username πρέπει να έχει 3-50 χαρακτήρες.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Το email δεν είναι έγκυρο.";
}

if (strlen($email) > 150) {
    $errors[] = "Το email είναι πολύ μεγάλο.";
}

if (strlen($password) < 8) {
    $errors[] = "Το password πρέπει να έχει τουλάχιστον 8 χαρακτήρες.";
}


// Registration codes

$registrationCodes = [
    "member" => "MEMB2026",
    "librarian" => "LIBR2026"
];

if (!array_key_exists($role, $registrationCodes)) {

    $errors[] = "Μη έγκυρος ρόλος.";

} elseif (!hash_equals($registrationCodes[$role], $registrationCode)) {

    $errors[] = "Ο ειδικός κωδικός εγγραφής είναι λανθασμένος.";

}


// Stop if validation fails

if (!empty($errors)) {

    http_response_code(422);

    foreach ($errors as $error) {
        echo htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "<br>";
    }

    exit;
}


// Database connection

require_once __DIR__ . "/config/database.php";


try {

    // Check username

    $checkUsername = $pdo->prepare(
        "SELECT COUNT(*) FROM users WHERE username = :username"
    );

    $checkUsername->execute([
        "username" => $username
    ]);

    if ($checkUsername->fetchColumn() > 0) {
        exit("Το username χρησιμοποιείται ήδη.");
    }


    // Check email

    $checkEmail = $pdo->prepare(
        "SELECT COUNT(*) FROM users WHERE email = :email"
    );

    $checkEmail->execute([
        "email" => $email
    ]);

    if ($checkEmail->fetchColumn() > 0) {
        exit("Το email χρησιμοποιείται ήδη.");
    }


    // Get role ID

    $roleQuery = $pdo->prepare(
        "SELECT role_id FROM roles WHERE role_name = :role"
    );

    $roleQuery->execute([
        "role" => $role
    ]);

    $roleId = $roleQuery->fetchColumn();

    if ($roleId === false) {
        throw new RuntimeException("Role not found.");
    }


    // Hash password

    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    // Insert new user

    $insertQuery = $pdo->prepare(
        "INSERT INTO users
        (username, email, password_hash, role_id)
        VALUES
        (:username, :email, :password_hash, :role_id)"
    );

    $insertQuery->execute([
        "username" => $username,
        "email" => $email,
        "password_hash" => $passwordHash,
        "role_id" => $roleId
    ]);


header("Location: login.html?registered=1");
exit;


} catch (PDOException $e) {

    error_log($e->getMessage());

    if (($e->errorInfo[1] ?? null) === 1062) {
        echo "Το username ή το email χρησιμοποιείται ήδη.";
    } else {
        echo "Παρουσιάστηκε πρόβλημα κατά την εγγραφή.";
    }

} catch (RuntimeException $e) {

    error_log($e->getMessage());

    echo "Παρουσιάστηκε πρόβλημα με τον επιλεγμένο ρόλο.";

}

?>