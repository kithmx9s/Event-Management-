<?php
include 'db_connect.php';
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM student WHERE username='$username'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
      $_SESSION['username'] = $username;
      $_SESSION['st_name'] = $row['st_name'];
      header("Location: profile.php");
      exit;
    } else {
      $message = "Invalid password!";
    }
  } else {
    $message = "User not found!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | UniEvent</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-container">
  <h2>Login</h2>
  <form method="POST" class="auth-form">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" class="btn">Login</button>
    <p class="link-text">Don't have an account? <a href="signup.php">Signup here</a></p>
    <p class="message"><?php echo $message; ?></p>
  </form>
</div>

</body>
</html>
