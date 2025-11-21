document.addEventListener("DOMContentLoaded", () => {
  const registerForm = document.getElementById("registerForm");
  const errorMessage = document.getElementById("errorMessage");
  const successMessage = document.getElementById("successMessage");

  registerForm?.addEventListener("submit", function(e) {
    // Clear previous messages
    errorMessage.style.display = "none";
    successMessage.style.display = "none";

    let fullname = document.getElementById("registerName").value.trim();
    let email = document.getElementById("registerEmail").value.trim();
    let password = document.getElementById("registerPassword").value.trim();

    if (!fullname || !email || password.length < 6) {
      e.preventDefault();
      errorMessage.textContent = "Please fill in all fields correctly. Password must be at least 6 characters.";
      errorMessage.style.display = "block";
      return false;
    }

    // Optionally add email format validation here
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      e.preventDefault();
      errorMessage.textContent = "Please enter a valid email address.";
      errorMessage.style.display = "block";
      return false;
    }

    // Allow form submission if all validations pass
  });
});
