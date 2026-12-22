<!DOCTYPE html>
<html>
<head>
    <title>AJAX Login Form</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<h2>Login Form</h2>

<form id="loginForm">
    User ID:
    <input type="text" name="userid" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>
</form>

<h3 id="message"></h3>

<script>
$(document).ready(function(){
    $("#loginForm").submit(function(e){
        e.preventDefault();

        $.ajax({
            url: "login_check.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                if(response.trim() === "success"){
                    $("#loginForm").hide();
                    $("#message").css("color","green")
                    .text("Welcome Admin!");
                } else {
                    $("#message").css("color","red")
                    .text("Invalid login. Please try again.");
                }
            }
        });
    });
});
</script>

</body>
</html>