// Mobile Navbar Toggle

const navbarBurgers = document.querySelectorAll(".navbar-burger");

navbarBurgers.forEach((burger) => {
  burger.addEventListener("click", () => {
    const targetId = burger.dataset.target;
    const targetMenu = document.getElementById(targetId);

    if (!targetMenu) return;

    burger.classList.toggle("is-active");
    targetMenu.classList.toggle("is-active");

    const isExpanded = burger.classList.contains("is-active");

    burger.setAttribute("aria-expanded", isExpanded);
  });
});
// Reveal the About text once, when it enters the viewport.
const aboutContent = document.querySelector(".about-content");

if (aboutContent && "IntersectionObserver" in window) {
  const observer = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;

    aboutContent.classList.replace("is-waiting", "is-visible");
    observer.disconnect();
  });

  aboutContent.classList.add("is-waiting");
  observer.observe(aboutContent);
}

// LIBRARY MAP

const mapElement = document.getElementById("library-map");

if (mapElement) {
  // Create map
  const map = L.map("library-map").setView([37.9838, 23.7275], 13);

  // Add OpenStreetMap tiles
  L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,

    attribution:
      '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
  }).addTo(map);

  // Add library marker
  const libraryMarker = L.marker([37.9838, 23.7275]).addTo(map);

  // Add popup
  libraryMarker.bindPopup(
    "<strong>Δημοτική Βιβλιοθήκη</strong><br>Προσωρινό σημείο δοκιμής",
  );
}
// REGISTRATION FORM VALIDATION

const registerForm = document.getElementById("registerForm");

if (registerForm) {
  // Get form elements
  const usernameInput = document.getElementById("username");
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("password");
  const roleInput = document.getElementById("role");
  const registrationCodeInput = document.getElementById("registration_code");

  const registerMessage = document.getElementById("registerMessage");

  // Handle form submission
  registerForm.addEventListener("submit", (event) => {
    event.preventDefault();

    registerMessage.textContent = "";
    registerMessage.className = "help";

    // Validate username
    const username = usernameInput.value.trim();

    if (username.length < 3 || username.length > 50) {
      showError("Το username πρέπει να έχει 3-50 χαρακτήρες.", usernameInput);

      return;
    }

    // Validate email
    if (!emailInput.checkValidity()) {
      showError("Παρακαλώ εισήγαγε ένα έγκυρο email.", emailInput);

      return;
    }

    // Validate password
    if (passwordInput.value.length < 8) {
      showError(
        "Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.",
        passwordInput,
      );

      return;
    }

    // Validate role
    const validRoles = ["member", "librarian"];

    if (!validRoles.includes(roleInput.value)) {
      showError("Παρακαλώ επίλεξε έναν έγκυρο ρόλο.", roleInput);

      return;
    }

    // Validate registration code presence
    if (registrationCodeInput.value.trim() === "") {
      showError(
        "Ο ειδικός κωδικός εγγραφής είναι υποχρεωτικός.",
        registrationCodeInput,
      );

      return;
    }

    // All browser checks passed
    // All browser checks passed
    registerForm.submit();
  });

  // Display validation errors
  function showError(message, input) {
    registerMessage.textContent = message;

    registerMessage.classList.add("is-danger");

    input.focus();
  }
}
