function validateForm() {
    var name = document.getElementById("name").value;
    var email = document.getElementById("email").value;
    var feedback = document.getElementById("feedback").value;

    if (name === "" || email === "" || feedback === "") {
        alert("Please fill out all fields.");
        return false;
    }
    return true;
}

