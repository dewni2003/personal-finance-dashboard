<?php
session_start();
include("../includes/db.php");

$message = '';


if (isset($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($user_id, $hashed_password);

    if ($stmt->num_rows === 1) {
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION["user_id"] = $user_id;
            header("Location: ../index.php"); 
            exit;
        } else {
            $message = "Wrong password!";
        }
    } else {
        $message = "User not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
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
      <h2>Login</h2>

      <?php if($message) echo "<p class='error'>$message</p>"; ?>

      <form method="POST">
                 <input type="email" name="email" placeholder="Email" required>
                 <input type="password" name="password" placeholder="Password" required>
                 <button type="submit">Login</button>
      </form>

      <p>
        Don't have an account? <a href="register.php">Register</a>
      </p>
    </div>

  </main>

<footer>
  <p>&copy; 2026 Personal Finance Dashboard | Built with ❤️</p>
</footer>

</body>
</html>