function loginAdmin() {
  const username = document.getElementById("username").value;
  const password = document.getElementById("password").value;
  const error = document.getElementById("error-message");

  if (username === "admin" && password === "admin") {
    localStorage.setItem("isAdminLoggedIn", "true");
    window.location.href = "Dashboard.html";
    return false;
  } else {
    error.textContent = "Username atau password salah!";
    return false;
  }
}
