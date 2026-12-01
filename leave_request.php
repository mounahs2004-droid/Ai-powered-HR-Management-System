<?php
include("database/db.php");

if(isset($_POST['submit']))
{
    $employee_name = $_POST['employee_name'];
    $leave_type = $_POST['leave_type'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = $_POST['reason'];

    $query = "INSERT INTO leave_requests
    (employee_name, leave_type, from_date, to_date, reason, status)

    VALUES

    ('$employee_name',
    '$leave_type',
    '$from_date',
    '$to_date',
    '$reason',
    'Pending')";

    $result = mysqli_query($conn, $query);

    if($result)
    {
        echo "<script>
        alert('Leave Request Submitted Successfully');
        window.location.href='view_leave_requests.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Leave Request</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:40px;
}

.container{
width:500px;
margin:auto;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0px 0px 15px rgba(0,0,0,0.2);
}

h2{
text-align:center;
color:#2c3e50;
margin-bottom:20px;
}

input, textarea, select{
width:100%;
padding:12px;
margin-top:10px;
margin-bottom:20px;
border:1px solid #ddd;
border-radius:8px;
box-sizing:border-box;
}

button{
width:100%;
padding:12px;
background:#2c3e50;
color:white;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#3498db;
}

.view-btn{
display:block;
text-align:center;
background:green;
padding:12px;
color:white;
text-decoration:none;
border-radius:8px;
margin-top:15px;
}

.view-btn:hover{
background:darkgreen;
}

</style>
</head>

<body>

<div class="container">

<h2>Leave Request</h2>

<form method="POST">

Employee Name
<input type="text"
name="employee_name"
required>

Leave Type

<select name="leave_type" required>
<option value="">Select Leave Type</option>
<option>Sick Leave</option>
<option>Casual Leave</option>
<option>Emergency Leave</option>
</select>

From Date
<input type="date"
name="from_date"
required>

To Date
<input type="date"
name="to_date"
required>

Reason
<textarea
name="reason"
rows="4"
required>
</textarea>

<button type="submit"
name="submit">
Submit Leave Request
</button>

</form>

<a href="view_leave_requests.php"
class="view-btn">
View Leave Requests
</a>

</div>

</body>
</html>