// Login page JavaScript
function togglePassword() {
  const passwordInput = document.getElementById("password")
  const passwordIcon = document.getElementById("passwordIcon")

  if (passwordInput.type === "password") {
    passwordInput.type = "text"
    passwordIcon.className = "fas fa-eye-slash"
  } else {
    passwordInput.type = "password"
    passwordIcon.className = "fas fa-eye"
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const loginForm = document.getElementById("loginForm")
  const loginBtn = document.getElementById("loginBtn")

  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      // Show loading state
      loginBtn.classList.add("loading")
      loginBtn.disabled = true

      // Form will submit normally to PHP
    })
  }

  // Check for error parameters in URL
  const urlParams = new URLSearchParams(window.location.search)
  const error = urlParams.get("error")

  if (error) {
    let errorMessage = ""
    switch (error) {
      case "missing_fields":
        errorMessage = "Please fill in all required fields."
        break
      case "invalid_role":
        errorMessage = "Please select a valid role."
        break
      case "invalid_credentials":
        errorMessage = "Invalid username or password."
        break
      default:
        errorMessage = "An error occurred. Please try again."
    }

    // Show error message
    const errorDiv = document.createElement("div")
    errorDiv.className = "alert alert-error"
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${errorMessage}`

    const cardContent = document.querySelector(".card-content")
    cardContent.insertBefore(errorDiv, cardContent.firstChild)
  }
})
