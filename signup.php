<?php
include 'db_connect.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $st_name = $_POST['st_name'];
  $contact = $_POST['contact'];
  $email = $_POST['email'];
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $dep_id = $_POST['department'];

  // Get department name from department table
  $dep_query = $conn->query("SELECT name FROM department WHERE dep_id = '$dep_id'");
  $dep_row = $dep_query->fetch_assoc();
  $dep_name = $dep_row['name'];

  $sql = "INSERT INTO student (st_name, contact, email, username, password, dep_id, dep_name)
          VALUES ('$st_name', '$contact', '$email', '$username', '$password', '$dep_id', '$dep_name')";
  if ($conn->query($sql)) {
    $message = "Signup successful! You can now <a href='login.php'>Login</a>.";
  } else {
    $message = "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup | UniEvent</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-container">
  <h2>Create Account</h2>
  <form method="POST" class="auth-form">
    <input type="text" name="st_name" placeholder="Full Name" required>
    <input type="text" name="contact" placeholder="Contact Number" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <select name="department" required>
      <option value="">-- Select Department --</option>
      <?php
      $deps = $conn->query("SELECT dep_id, name FROM department");
      while ($d = $deps->fetch_assoc()) {
        echo "<option value='{$d['dep_id']}'>{$d['name']}</option>";
      }
      ?>
    </select>

    <button type="submit" class="btn">Signup</button>
    <p class="link-text">Already have an account? <a href="login.php">Login here</a></p>
    <p class="message"><?php echo $message; ?></p>
  </form>
</div>

</body>
</html>
