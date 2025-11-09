<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $dep_name = $_POST['dep_name'];
  $num_students = $_POST['num_students'];

  $sql = "INSERT INTO department (name, num_students) VALUES ('$dep_name', '$num_students')";
  if ($conn->query($sql) === TRUE) {
    $message = "✅ Department added successfully!";
  } else {
    $message = "❌ Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Department | Admin</title>
<link rel="stylesheet" href="admin_form.css">
</head>
<body>
<div class="container">
  <h2>Add New Department</h2>
  <form method="POST" class="form-box">
    <label>Department Name:</label>
    <input type="text" name="dep_name" required>

    <label>Number of Students:</label>
    <input type="number" name="num_students" required>

    <button type="submit" class="btn">Add Department</button>
  </form>

  <p class="message"><?php echo $message; ?></p>

  <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>
</body>
</html>
