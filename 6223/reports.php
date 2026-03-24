<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reports</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<header>
     <button id="toggleSidebar">☰</button>
 
    <h1>📊 Reports</h1>
    <nav>
      <a href="index.php">Dashboard</a>
      <a href="transactions.php">Transactions</a>
      <a href="reports.php">Reports</a>
      <a href="auth/logout.php" style="color:red;">Logout</a>
    </nav>
</header>

<div class="container">

<?php
include("includes/db.php"); // adjust path if needed

$username = "Guest";

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT username FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($username);
    $stmt->fetch();
    $stmt->close();
}

$income_total = 0;
$expenses_total = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Total income
    $stmt = $conn->prepare("SELECT SUM(amount) FROM transactions WHERE user_id=? AND type='income'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($income_total);
    $stmt->fetch();
    $stmt->close();

    // Total expenses
    $stmt = $conn->prepare("SELECT SUM(amount) FROM transactions WHERE user_id=? AND type='expense'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($expenses_total);
    $stmt->fetch();
    $stmt->close();
}
?>

<aside class="sidebar">
  <!-- Sidebar Header / Logo -->
  <div class="sidebar-header">
    <h2>💰 My Finance</h2>
  </div>

  <!-- Optional: User info -->
  <div class="sidebar-user">
    <p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
  </div>

  <!-- Optional: Mini summary cards -->
  <div class="sidebar-summary">
    <div class="mini-card income">Income: $<?php echo number_format($income_total, 2); ?></div>
    <div class="mini-card expenses">Expenses: $<?php echo number_format($expenses_total, 2); ?></div>
</div>
  <!-- Main navigation links -->
  <nav>
    <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="transactions.php"><i class="fas fa-exchange-alt"></i> Transactions</a>
    <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="auth/logout.php" style="color:red;">Logout</a>
  </nav>

  <!-- Optional: Quick actions -->
  <div class="sidebar-actions">
    <a href="transactions.php" class="btn">+ Add Transaction</a>
    <a href="reports.php" class="btn">📊 Reports</a>
  </div>
</aside>

    <main>
      <section class="chart">
        <h2>Monthly Report</h2>
        <canvas id="monthlyChart"></canvas>
      </section>
    </main>
</div>

<footer>
    <p>&copy; 2026 Personal Finance Dashboard | Built with ❤️</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="script.js"></script>
<script>
document.addEventListener("DOMContentLoaded", async () => {
    await fetchTransactions();

    const monthlyChartEl = document.getElementById("monthlyChart");
    if (!monthlyChartEl) return;

    const ctx = monthlyChartEl.getContext("2d");

    const income = transactions
        .filter(t => t.type === "income")
        .reduce((a,b)=>a+parseFloat(b.amount),0);

    const expenses = transactions
        .filter(t => t.type === "expense")
        .reduce((a,b)=>a+parseFloat(b.amount),0);

    const savings = income - expenses;

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: ["Income", "Expenses", "Savings"],
            datasets: [{
                label: "Monthly Report",
                data: [income, expenses, savings],
                backgroundColor: ["#27ae60","#e74c3c","#3498db"]
            }]
        }
    });
});
</script>
</body>
</html>