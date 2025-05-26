<?php
session_start();
$conn = new PDO("sqlite:/tmp/users.db");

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

// Create note if submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['note'])) {
    $noteContent = $_POST['note'];
    $noteFile = uniqid() . ".txt";

    // Save content into notes folder
    file_put_contents("notes/$noteFile", $noteContent);

    // Save mapping in DB
    $stmt = $conn->prepare("INSERT INTO notes (owner, filename) VALUES (?, ?)");
    $stmt->execute([$username, $noteFile]);
}

// Retrieve notes for user
$stmt = $conn->prepare("SELECT id, filename FROM notes WHERE owner = ?");
$stmt->execute([$username]);
$notes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QuickNotes - Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-container">
    <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>

    <?php if ($username !== 'admin'): ?>
      <p><a href="report.php">🐞 Report a Bug</a></p>
    <?php else: ?>
      <p><a href="admin.php">🔐 View Bug Reports</a></p>
    <?php endif; ?>

    <div class="notes-section">
      <h2>Your Notes</h2>
      <?php foreach ($notes as $row): ?>
        <div class="note-preview">
            <a href="note.php?note=<?php echo urlencode($row['filename']); ?>">
            <?php
              $filename = $row['filename'];
              $path = "notes/$filename";
              if (file_exists($path)) {
                  $content = file_get_contents($path);
                  echo htmlspecialchars(substr($content, 0, 60)) . '...';
              } else {
                  echo "<i>Note file missing</i>";
              }
            ?>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <h2>Add a Note</h2>
    <form method="POST">
      <textarea name="note" rows="4" style="width:100%; padding:10px; border-radius:10px;"></textarea>
      <input type="submit" value="Save Note" style="margin-top: 10px;">
    </form>
    <p style="text-align:right;">
      <a href="logout.php" style="color: red; font-weight: bold;">🚪 Logout</a>
    </p>
  </div>
</body>
</html>
