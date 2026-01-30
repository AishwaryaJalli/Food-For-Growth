function validateLogin() {
    let email = document.getElementById("email").value;
    if (!email.includes("@")) {
        alert("Enter a valid email!");
        return false;
    }
}
