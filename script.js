// --------------------------
// Mock Event Data (for now)
// --------------------------
const events = [
  { name: "AI Workshop", date: "2025-11-10", department: "Computer Science", category: "Workshop", link: "event.html?id=1" },
  { name: "Tech Hackathon", date: "2025-11-15", department: "Information Technology", category: "Hackathon", link: "event.html?id=2" },
  { name: "Civil Engineering Seminar", date: "2025-11-20", department: "Civil", category: "Seminar", link: "event.html?id=3" },
  { name: "Green Energy Webinar", date: "2025-11-22", department: "Electrical", category: "Webinar", link: "event.html?id=4" },
  { name: "Startup Pitch Fest", date: "2025-11-25", department: "Management", category: "Cultural", link: "event.html?id=5" },
];

// --------------------------
// Event Search Section
// --------------------------
const searchBtn = document.getElementById("searchBtn");
const popup = document.getElementById("popup");
const closePopup = document.getElementById("closePopup");
const resultsList = document.getElementById("resultsList");

if (searchBtn) {
  searchBtn.addEventListener("click", () => {
    const date = document.getElementById("eventDate").value;
    const department = document.getElementById("department").value;
    const category = document.getElementById("category").value;

    // Filter events
    const filtered = events.filter(event =>
      (!date || event.date === date) &&
      (!department || event.department === department) &&
      (!category || event.category === category)
    );

    // Show results in popup
    resultsList.innerHTML = "";
    if (filtered.length === 0) {
      resultsList.innerHTML = "<li>No events found for the selected criteria.</li>";
    } else {
      filtered.forEach(event => {
        const li = document.createElement("li");
        li.textContent = `${event.name} - ${event.department} (${event.category})`;
        li.classList.add("result-item");
        li.addEventListener("click", () => {
          window.location.href = event.link;
        });
        resultsList.appendChild(li);
      });
    }

    popup.style.display = "block";
  });
}

if (closePopup) {
  closePopup.addEventListener("click", () => {
    popup.style.display = "none";
  });
}

window.onclick = function (event) {
  if (event.target === popup) {
    popup.style.display = "none";
  }
};

// --------------------------
// Create Event Section
// --------------------------
const adminPrompt = document.getElementById("adminPrompt");
const apologyPopup = document.getElementById("apologyPopup");
const loginPopup = document.getElementById("loginPopup");

function showAdminPrompt() {
  adminPrompt.style.display = "flex";
}

function showApology() {
  adminPrompt.style.display = "none";
  apologyPopup.style.display = "flex";
}

function showLoginForm() {
  adminPrompt.style.display = "none";
  loginPopup.style.display = "flex";
}

function closePopupById(id) {
  document.getElementById(id).style.display = "none";
}

// Close any popup by clicking outside
window.addEventListener("click", (e) => {
  [adminPrompt, apologyPopup, loginPopup].forEach(popup => {
    if (e.target === popup) popup.style.display = "none";
  });
});

// --------------------------
// Smooth Entry Animations
// --------------------------
document.addEventListener("DOMContentLoaded", () => {
  const elements = document.querySelectorAll(".fade-in");
  elements.forEach((el, i) => {
    setTimeout(() => {
      el.classList.add("visible");
    }, i * 200);
  });
});
