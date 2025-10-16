function validateForm() {
  const username = document.forms[0]["username"].value;
  const password = document.forms[0]["password"].value;
  if (username.length < 3 || password.length < 5) {
    alert("Username must be at least 3 characters and password 5 characters.");
    return false;
  }
  return true;
}