// search.js

document.addEventListener('DOMContentLoaded', function() {
  const searchBtn = document.getElementById('searchBtn');
  const resultPopup = document.getElementById('resultPopup');
  const popupContent = document.getElementById('popupContent');
  const closePopup = document.getElementById('closePopup');

  // ===== Handle Search =====
  searchBtn.addEventListener('click', function() {
    const formData = new FormData(document.getElementById('searchForm'));

    fetch('search_events.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      popupContent.innerHTML = data;
      resultPopup.style.display = 'flex';
    })
    .catch(error => {
      console.error('Error:', error);
      popupContent.innerHTML = '<p>Error fetching events.</p>';
      resultPopup.style.display = 'flex';
    });
  });

  // ===== Close popup =====
  closePopup.addEventListener('click', () => {
    resultPopup.style.display = 'none';
  });

  // ===== Handle register button click =====
  document.body.addEventListener('click', async function (e) {
    if (e.target && e.target.classList.contains('register-btn')) {
      e.preventDefault();
      const eventId = e.target.getAttribute('data-id') || '';

      try {
        // Step 1: Check session
        const response = await fetch('session_check.php');
        const status = await response.text();

        if (status.trim() === 'logged_in') {
          // Step 2: Redirect to registration form
          window.location.href = `registration.php${eventId ? '?event_id=' + eventId : ''}`;
        } else {
          // Step 3: Redirect to login page
          alert('Please login first to register for events.');
          window.location.href = 'login.php';
        }
      } catch (error) {
        console.error('Error checking session:', error);
        alert('Something went wrong. Please try again.');
      }
    }
  });
});
