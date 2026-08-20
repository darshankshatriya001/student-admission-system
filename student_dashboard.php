<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$id = $_SESSION['student_id'];

$stmt = $conn->prepare("SELECT full_name, course, status FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>

<h2>Application Status</h2>

Name: <?php echo $student['full_name']; ?><br><br>
Course: <?php echo $student['course']; ?><br><br>
Status: <strong><?php echo $student['status']; ?></strong><br><br>

<a href="logout.php">Logout</a>
