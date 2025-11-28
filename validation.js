function validateForm() {
    var form = document.forms["regForm"];
    var name = form["userName"].value;
    var password = form["userPass"].value;
    var email = form["userEmail"].value;
    var phone = form["userPhone"].value;

    // 1. Name validation [cite: 52]
    // Name should contain alphabets and length should not be less than 6 characters.
    if (name.length < 6 || !/^[a-zA-Z\s]+$/.test(name)) {
        alert("Name must contain only alphabets and be at least 6 characters long.");
        return false;
    }

    // 2. Password validation [cite: 53]
    // Password should not be less than 6 characters length.
    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    // 3. E-mail id validation [cite: 54]
    // Must follow the standard pattern (name@domain.com)
    var emailPattern = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address (name@domain.com).");
        return false;
    }

    // 4. Phone number validation [cite: 55]
    // Phone number should contain 10 digits only.
    if (!/^\d{10}$/.test(phone)) {
        alert("Phone number must contain exactly 10 digits.");
        return false;
    }

    // If all validations pass
    return true; 
}