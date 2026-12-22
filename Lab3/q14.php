<!DOCTYPE html>
<html>
<head>
    <title>Country and City</title>
</head>
<body>

<h2>Select Country and City</h2>

Country:
<select id="country" onchange="loadCity()">
    <option value="">Select Country</option>
    <option value="Nepal">Nepal</option>
    <option value="India">India</option>
    <option value="Australia">Australia</option>
</select>

<br><br>

City:
<select id="city">
    <option>Select City</option>
</select>

<script>
function loadCity() {
    var country = document.getElementById("country").value;
    var xhr = new XMLHttpRequest();

    xhr.open("GET", "get_city.php?country=" +
             encodeURIComponent(country), true);

    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById("city")
            .innerHTML = xhr.responseText;
        }
    };

    xhr.send();
}
</script>

</body>
</html>