// Run scripts after the HTML document is fully loaded
document.addEventListener("DOMContentLoaded", function () {

  // =========================================================
  // 1. MOBILE MENU TOGGLE
  // Shows a Menu button on screens 768px or smaller
  // =========================================================
  const headerContainer = document.querySelector(".header-container");
  const navList = document.querySelector(".nav-list");

  if (headerContainer && navList) {
    const menuBtn = document.createElement("button");
    menuBtn.type = "button";
    menuBtn.className = "btn btn-outline mobile-menu-btn";
    menuBtn.textContent = "Menu";

    const mainNav = document.querySelector(".main-nav");
    headerContainer.insertBefore(menuBtn, mainNav);

    function checkScreenSize() {
      if (window.innerWidth <= 768) {
        menuBtn.style.display = "inline-block";
        navList.style.display = "none";
        navList.style.flexDirection = "column";
        navList.style.width = "100%";
      } else {
        menuBtn.style.display = "none";
        navList.style.display = "flex";
        navList.style.flexDirection = "row";
        navList.style.width = "auto";
      }
    }

    checkScreenSize();
    window.addEventListener("resize", checkScreenSize);

    menuBtn.addEventListener("click", function () {
      if (navList.style.display === "none") {
        navList.style.display = "flex";
        menuBtn.textContent = "Close Menu";
      } else {
        navList.style.display = "none";
        menuBtn.textContent = "Menu";
      }
    });
  }

  // =========================================================
  // 2. CONFIRM BEFORE CANCEL / DELETE / BLOCK / INACTIVATE
  // =========================================================
  const dangerButtons = document.querySelectorAll(".btn-danger");

  dangerButtons.forEach(function (button) {
    button.addEventListener("click", function (event) {
      const actionLabel = button.textContent.trim().toLowerCase();
      const confirmed = confirm("Are you sure you want to " + actionLabel + " this record?");
      if (!confirmed) {
        event.preventDefault();
      }
    });
  });

  // =========================================================
  // 3. PRINT TOKEN SLIP & PRESCRIPTION BUTTONS
  // =========================================================
  const printButtons = document.querySelectorAll(".btn-print, .btn-print-prescription");

  printButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      window.print();
    });
  });

  // =========================================================
  // 4. LIVE QUEUE AUTO-REFRESH (EVERY 30 SECONDS)
  // Refreshes the "Now Serving" token number on Patient Dashboard
  // =========================================================
  const liveQueueBox = document.getElementById("live-queue-container");

  if (liveQueueBox) {
    const liveUrl = liveQueueBox.getAttribute("data-live-url");

    setInterval(function () {
      if (!liveUrl) return;

      fetch(liveUrl, { headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then(function (response) {
          return response.json();
        })
        .then(function (data) {
          const servingEl = document.getElementById("now-serving-display");
          if (servingEl && data.now_serving) {
            servingEl.textContent = data.now_serving;
          }
        })
        .catch(function (error) {
          console.error("Live queue refresh error:", error);
        });
    }, 30000); // 30,000 ms = 30 seconds
  }

}); 