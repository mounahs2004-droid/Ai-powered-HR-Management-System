<?php
include("database/db.php");

if(isset($_POST['submit']))
{
    $employee_name =
    $_POST['employee_name'];

    $date =
    $_POST['date'];

    $status =
    $_POST['status'];

    mysqli_query(
    $conn,

    "INSERT INTO attendance
    (employee_name,date,status)

    VALUES

    ('$employee_name',
    '$date',
    '$status')"
    );

    echo
    "<script>
    alert('Attendance Marked Successfully');
    window.location='view_attendance.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>
Attendance Management
</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.container{
background:white;
padding:40px;
width:400px;
border-radius:15px;
box-shadow:0 0 15px rgba(0,0,0,0.2);
}

h2{
text-align:center;
color:#2c3e50;
margin-bottom:20px;
}

input,select{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:8px;
}

button{
width:100%;
padding:12px;
background:#2c3e50;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#1a252f;
}

.link{
display:block;
text-align:center;
margin-top:15px;
text-decoration:none;
color:#2c3e50;
font-weight:bold;
}

.back-btn{
display:block;
text-align:center;
background:green;
color:white;
padding:12px;
border-radius:8px;
text-decoration:none;
margin-top:15px;
}

</style>
</head>

<body>

<div class="container">

<h2>
Attendance Management
</h2>

<form method="POST">

<input
type="text"
name="employee_name"
placeholder="Employee Name"
required>

<input
type="date"
name="date"
required>

<select
name="status"
required>

<option value="">
Select Status
</option>

<option value="Present">
Present
</option>

<option value="Absent">
Absent
</option>

<option value="Leave">
Leave
</option>

</select>

<button
type="submit"
name="submit">

Mark Attendance

</button>

</form>

<a href="view_attendance.php"
class="link">

View Attendance

</a>

<a href="dashboard.php"
class="back-btn">

Back to Dashboard

</a>

</div>

</body>
</html>