<?php
session_start();
include 'db_connect.php';

// Check if admin logged in
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

// Handle delete event
if (isset($_GET['delete'])) {
  $deleteId = $_GET['delete'];
  $conn->query("DELETE FROM events WHERE event_id = '$deleteId'");
  echo "<script>alert('Event deleted successfully!'); window.location='admin_dashboard.php';</script>";
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateEvent'])) {
  $id = $_POST['event_id'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $venue = $_POST['venue'];
  $dep_id = $_POST['dep_id'];

  $update = "UPDATE events SET date='$date', time='$time', venue='$venue', dep_id='$dep_id' WHERE event_id='$id'";
  $conn->query($update);
  echo "<script>alert('Event updated successfully!'); window.location='admin_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | UniEvent</title>
  <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>

<div class="dashboard-container">
  <header>
    <h1>Admin Dashboard</h1>
    <a href="event.php" class="logout-btn">Logout</a>
  </header>

  <div class="admin-actions">
    <button onclick="window.location.href='add_department.php'">➕ Add Department</button>
    <button onclick="window.location.href='add_event.php'">🗓️ Add Event</button>
  </div>

  <!-- Event List -->
  <section class="event-list">
    <h2>All Events</h2>

    <table class="styled-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Event Name</th>
          <th>Date</th>
          <th>Time</th>
          <th>Venue</th>
          <th>Department</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $query = "SELECT e.*, d.name AS department FROM events e 
                  JOIN department d ON e.dep_id = d.dep_id ORDER BY e.event_id DESC";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "
              <tr>
                <td>{$row['event_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['date']}</td>
                <td>{$row['time']}</td>
                <td>{$row['venue']}</td>
                <td>{$row['department']}</td>
                <td>
                  <button class='edit-btn' onclick='openEditForm(" . json_encode($row) . ")'>Edit</button>
                  <a href='admin_dashboard.php?delete={$row['event_id']}' class='delete-btn' onclick='return confirm(\"Delete this event?\")'>Delete</a>
                </td>
              </tr>
            ";
          }
        } else {
          echo "<tr><td colspan='7'>No events found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </section>

  <!-- Department List -->
  <section class="dept-list">
    <h2>All Departments</h2>

    <table class="styled-table">
      <thead>
        <tr>
          <th>Department ID</th>
          <th>Department Name</th>
          <th>Number of Students</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $deptQuery = "SELECT * FROM department ORDER BY dep_id ASC";
        $deptResult = $conn->query($deptQuery);

        if ($deptResult->num_rows > 0) {
          while ($dep = $deptResult->fetch_assoc()) {
            echo "
              <tr>
                <td>{$dep['dep_id']}</td>
                <td>{$dep['name']}</td>
                <td>{$dep['num_students']}</td>
              </tr>
            ";
          }
        } else {
          echo "<tr><td colspan='3'>No departments found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </section>
</div>

<!-- Edit Event Popup -->
<div id="editPopup" class="popup">
  <div class="popup-content">
    <h3>Edit Event</h3>
    <form method="POST" action="">
      <input type="hidden" name="event_id" id="edit_event_id">
      <label>Date:</label>
      <input type="date" name="date" id="edit_date" required>

      <label>Time:</label>
      <input type="time" name="time" id="edit_time" required>

      <label>Venue:</label>
      <input type="text" name="venue" id="edit_venue" required>

      <label>Department:</label>
      <select name="dep_id" id="edit_dep_id">
        <?php
        $depRes = $conn->query("SELECT * FROM department");
        while ($dep = $depRes->fetch_assoc()) {
          echo "<option value='{$dep['dep_id']}'>{$dep['name']}</option>";
        }
        ?>
      </select>

      <button type="submit" name="updateEvent" class="save-btn">Save Changes</button>
      <button type="button" class="close-btn" onclick="closeEditForm()">Cancel</button>
    </form>
  </div>
</div>

<script>
function openEditForm(event) {
  document.getElementById('edit_event_id').value = event.event_id;
  document.getElementById('edit_date').value = event.date;
  document.getElementById('edit_time').value = event.time;
  document.getElementById('edit_venue').value = event.venue;
  document.getElementById('edit_dep_id').value = event.dep_id;
  document.getElementById('editPopup').style.display = 'flex';
}

function closeEditForm() {
  document.getElementById('editPopup').style.display = 'none';
}
</script>

</body>
</html>
