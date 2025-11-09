<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
  echo "<script>alert('Access denied! Please login as Admin.'); window.location='index.php';</script>";
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Event | UniEvent</title>
<link rel="stylesheet" href="create-event.css">
</head>
<body>

<section class="register-section">
  <div class="register-container">
    <h2>Add New Event</h2>
    <form method="POST" action="">
      <input type="text" name="name" placeholder="Event Name" required><br>
      <input type="date" name="date" required><br>
      <input type="time" name="time" required><br>
      <input type="text" name="venue" placeholder="Venue" required><br>

      <!-- Department Dropdown -->
      <select name="dep_id" required>
        <option value="">-- Select Department --</option>
        <?php
        $depQuery = "SELECT dep_id, name FROM department";
        $depResult = $conn->query($depQuery);
        while ($row = $depResult->fetch_assoc()) {
          echo '<option value="'.$row['dep_id'].'">'.$row['name'].'</option>';
        }
        ?>
      </select><br>

      <!-- Category Dropdown -->
      <select name="cat_id" required>
        <option value="">-- Select Category --</option>
        <?php
        $catQuery = "SELECT cat_id, cat_name FROM category";
        $catResult = $conn->query($catQuery);
        while ($row = $catResult->fetch_assoc()) {
          echo '<option value="'.$row['cat_id'].'">'.$row['cat_name'].'</option>';
        }
        ?>
      </select><br>

      <button type="submit" name="addEvent" class="btn yes-btn">Add Event</button>
    </form>
  </div>
</section>

<?php
if (isset($_POST['addEvent'])) {
  $name = $_POST['name'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $venue = $_POST['venue'];
  $dep_id = $_POST['dep_id'];
  $cat_id = $_POST['cat_id'];

  $insert = "INSERT INTO events (name, date, time, venue, dep_id, cat_id) 
             VALUES ('$name', '$date', '$time', '$venue', '$dep_id', '$cat_id')";

  if ($conn->query($insert) === TRUE) {
    echo "<script>alert('Event added successfully!'); window.location='index.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
</body>
</html>
