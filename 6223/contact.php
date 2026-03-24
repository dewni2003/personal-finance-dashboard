<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $conn->query("INSERT INTO messages (name,email,message)
                  VALUES ('$name','$email','$message')");
}
?>

<form method="POST">
    <input name="name" placeholder="Name" required>
    <input name="email" placeholder="Email" required>
    <textarea name="message" required></textarea>
    <button type="submit">Send</button>
</form>