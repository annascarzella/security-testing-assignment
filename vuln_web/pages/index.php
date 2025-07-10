<?php
session_start();
$conn = new PDO("sqlite:/tmp/users.db");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE name = '$username' AND password = '$password'";
    $stmt = $conn->query($query);
    $results = $stmt->fetchAll();

    if (count($results) > 0) {
        $_SESSION['username'] = $results[0]['name'];
        $token = bin2hex(random_bytes(16)); // Secure 32-char token
        $conn->exec("INSERT INTO sessions (token, username) VALUES ('$token', '$username')");
        setcookie("quicknotes_auth", $token, time() + 3600, "/");

        header("Location: home.php");
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QuickNotes - Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-container">
    <h1>QuickNotes</h1>
    <h2>Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Login">
    </form>

    <?php if (isset($error)): ?>
      <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>
  </div>
</body>
</html>