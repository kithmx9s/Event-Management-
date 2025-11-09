<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

$message = "";

// Fetch departments and categories for dropdowns
$departments = $conn->query("SELECT dep_id, name FROM department");
$categories = $conn->query("SELECT cat_id, cat_name FROM category");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $event_name = $_POST['event_name'];
  $event_date = $_POST['event_date'];
  $event_time = $_POST['event_time'];
  $venue = $_POST['venue'];
  $dep_id = $_POST['dep_id'];
  $cat_id = $_POST['cat_id'];

  $sql = "INSERT INTO events (name, date, time, venue, dep_id, cat_id)
          VALUES ('$event_name', '$event_date', '$event_time', '$venue', '$dep_id', '$cat_id')";
  if ($conn->query($sql) === TRUE) {
    $message = "✅ Event added successfully!";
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
<title>Add Event | Admin</title>
<link rel="stylesheet" href="admin_form.css">
</head>
<body>
<div class="container">
  <h2>Add New Event</h2>
  <form method="POST" class="form-box">
    <label>Event Name:</label>
    <input type="text" name="event_name" required>

    <label>Date:</label>
    <input type="date" name="event_date" required>

    <label>Time:</label>
    <input type="time" name="event_time" required>

    <label>Venue:</label>
    <input type="text" name="venue" required>

    <label>Department:</label>
    <select name="dep_id" required>
      <option value="">-- Select Department --</option>
      <?php while ($dep = $departments->fetch_assoc()): ?>
        <option value="<?php echo $dep['dep_id']; ?>"><?php echo $dep['name']; ?></option>
      <?php endwhile; ?>
    </select>

    <label>Category:</label>
    <select name="cat_id" required>
      <option value="">-- Select Category --</option>
      <?php while ($cat = $categories->fetch_assoc()): ?>
        <option value="<?php echo $cat['cat_id']; ?>"><?php echo $cat['cat_name']; ?></option>
      <?php endwhile; ?>
    </select>

    <button type="submit" class="btn">Add Event</button>
  </form>

  <p class="message"><?php echo $message; ?></p>

  <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>
</body>
</html>
