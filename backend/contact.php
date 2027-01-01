<?php

// Connect to the database
require_once __DIR__ . "/../config/database.php";

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit;
}

// Get form data
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

// Validate required fields
if (empty($name) || empty($email) || empty($message)) {
    header("Location: ../index.php?status=empty#contact");
    exit;
}

// Validate name
if (strlen($name) > 100 || !preg_match("/^[\p{L}\s'-]+$/u", $name)) {
    header("Location: ../index.php?status=invalid_name#contact");
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    header("Location: ../index.php?status=invalid_email#contact");
    exit;
}

// Validate message length
if (strlen($message) > 5000) {
    header("Location: ../index.php?status=message_too_long#contact");
    exit;
}

// Prepare SQL statement
$sql = "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: ../index.php?status=error#contact");
    exit;
}

// Bind form values
$stmt->bind_param("sss", $name, $email, $message);

// Execute statement
if ($stmt->execute()) {
    header("Location: ../index.php?status=success#contact");
} else {
    header("Location: ../index.php?status=error#contact");
}

// Close resources
$stmt->close();
$conn->close();

exit;

?>