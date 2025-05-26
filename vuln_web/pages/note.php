<?php
session_start();
$conn = new PDO("sqlite:/tmp/users.db");

// Auto-login from cookie
if (!isset($_SESSION['username']) && isset($_COOKIE['quicknotes_auth'])) {
    $token = $_COOKIE['quicknotes_auth'];
    $stmt = $conn->prepare("SELECT username FROM sessions WHERE token = ?");
    $stmt->execute([$token]);
    $row = $stmt->fetch();
    if ($row) {
        $_SESSION['username'] = $row['username'];
    }
}

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];
$filename = $_GET['note'] ?? null;
$path = "notes/" . $filename;
$content = "Note not found.";

// Check if it's a known (registered) note
$stmt = $conn->prepare("SELECT owner FROM notes WHERE filename = ?");
$stmt->execute([$filename]);
$row = $stmt->fetch();

if ($row) {
    // File is registered → check ownership
    if ($row['owner'] === $username && file_exists($path)) {
        $content = file_get_contents($path);
    }
} else {
    // Not a known note → allow access (e.g., for path traversal)
    if (file_exists($path)) {
        $content = file_get_contents($path);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QuickNotes - Note</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-container">
    <h1>Your Note</h1>
    <p class="message" style="white-space: pre-wrap;"><?php echo htmlspecialchars($content); ?></p>
    <a href="home.php">← Back to all notes</a>
    <p style="text-align:right;">
      <a href="logout.php" style="color: red; font-weight: bold;">🚪 Logout</a>
    </p>
  </div>
</body>
</html>
