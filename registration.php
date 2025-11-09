<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['username'])) {
  header("Location: reg.html");
  exit;
}

$username = $_SESSION['username'];
$event_id = $_GET['event_id'] ?? '';

$studentQuery = "SELECT * FROM student WHERE username='$username'";
$studentResult = $conn->query($studentQuery);
$student = $studentResult->fetch_assoc();

$eventQuery = "SELECT * FROM events WHERE event_id='$event_id'";
$eventResult = $conn->query($eventQuery);
$event = $eventResult->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $event_id = $_POST['event_id'];
  $event_name = $_POST['event_name'];
  $st_id = $_POST['st_id'];
  $st_name = $_POST['st_name'];
  $dep_id = $_POST['dep_id'];
  $dep_name = $_POST['dep_name'];

  $insert = "INSERT INTO registration (event_id, event_name, st_id, st_name, dep_id, dep_name)
             VALUES ('$event_id', '$event_name', '$st_id', '$st_name', '$dep_id', '$dep_name')";
  
  if ($conn->query($insert) === TRUE) {
    echo "<script>alert('Successfully Registered for the Event!'); window.location='profile.php';</script>";
  } else {
    echo "<script>alert('Error registering event');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Registration</title>
  <link rel="stylesheet" href="registration.css">
</head>
<body>
  <div class="form-container">
    <h2>Register for Event</h2>
    <form method="POST" action="">
      <input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">
      <input type="hidden" name="st_id" value="<?php echo $student['st_id']; ?>">
      <input type="hidden" name="dep_id" value="<?php echo $student['dep_id']; ?>">

      <label>Event Name</label>
      <input type="text" name="event_name" value="<?php echo $event['name']; ?>" readonly>

      <label>Student Name</label>
      <input type="text" name="st_name" value="<?php echo $student['st_name']; ?>" readonly>

      <label>Department</label>
      <input type="text" name="dep_name" value="<?php echo $student['dep_name']; ?>" readonly>

      <button type="submit" class="register-btn">Confirm Registration</button>
    </form>
  </div>
</body>
</html>
