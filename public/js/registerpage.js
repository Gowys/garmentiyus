function togglePasswordVisibility() {
    var passwordField = document.getElementById("password");
    var icon = document.querySelector('.show-password ion-icon');
    if (passwordField.type === "password") {
        passwordField.type = "text";
        icon.setAttribute('name', 'eye-outline');
    } else {
        passwordField.type = "password";
        icon.setAttribute('name', 'eye-off-outline');
    }
}
