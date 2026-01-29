function validasi() {
  let user = document.getElementById("username").value;
  let password = document.getElementById("password").value;
  let error = document.getElementById("errorMsg");
  if (user === "" || password === "") {
    error.style.display = "block";
    error.style.color = "red";
    error.innerText = "Username dan password wajib diisi!";
    return false;
  }
  if (password.length < 5) {
    error.style.display = "block";
    error.style.color = "red";
    error.innerText = "Password minimal 5 karakter!";
    return false;
  }
  return true;
}
