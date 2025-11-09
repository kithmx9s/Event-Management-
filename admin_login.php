<?php
include 'db_connect.php';
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Verify admin credentials
  $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $_SESSION['admin'] = $username;
    header("Location: admin_dashboard.php");
    exit();
  } else {
    $message = "Invalid Username or Password!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | UniEvent</title>
<link rel="stylesheet" href="admin_login.css">
</head>
<body>

<div class="login-container">
  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="POST" class="login-form">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="login-btn">Login</button>
      <p class="message"><?php echo $message; ?></p>
    </form>
  </div>
</div>

</body>
</html>
