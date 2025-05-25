<?php
session_start();
if (!isset($_SESSION['username']) && isset($_COOKIE['quicknotes_auth'])) {
    $token = $_COOKIE['quicknotes_auth'];
    $stmt = $conn->query("SELECT username FROM sessions WHERE token = '$token'");
    $row = $stmt->fetch();
    if ($row) {
        $_SESSION['username'] = $row['username'];
    }
}

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$conn = new PDO("sqlite:/tmp/users.db");
$id = $_GET['id'];
$username = $_SESSION['username'];

$stmt = $conn->query("SELECT content FROM notes WHERE id = '$id' AND user = '$username'");
$note = $stmt->fetch();

if (!$note) {
    echo "Note not found or access denied.";
    exit;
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
    <p class="message"><?php echo $note['content']; ?></p>
    <a href="home.php">← Back to all notes</a>
    <p style="text-align:right;">
      <a href="logout.php" style="color: red; font-weight: bold;">🚪 Logout</a>
    </p>
  </div>
</body>
</html>
