<?php
$country = $_GET['country'] ?? '';

$cities = [
    "Nepal" => ["Kathmandu", "Pokhara", "Lalitpur"],
    "India" => ["Delhi", "Mumbai", "Kolkata"],
    "Australia" => ["Sydney", "Melbourne", "Perth"]
];

echo "<option>Select City</option>";

if (isset($cities[$country])) {
    foreach ($cities[$country] as $city) {
        echo "<option>$city</option>";
    }
}
?>