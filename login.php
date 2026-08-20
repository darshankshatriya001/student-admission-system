<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) 
    {
        $student = $result->fetch_assoc();

        if (password_verify($password, $student['password'])) 
        {
            $_SESSION['student_id'] = $student['id'];
            header("Location: student_dashboard.php");
            exit();
        }
        else 
        {
            echo "Invalid Password";
          
        }
    }
    else
    {
        echo "Email Not Found";
    }
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Login Page</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .box{
           width: 200px;       /* Content width */
            padding: 20px;      /* Space inside the box */
            border: 5px solid #333; /* Border thickness */
            margin: 15px;       /* Space outside the box */
            background-color: lightblue;
        }
input[type="text"],
input[type="email"],
input[type="password"] {
  width: 300px; /* Makes the input field span the full width of its container */
  padding: 12px 20px; /* Adds space inside the text field */
  margin: 8px 0; /* Adds space outside the text field */
  display: inline-block;
  border: 1px solid #ccc; /* Sets a light gray border */
  border-radius: 4px; /* Adds rounded corners */
  box-sizing: border-box; /* Ensures padding and borders are included in the total width */
}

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
        body { background: #f56ca7;
background: radial-gradient(circle, rgba(245, 108, 167, 1) 0%, rgba(148, 187, 233, 1) 100%);
            font-family: Arial, sans-serif; }
        h2 { color: blue; }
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
<h2>Student Login</h2><br>
<form method="POST">
Email :     <input type="email" name="email" required><br><br>
Password: <input type="password" name="password" required><br><br><br><br><br>
    <input type="submit" value="Login">
    </form></center></div>
    </body>
</html>
