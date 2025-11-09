<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['username'])) {
  header("Location: reg.html");
  exit;
}

$username = $_SESSION['username'];

// Fetch student details
$studentQuery = "SELECT * FROM student WHERE username='$username'";
$studentResult = $conn->query($studentQuery);
$student = $studentResult->fetch_assoc();

// Fetch registered events for this student
$eventSql = "SELECT event_name, dep_name, event_id FROM registration WHERE st_id = '{$student['st_id']}'";
$eventResult = $conn->query($eventSql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $student['st_name']; ?> | Profile</title>
  <link rel="stylesheet" href="profile.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="profile-container">
    <div class="profile-card">
      <h2>Welcome, <span><?php echo $student['st_name']; ?></span></h2>
      <p><strong>Department:</strong> <?php echo $student['dep_name']; ?></p>

      <div class="event-section">
        <h3>Your Registered Events</h3>
        <div class="event-list">
          <?php if ($eventResult && $eventResult->num_rows > 0): ?>
            <?php while ($event = $eventResult->fetch_assoc()): ?>
              <div class="event-card">
                <h4><?php echo $event['event_name']; ?></h4>
                <p><b>Department:</b> <?php echo $event['dep_name']; ?></p>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p class="no-event">No registered events yet 🌙</p>
          <?php endif; ?>
        </div>
      </div>

      <form action="logout.php" method="POST">
        <button type="submit" class="logout-btn">Logout</button>
      </form>
    </div>

      <!-- 🔍 Search Section -->
  <section class="search-section">
    <h2>Search Events</h2>
    <form id="searchForm">
      <div class="form-group">
        <label for="eventDate">Select Date:</label>
        <input type="date" id="eventDate" name="eventDate">
      </div>

      <div class="form-group">
        <label for="department">Department:</label>
        <!-- Department Dropdown -->
        <select id="department" name="department">
          <option value="">-- Select Department --</option>
          <?php
            $depQuery = "SELECT dep_id, name FROM department";
            $depResult = $conn->query($depQuery);
            if ($depResult->num_rows > 0) {
              while ($row = $depResult->fetch_assoc()) {
                echo '<option value="'.$row['dep_id'].'">'.$row['name'].'</option>';
              }
            }
          ?>
        </select>
      </div>

      <div class="form-group">
        <label for="category">Category:</label>
        <!-- Category Dropdown -->
        <select id="category" name="category">
          <option value="">-- Select Category --</option>
          <?php
            $catQuery = "SELECT cat_id, cat_name FROM category";
            $catResult = $conn->query($catQuery);
            if ($catResult->num_rows > 0) {
              while ($row = $catResult->fetch_assoc()) {
                echo '<option value="'.$row['cat_id'].'">'.$row['cat_name'].'</option>';
              }
            }
          ?>
        </select>
      </div>

      <button type="button" id="searchBtn">Search</button>
    </form>
  </section>

 <!-- Popup for results -->
  <div id="resultPopup" class="popup">
    <div class="popup-box">
      <span id="closePopup">&times;</span>
      <div id="popupContent"></div>
    </div>
  </div>
  </div>

<script src="script.js"></script>
<link rel="stylesheet" href="style.css">
<script src="search.js"></script>

</body>
</html>
