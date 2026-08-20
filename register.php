<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO students 
    (full_name, email, phone, gender, course, dob, address, password) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssss", 
        $full_name, $email, $phone, $gender,
        $course, $dob, $address, $password
    );

    if ($stmt->execute()) {
        echo "Registration Successful!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
<html>
    <head>
       
      <style> 
          * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
          input[type="text"],
input[type="email"],
input[type="password"],input[type="date"] {
  width: 300px; /* Makes the input field span the full width of its container */
  padding: 12px 20px; /* Adds space inside the text field */
  margin: 8px 0; /* Adds space outside the text field */
  display: inline-block;
  border: 1px solid #ccc; /* Sets a light gray border */
  border-radius: 3px; /* Adds rounded corners */
  box-sizing: border-box; /* Ensures padding and borders are included in the total width */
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
          /* NAVBAR */
 .navbar {
    background: #0d1b3d;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    
}

.navbar h1 {
    font-size: 18px;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
    font-size: 14px;
    transition: 0.3s;
}

.navbar a:hover {
    color: #ffd700;
}
          body {
              background: #f56ca7;
              background: radial-gradient(circle, rgba(245, 108, 167, 1) 0%, rgba(148, 187, 233, 1) 100%);
              font-family: Arial, sans-serif;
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
        <div> <h2>Student Registration</h2>
<form method="POST">
Name: <input type="text" name="full_name" required> <br><br>
Email: <input type="email" name="email" required> <br><br>
Phone: <input type="text" name="phone" required><br><br>

Gender:
<input type="radio" name="gender" value="Male" required> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other
<br><br>

Course:
<select name="course" required>
<option value="BCA">BCA</option>
<option value="BBA">BBA</option>
<option value="BSc">BSc</option>
</select><br><br>

DOB: <input type="date" name="dob" required>  <br><br>

Address:<br>
<textarea name="address" required></textarea><br><br>

Password: <input type="password" name="password" required><br><br>

<input type="submit" value="Register">
            </form></div>
    </body>
</html>
