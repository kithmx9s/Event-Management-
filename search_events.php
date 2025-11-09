<?php
include 'db_connect.php'; // Database connection

$date = $_POST['eventDate'] ?? '';
$department = $_POST['department'] ?? '';
$category = $_POST['category'] ?? '';

$query = "SELECT e.event_id, e.name, e.date, e.time, e.venue 
          FROM events e WHERE 1=1";

if (!empty($date)) {
  $query .= " AND e.date = '" . $conn->real_escape_string($date) . "'";
}

if (!empty($department)) {
  $query .= " AND e.dep_id = '" . $conn->real_escape_string($department) . "'";
}

if (!empty($category)) {
  $query .= " AND e.cat_id = '" . $conn->real_escape_string($category) . "'";
}

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
  echo '<h2>Search Results</h2>';
  echo '<table>';
  echo '<tr><th>Name</th><th>Date & Time</th><th>Venue</th><th>Action</th></tr>';
  while ($row = $result->fetch_assoc()) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
    echo '<td>' . htmlspecialchars($row['date']) . ' | ' . htmlspecialchars($row['time']) . '</td>';
    echo '<td>' . htmlspecialchars($row['venue']) . '</td>';
    echo '<td><button class="register-btn" data-id="' . $row['event_id'] . '">Register</button></td>';
    echo '</tr>';
  }
  echo '</table>';
} else {
  echo '<p>No events found for your search.</p>';
}

$conn->close();
?>
