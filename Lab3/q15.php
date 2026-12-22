<!DOCTYPE html>
<html>
<head>
    <title>BCA Information</title>
</head>
<body>

<h2>About BCA</h2>

<button onclick="loadContent()">Show Information</button>

<p id="result"></p>

<script>
function loadContent() {
    var xhr = new XMLHttpRequest();

    xhr.open("GET", "bca.txt", true);

    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById("result")
            .textContent = xhr.responseText;
        }
    };

    xhr.send();
}
</script>

</body>
</html>