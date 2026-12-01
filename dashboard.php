<?php
session_start();
include("database/db.php");

// Total Employees
$total_employee_query =
mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM employees"
);

$total_employee =
mysqli_fetch_assoc(
$total_employee_query
);

// Payroll Data
$payroll_query =
mysqli_query(
$conn,
"SELECT * FROM payroll"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>
HR Management Dashboard
</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
display:flex;
background:#f1f5f9;
}

/* Sidebar */

.sidebar{
width:260px;
height:100vh;
background:#0f172a;
padding-top:20px;
position:fixed;
overflow-y:auto;
}

.sidebar h2{
text-align:center;
color:white;
margin-bottom:30px;
font-size:28px;
}

.sidebar a{
display:block;
padding:15px 25px;
color:#cbd5e1;
text-decoration:none;
font-size:16px;
transition:0.3s;
border-left:4px solid transparent;
}

.sidebar a:hover{
background:#1e293b;
border-left:4px solid #3b82f6;
color:white;
}

/* Main */

.main-content{
margin-left:260px;
padding:40px;
width:100%;
}

/* Header */

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.header h1{
font-size:35px;
color:#1e293b;
}

.admin-box{
background:white;
padding:12px 20px;
border-radius:12px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
font-weight:bold;
}

/* Welcome Card */

.welcome-card{
background:
linear-gradient(
135deg,
#2563eb,
#1e40af
);

padding:50px;
border-radius:25px;
color:white;
box-shadow:
0 8px 20px
rgba(0,0,0,0.2);
}

.welcome-card h2{
font-size:40px;
margin-bottom:15px;
}

.welcome-card p{
font-size:18px;
line-height:1.7;
}

/* Dashboard Cards */

.cards{
margin-top:30px;
display:grid;
grid-template-columns:
repeat(auto-fit,
minmax(220px,1fr));
gap:20px;
}

.card{
background:white;
padding:25px;
border-radius:20px;
box-shadow:
0 4px 15px
rgba(0,0,0,0.1);
text-align:center;
transition:0.3s;
}

.card:hover{
transform:
translateY(-5px);
}

.card h3{
font-size:20px;
color:#1e293b;
}

.card p{
font-size:28px;
font-weight:bold;
color:#2563eb;
margin-top:10px;
}

/* Quick Actions */

.actions{
margin-top:40px;
display:grid;
grid-template-columns:
repeat(auto-fit,
minmax(220px,1fr));
gap:20px;
}

.action-card{
background:white;
padding:25px;
border-radius:18px;
box-shadow:
0 4px 15px
rgba(0,0,0,0.1);
text-align:center;
transition:0.3s;
}

.action-card:hover{
transform:
translateY(-5px);
}

.action-card a{
text-decoration:none;
font-size:18px;
font-weight:bold;
color:#1e293b;
}

.action-card p{
margin-top:10px;
color:gray;
}

/* Payroll Table */

.payroll-section{
margin-top:40px;
background:white;
padding:25px;
border-radius:20px;
box-shadow:
0 4px 12px
rgba(0,0,0,0.1);
}

.payroll-section h2{
margin-bottom:20px;
color:#1e293b;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#2563eb;
color:white;
padding:15px;
}

table td{
padding:15px;
text-align:center;
border-bottom:
1px solid #ddd;
}

</style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

<h2>HR System</h2>

<a href="dashboard.php">
🏠 Dashboard
</a>

<a href="add_employee.php">
👨‍💼 Add Employee
</a>

<a href="view_employee.php">
📋 View Employee
</a>

<a href="attendance.php">
🕒 Attendance
</a>

<a href="view_attendance.php">
📅 View Attendance
</a>

<a href="payroll.php">
💰 Payroll
</a>

<a href="view_payroll.php">
💵 View Payroll
</a>

<a href="leave_request.php">
📝 Leave Request
</a>

<a href="resume_upload.php">
📂 Resume Upload
</a>

<a href="view_resume.php">
📄 View Resume
</a>

<a href="resume_screening.php">
🤖 Resume Screening AI
</a>

<a href="employee_prediction.php">
📊 Employee Prediction
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

<!-- Main Content -->

<div class="main-content">

<div class="header">

<h1>Dashboard</h1>

<div class="admin-box">
👤 Welcome Admin
</div>

</div>

<!-- Welcome -->

<div class="welcome-card">

<h2>
AI Powered HR Management System
</h2>

<p>
Manage employees,
attendance, payroll,
leave requests,
resume upload and
AI prediction in one place.
</p>

</div>

<!-- Dashboard Cards -->

<div class="cards">

<div class="card">
<h3>Total Employees</h3>
<p>
<?php
echo
$total_employee[
'total'
];
?>
</p>
</div>

<div class="card">
<h3>Attendance</h3>
<p>92%</p>
</div>

<div class="card">
<h3>Payroll</h3>
<p>Active</p>
</div>

<div class="card">
<h3>AI Prediction</h3>
<p>ON</p>
</div>

</div>

<!-- Quick Actions -->

<div class="actions">

<div class="action-card">
<a href="add_employee.php">
👨‍💼 Add Employee
</a>
<p>
Add employees
</p>
</div>

<div class="action-card">
<a href="view_employee.php">
📋 View Employee
</a>
<p>
Manage employee details
</p>
</div>

<div class="action-card">
<a href="attendance.php">
🕒 Attendance
</a>
<p>
Mark attendance
</p>
</div>

<div class="action-card">
<a href="resume_screening.php">
🤖 Resume AI
</a>
<p>
AI Resume Screening
</p>
</div>

</div>

<!-- Payroll Table -->

<div class="payroll-section">

<h2>
💰 Employee Payroll List
</h2>

<table>

<tr>
<th>ID</th>
<th>Employee Name</th>
<th>Basic Salary</th>
<th>Bonus</th>
<th>Deduction</th>
<th>Total Salary</th>
</tr>

<?php
while(
$row =
mysqli_fetch_assoc(
$payroll_query
))
{
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['employee_name']; ?>
</td>

<td>
₹<?php echo $row['basic_salary']; ?>
</td>

<td>
₹<?php echo $row['bonus']; ?>
</td>

<td>
₹<?php echo $row['deduction']; ?>
</td>

<td>
₹<?php echo $row['total_salary']; ?>
</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>
</html>