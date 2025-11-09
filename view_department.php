<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

$sql = "SELECT * FROM department";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Departments | Admin</title>
<link rel="stylesheet" href="view_dep.css">
</head>
<body>

<div class="container">
  <h2>All University Departments</h2>

  <?php if ($result->num_rows > 0): ?>
    <table class="dept-table">
      <thead>
        <tr>
          <th>Department ID</th>
          <th>Department Name</th>
          <th>Number of Students</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['dep_id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['num_students']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="no-data">No departments found.</p>
  <?php endif; ?>

  <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>
