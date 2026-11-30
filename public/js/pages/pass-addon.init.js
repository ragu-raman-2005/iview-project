document.getElementById("password-addon").addEventListener("click", function () {
    var input = document.getElementById("password");
    if (input.type === "password") {
        input.type = "text";
        this.querySelector("i").classList.replace("fa-eye", "fa-eye-slash");
    } else {
        input.type = "password";
        this.querySelector("i").classList.replace("fa-eye-slash", "fa-eye");
    }
});
