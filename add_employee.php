<?php
include("database/db.php");

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];

    $query = "INSERT INTO employees 
    (name, email, phone, department, salary)
    VALUES 
    ('$name', '$email', '$phone', '$department', '$salary')";

    mysqli_query($conn, $query);

    echo "<script>
    alert('Employee Added Successfully');
    window.location='view_employee.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Employee | HR System</title>

<style>

/* PAGE BACKGROUND */
body{
margin:0;
font-family: 'Segoe UI', Arial;
background: linear-gradient(135deg, #1e3c72, #2a5298);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* FORM CARD */
.container{
width:420px;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
animation: fadeIn 0.5s ease-in-out;
}

/* TITLE */
h2{
text-align:center;
margin-bottom:25px;
color:#2c3e50;
}

/* INPUT STYLE */
input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ddd;
border-radius:8px;
font-size:14px;
outline:none;
transition:0.3s;
}

/* INPUT FOCUS */
input:focus{
border-color:#2a5298;
box-shadow:0 0 5px rgba(42,82,152,0.5);
}

/* BUTTON */
button{
width:100%;
padding:12px;
background:#2a5298;
color:white;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;
transition:0.3s;
margin-top:10px;
}

button:hover{
background:#1e3c72;
}

/* BACK LINK */
.back{
display:block;
text-align:center;
margin-top:15px;
color:#2a5298;
text-decoration:none;
font-weight:bold;
}

.back:hover{
text-decoration:underline;
}

/* ANIMATION */
@keyframes fadeIn{
from{opacity:0; transform:translateY(-20px);}
to{opacity:1; transform:translateY(0);}
}

</style>

</head>

<body>

<div class="container">

<h2>👨‍💼 Add Employee</h2>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<input type="text" name="department" placeholder="Department (e.g. IT, HR)" required>

<input type="number" name="salary" placeholder="Salary (₹)" required>

<button type="submit" name="submit">
➕ Add Employee
</button>

</form>

<a href="dashboard.php" class="back">⬅ Back to Dashboard</a>

</div>

</body>
</html>