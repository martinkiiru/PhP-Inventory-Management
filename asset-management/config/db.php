<?php
$conn = mysqli_connect("localhost", "root", "", "asserts-management");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>