// Client-side required-field validation for the employee login form.
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("loginForm");
    const username = document.getElementById("username");
    const password = document.getElementById("password");
    const usernameError = document.getElementById("usernameError");
    const passwordError = document.getElementById("passwordError");

    form.addEventListener("submit", function (event) {
        let valid = true;
        usernameError.textContent = "";
        passwordError.textContent = "";
        username.classList.remove("invalid");
        password.classList.remove("invalid");

        if (username.value.trim() === "") {
            usernameError.textContent = "Please enter your User ID.";
            username.classList.add("invalid");
            valid = false;
        }
        if (password.value.trim() === "") {
            passwordError.textContent = "Please enter your password.";
            password.classList.add("invalid");
            valid = false;
        }
        // Prevent submission only when required fields are missing.
        if (!valid) event.preventDefault();
    });
});