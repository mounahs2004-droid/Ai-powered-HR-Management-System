<?php
include("database/db.php");

// Search feature
$search = "";

if(isset($_POST['search']))
{
    $search = $_POST['search'];

    $query = mysqli_query($conn,
    "SELECT * FROM attendance
    WHERE employee_name LIKE '%$search%'");
}
else
{
    $query = mysqli_query($conn,
    "SELECT * FROM attendance");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>View Attendance</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:30px;
margin:0;
}

.container{
width:95%;
margin:auto;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 0 15px rgba(0,0,0,0.1);
}

h2{
text-align:center;
color:#2c3e50;
margin-bottom:25px;
}

/* Search Box */
.search-box{
text-align:center;
margin-bottom:25px;
}

.search-box input{
padding:12px;
width:300px;
border:1px solid #ddd;
border-radius:8px;
outline:none;
font-size:15px;
}

.search-box button{
padding:12px 20px;
background:#2c3e50;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:15px;
}

.search-box button:hover{
background:#3498db;
}

/* Table */
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
background:white;
}

th{
background:#2c3e50;
color:white;
padding:15px;
}

td{
padding:15px;
border-bottom:1px solid #ddd;
text-align:center;
}

tr:hover{
background:#f2f2f2;
}

/* Status */
.present{
color:green;
font-weight:bold;
}

.absent{
color:red;
font-weight:bold;
}

/* Button */
.back-btn{
display:inline-block;
margin-top:20px;
padding:12px 20px;
background:#27ae60;
color:white;
text-decoration:none;
border-radius:8px;
font-size:16px;
}

.back-btn:hover{
background:#219150;
}

.no-data{
text-align:center;
font-size:18px;
color:gray;
padding:20px;
}

</style>

</head>

<body>

<div class="container">

<h2>📅 Employee Attendance</h2>

<!-- SEARCH -->
<div class="search-box">

<form method="POST">

<input type="text"
name="search"
placeholder="Search Employee Name">

<button type="submit">
Search
</button>

</form>

</div>

<table>

<tr>
<th>ID</th>
<th>Employee ID</th>
<th>Employee Name</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php

if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['employee_id']; ?>
</td>

<td>
<?php echo $row['employee_name']; ?>
</td>

<td>
<td><?php echo $row['date']; ?></td>
</td>

<td>

<?php
if($row['status']=="Present")
{
    echo "<span class='present'>Present</span>";
}
else
{
    echo "<span class='absent'>Absent</span>";
}
?>

</td>

</tr>

<?php
    }
}
else
{
?>

<tr>
<td colspan="5" class="no-data">
No Attendance Records Found
</td>
</tr>

<?php
}
?>

</table>

<br>

<a href="dashboard.php"
class="back-btn">

⬅ Back to Dashboard

</a>

</div>

</body>
</html>