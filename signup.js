
function validation() {
    const Username = document.getElementById('user').value.trim();
    const Email = document.getElementById('email').value.trim();
    const Password = document.getElementById('password').value.trim();

    // USERNAME
    if (Username === "") {
        document.getElementById('comment1').innerHTML = "Please enter a username in this field";
        return false;
    }
    if (Username.length <= 2) {
        document.getElementById('comment1').innerHTML = "Please enter a valid username";
        return false;
    }
    document.getElementById('comment1').innerHTML = "";

    // EMAIL
    if (Email === "") {
        document.getElementById('comment2').innerHTML = "Please enter an email";
        return false;
    }
    if (Email.indexOf("@") < 0) {
        document.getElementById('comment2').innerHTML = "Email must contain '@'";
        return false;
    }
    if (Email.charAt(Email.length - 4) !== '.') {
        document.getElementById('comment2').innerHTML = "Invalid email format";
        return false;
    }
    document.getElementById('comment2').innerHTML = "";

    // PASSWORD
    if (Password === "") {
        document.getElementById('comment3').innerHTML = "Please enter a password";
        return false;
    }
    if (Password.length < 8) {
        document.getElementById('comment3').innerHTML = "Password must be at least 8 characters";
        return false;
    }
    if (Password.search(/[!@#$%^&*()|;:<>/?]/) === -1) {
        document.getElementById('comment3').innerHTML = "Password must contain a special character";
        return false;
    }
    document.getElementById('comment3').innerHTML = "";

    return true;
}

