<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$result = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
?>
<html>
 <head><link rel="stylesheet" href="style.css">
<style> body { background: #f56ca7;
background: radial-gradient(circle, rgba(245, 108, 167, 1) 0%, rgba(148, 187, 233, 1) 100%);
            font-family: Arial, sans-serif; }
     
               </style>
</head>
<body>
<!-- NAVBAR -->
<div class="navbar">
    <h1>NISARGA COLLEGE OF MANAGEMENT</h1>
    <div>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Student Login</a>
        <a href="admin_login.php">Admin</a>
    </div>
</div>
<h2>Admin Dashboard</h2>
Welcome, <?php echo $_SESSION['admin_username']; ?>
<br><br>
<a href="logout.php">Logout</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Course</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<a href="update_status.php?id=<?php echo $row['id']; ?>&status=Approved">Approve</a>
|
<a href="update_status.php?id=<?php echo $row['id']; ?>&status=Rejected">Reject</a>
</td>
</tr>
<?php } ?>
</table>
    </body>
</html>