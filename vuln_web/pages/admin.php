<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$conn = new PDO("sqlite:/tmp/users.db");
$reports = $conn->query("SELECT reporter, content FROM bug_reports ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Bug Reports</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-container">
    <p style="text-align:right;">
      <a href="logout.php" style="color: red; font-weight: bold;">🚪 Logout</a>
    </p>
    <h1>Bug Reports</h1>
    <?php foreach ($reports as $r): ?>
      <div class="message">
        <strong>From <?php echo htmlspecialchars($r['reporter']); ?>:</strong><br>
        <?php echo $r['content']; ?> <!-- intentionally unescaped for XSS simulation -->
      </div>
    <?php endforeach; ?>
  </div>
</body>
</html>