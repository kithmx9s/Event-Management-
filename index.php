<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>University Event Management System</title>
  <link rel="stylesheet" href="style.css" />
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

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to the University Event Management System</h1>
    <p>Discover, register, and participate in exciting campus events with ease!</p>
  </section>

  <!-- Image Slideshow -->
  <section class="slideshow-container">
    <div class="slides fade">
      <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=60" alt="Event 1">
    </div>

    <div class="slides fade">
      <img src="https://images.unsplash.com/photo-1503428593586-e225b39bddfe?auto=format&fit=crop&w=1200&q=60" alt="Event 2">
    </div>

    <div class="slides fade">
      <img src="https://images.unsplash.com/photo-1485217988980-11786ced9454?auto=format&fit=crop&w=1200&q=60" alt="Event 3">
    </div>

    <!-- Next and previous buttons -->
    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>

    <!-- Gallery Button -->
    <div class="gallery-btn">
      <a href="gallery.html">View Gallery</a>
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

  <!-- Popup Results -->
  <div id="popup" class="popup">
    <div class="popup-content">
      <span id="closePopup" class="close">&times;</span>
      <h3>Search Results</h3>
      <ul id="resultsList"></ul>
    </div>
  </div>


  <!-- Footer -->
  <footer>
    <p>&copy; 2025 University Event Management System | All Rights Reserved</p>
  </footer>

  <!-- JS for Slideshow -->
  <script>
    let slideIndex = 0;
    showSlides();

    function plusSlides(n) {
      slideIndex += n - 1;
      showSlides();
    }

    function showSlides() {
      let slides = document.getElementsByClassName("slides");
      for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
      }
      slideIndex++;
      if (slideIndex > slides.length) { slideIndex = 1 }
      slides[slideIndex - 1].style.display = "block";
      setTimeout(showSlides, 4000); // Change image every 4 seconds
    }
  </script>
</body>
</html>
