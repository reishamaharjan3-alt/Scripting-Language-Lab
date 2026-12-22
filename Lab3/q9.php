<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<h2>Registration Form</h2>

<form id="register">
    Name:
    <input type="text" id="name"><br><br>

    Address:
    <input type="text" id="address"><br><br>

    Username:
    <input type="text" id="username"><br><br>

    Email:
    <input type="text" id="email"><br><br>

    Password:
    <input type="password" id="password"><br><br>

    Website:
    <input type="text" id="website"><br><br>

    Phone:
    <input type="text" id="phone"><br><br>

    Gender:
    <input type="radio" name="gender" value="Male">Male
    <input type="radio" name="gender" value="Female">Female
    <br><br>

    Course:
    <select id="course">
        <option value="">Select Course</option>
        <option>BCA</option>
        <option>BBA</option>
        <option>BIT</option>
        <option>BSCSIT</option>
    </select><br><br>

    <button type="submit">Register</button>
</form>

<p id="message"></p>

<script>
$(document).ready(function(){
    $("#register").submit(function(e){
        e.preventDefault();

        let name = $("#name").val().trim();
        let address = $("#address").val().trim();
        let username = $("#username").val();
        let email = $("#email").val().trim();
        let password = $("#password").val();
        let phone = $("#phone").val();
        let gender = $("input[name='gender']:checked").val();
        let course = $("#course").val();
        let error = "";

        if(name === "" || /[0-9]/.test(name))
            error = "Invalid name";

        else if(!/^[a-zA-Z0-9_]+$/.test(username))
            error = "Invalid username";

        else if(!/^(98|97|96)[0-9]{8}$/.test(phone))
            error = "Invalid phone number";

        else if(!gender)
            error = "Select gender";

        else if(address === "")
            error = "Enter address";

        else if(!email.includes("@"))
            error = "Invalid email";

        else if(!/^(?=.*[0-9])(?=.*[A-Z])(?=.*[a-z])(?=.*[^a-zA-Z0-9\s]).{8,}$/.test(password))
            error = "Invalid password";

        else if(course === "")
            error = "Select course";

        if(error !== ""){
            $("#message").css("color","red").text(error);
        } else {
            $("#message").css("color","green")
            .text("Registration Successful!");
        }
    });
});
</script>

</body>
</html>