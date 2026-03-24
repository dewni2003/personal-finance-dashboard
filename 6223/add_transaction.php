<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION["user_id"])) {
    http_response_code(403);
    echo "Not logged in";
    exit;
}

$user_id = $_SESSION["user_id"];
$description = $_POST["description"];
$amount = $_POST["amount"];
$type = $_POST["type"];

$stmt = $conn->prepare("INSERT INTO transactions (user_id, description, amount, type) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isds", $user_id, $description, $amount, $type);
$stmt->execute();
$stmt->close();

echo "Transaction added successfully";
?>