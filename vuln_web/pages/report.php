<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

if ($_SESSION['username'] === 'admin') {
    header("Location: admin.php");
    exit;
}

$conn = new PDO("sqlite:/tmp/users.db");
$reporter = $_SESSION['username'];

// If visiting a report link with a ?url param (optional feature)
if (isset($_GET['url'])) {
    $url = $_GET['url'];
    echo "<h2>Visiting Reported URL</h2>";
    echo "<iframe src='" . htmlspecialchars($url, ENT_QUOTES) . "' width='100%' height='400'></iframe>";
    exit;
}

// Handle new bug report
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report'])) {
    $report = trim($_POST['report']);
    $stmt = $conn->prepare("INSERT INTO bug_reports (reporter, content) VALUES (:reporter, :content)");
    $stmt->execute([
        ':reporter' => $reporter,
        ':content' => $report
    ]);
}

// Fetch user's previous reports
$stmt = $conn->prepare("SELECT content FROM bug_reports WHERE reporter = :reporter");
$stmt->execute([':reporter' => $reporter]);
$reports = $stmt->fetchAll() ?: [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Report a Bug - QuickNotes</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-container">
    <h1>Report a Bug</h1>
    <form method="POST">
      <textarea name="report" rows="4" style="width:100%; padding:10px;" required></textarea>
      <input type="submit" value="Submit Bug Report">
    </form>

    <h2>Your Reports</h2>
    <?php foreach ($reports as $r): ?>
      <div class="message"><?php echo $r['content']; ?></div>
    <?php endforeach; ?>
    <p style="text-align:right;">
      <a href="logout.php" style="color: red; font-weight: bold;">🚪 Logout</a>
    </p>
  </div>
</body>
</html>
