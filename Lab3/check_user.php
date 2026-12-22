<?php
$conn = new mysqli("localhost", "root", "", "lab3_db");

if ($conn->connect_error) {
    die("Connection failed");
}

$username = $_GET['username'] ?? '';

$stmt = $conn->prepare(
    "SELECT id FROM users WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "<span style='color:green'>
    Username available</span>";
} else {
    echo "<span style='color:red'>
    Username not found</span>";
}

$stmt->close();
$conn->close();
?>