<?php
$conn = new mysqli("localhost", "root", "", "mssn_system");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>