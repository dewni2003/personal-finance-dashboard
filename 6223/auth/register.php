<?php
session_start();

// Use a relative path to include db.php
include("../includes/db.php"); // Make sure "includes" folder is one level up from this file

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($username) || empty($email) || empty($password)) {
        $message = "Please fill in all fields!";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Email already registered!";
        } else {
            // Insert new user securely
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $username, $email, $hashed_password);

            if ($insert->execute()) {
                $message = "Registered successfully! You can now <a href='login.php'>login</a>.";
            } else {
                $message = "Error: Could not register. Try again!";
            }
            $insert->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>💰 Personal Finance Dashboard</h1>
    <nav>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<main class="centered">
    <div class="card login-card">
        <h2>Register</h2>

        <?php if($message) echo "<p class='error'>$message</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>

        <p>
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>
</main>

<footer>
    <p>&copy; 2026 Personal Finance Dashboard | Built with ❤️</p>
</footer>

</body>
</html>