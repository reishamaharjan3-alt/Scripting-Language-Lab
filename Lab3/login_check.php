<?php
$userid = $_POST['userid'] ?? '';
$password = $_POST['password'] ?? '';

if ($userid === "admin" && $password === "1234") {
    echo "success";
} else {
    echo "failed";
}
?>