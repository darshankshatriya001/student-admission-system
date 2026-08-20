<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$host = "sql203.infinityfree.com";
$user = "if0_41190083";
$password = "lKO8CojJBl";
$database = "if0_41190083_college_admission";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
