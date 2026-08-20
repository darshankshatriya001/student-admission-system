<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $username;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "Invalid Password";
        }
    } else {
        echo "Admin Not Found";
    }
}
?>
<html>
 <head><link rel="stylesheet" href="style.css">
<style> body { background: #f56ca7;
background: radial-gradient(circle, rgba(245, 108, 167, 1) 0%, rgba(148, 187, 233, 1) 100%);
            font-family: Arial, sans-serif; }
    input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus {
  border-color: black; /* Changes border color when the field is active/focused */
  outline: none; /* Removes the default blue outline in some browsers */
}

        button,input[type="submit"] {
  background-color: #4CAF50; /* A green background color */
  color: white; /* White text color */
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer; /* Changes the mouse cursor to a pointer when hovering */
  width: 350px;
}

button:hover,
input[type="submit"]:hover {
  background-color: #45a049; /* A darker green on hover */
}

.card {
width: 450px;
height: 550px;
background: #eb428b;
background: linear-gradient(120deg, rgba(49, 66, 139, 0.6) 67%, rgba(103, 145, 235, 0.7) 92%, rgba(148, 187, 233, 0.5) 100%);
border: 1.5px ; /* Solid border */
border-radius: 10px; /* Rounded corners */
box-shadow: 5px 5px 15px rgba(0,0,0,0.4); /* Shadow effect */
margin: 20px;
text-align: center;
line-height: 50px;
font-family: Arial, sans-serif;
color: white;
}
     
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
    <center>
    <div class="card">
<form method="POST">
   <h2>Admin Login</h2>
Username <input type="text" name="username" required><br>
Password <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
        </form></div></center>
    </body>
    </html>
