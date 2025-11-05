<?php
// dashboard.php
session_start();

if (!isset($_SESSION['user_id'])) {
    // Arahkan ke halaman login jika belum login
    header('Location: login_safe.php');
    exit;
}

// Hindari notice jika session belum di-set
$fullName = $_SESSION['full_name'] ?? ($_SESSION['username'] ?? 'User');
$demoMode = $_SESSION['demo_mode'] ?? 'unknown';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
</head>
<body>
  <h2>Dashboard</h2>
  <p>Selamat datang, <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></p>
  <p>Mode demo: <?= htmlspecialchars($demoMode, ENT_QUOTES, 'UTF-8') ?></p>
  <p><a href="logout.php">Logout</a></p>
</body>
</html>
