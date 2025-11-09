<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event</title>
    <link rel="stylesheet" href="style.css">
    <!-- Google Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
  <!-- Navigation Bar -->
  <nav class="navbar">
    <div class="logo">UniEvent</div>
    <ul class="nav-links">
      <li><a href="./index.php">Home</a></li>
      <li><a href="./event.php">Events</a></li>
      <li><a href="./reg.html">Registration</a></li>
      <li><a href="#"><span class="material-icons">login</span></a></li>
    </ul>
  </nav>
<!-- Recent Events Section -->
  <section class="recent-events">
    <h2>Recent Events</h2>
    <div class="event-container">
      <div class="event-card">
        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=900&q=60" alt="Event 1">
        <div class="event-info">
          <h3>AI & Robotics Workshop</h3>
          <p><strong>Department:</strong> Computer Science</p>
          <p><strong>Date:</strong> 10 Nov 2025 | <strong>Time:</strong> 10:00 AM</p>
          <a href="event.html?id=1" class="more-link">More...</a>
        </div>
      </div>

      <div class="event-card">
        <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=900&q=60" alt="Event 2">
        <div class="event-info">
          <h3>Tech Hackathon 2025</h3>
          <p><strong>Department:</strong> Information Technology</p>
          <p><strong>Date:</strong> 15 Nov 2025 | <strong>Time:</strong> 9:00 AM</p>
          <a href="event.html?id=2" class="more-link">More...</a>
        </div>
      </div>

      <div class="event-card">
        <img src="https://images.unsplash.com/photo-1485217988980-11786ced9454?auto=format&fit=crop&w=900&q=60" alt="Event 3">
        <div class="event-info">
          <h3>Smart Cities Seminar</h3>
          <p><strong>Department:</strong> Civil</p>
          <p><strong>Date:</strong> 20 Nov 2025 | <strong>Time:</strong> 11:00 AM</p>
          <a href="event.html?id=3" class="more-link">More...</a>
        </div>
      </div>
    </div>
  </section>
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

  <!-- Create Event Section -->
<section class="create-event">
  <img src="https://cdn-icons-png.flaticon.com/512/2921/2921222.png" alt="Create Event" class="event-icon">
  <button class="create-btn" onclick="showAdminPrompt()">Create Event</button>
</section>

<!-- Admin Confirmation Popup -->
<div id="adminPrompt" class="popup">
  <div class="popup-content">
    <h3>Are you an Admin?</h3>
    <div class="popup-buttons">
      <button class="btn yes-btn" onclick="showLoginForm()">Yes</button>
      <button class="btn no-btn" onclick="showApology()">No</button>
    </div>
  </div>
</div>

<!-- Apology Popup -->
<div id="apologyPopup" class="popup">
  <div class="popup-content">
    <h3>You are not allowed to create an event.</h3>
    <p>Please contact the responsible parties.</p>
    <button class="btn close-btn" onclick="closePopup('apologyPopup')">Close</button>
  </div>
</div>

<!-- Admin Login Popup -->
<div id="loginPopup" class="popup">
  <div class="popup-content">
    <h3>Admin Login</h3>
    <form id="adminLoginForm" method="POST" action="admin_login.php">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit" class="btn login-btn">Login</button>
    </form>
  </div>
</div>

<script src="script.js"></script>
<link rel="stylesheet" href="style.css">
<script src="search.js"></script>

    
</body>
</html>