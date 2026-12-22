<!DOCTYPE html>
<html>
<head>
    <title>Password Reset</title>
</head>
<body>

<h2>Password Reset</h2>

Username:
<input type="text" id="username"
       onkeyup="checkUsername()">

<p id="result"></p>

<script>
function checkUsername() {
    var username = document.getElementById("username").value;

    if (username.trim() === "") {
        document.getElementById("result").innerHTML = "";
        return;
    }

    var xhr = new XMLHttpRequest();

    xhr.open("GET", "check_user.php?username=" +
             encodeURIComponent(username), true);

    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById("result")
            .innerHTML = xhr.responseText;
        }
    };

    xhr.send();
}
</script>

</body>
</html>