<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: messages.php");
    exit;
}

$messageId = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$messageId || $messageId < 1) {
    header("Location: messages.php");
    exit;
}

$sql = "DELETE FROM messages WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $conn->close();
    header("Location: messages.php?status=error");
    exit;
}

$stmt->bind_param("i", $messageId);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();

    header("Location: messages.php?status=deleted");
    exit;
}

$stmt->close();
$conn->close();

header("Location: messages.php?status=error");
exit;
?>