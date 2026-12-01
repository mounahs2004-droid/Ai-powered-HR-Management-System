<?php
include("database/db.php");

$query = mysqli_query($conn,
"SELECT * FROM leave_requests");
?>

<!DOCTYPE html>
<html>
<head>

<title>View Leave Requests</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:40px;
}

.container{
width:95%;
margin:auto;
background:white;
padding:20px;
border-radius:15px;
box-shadow:0px 0px 15px rgba(0,0,0,0.1);
}

h2{
text-align:center;
color:#2c3e50;
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#2c3e50;
color:white;
padding:15px;
}

td{
padding:12px;
text-align:center;
border-bottom:1px solid #ddd;
}

tr:hover{
background:#f1f1f1;
}

</style>

</head>

<body>

<div class="container">

<h2>Leave Request Records</h2>

<table>

<tr>
<th>ID</th>
<th>Employee Name</th>
<th>Leave Type</th>
<th>From Date</th>
<th>To Date</th>
<th>Reason</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['employee_name']; ?></td>

<td><?php echo $row['leave_type']; ?></td>

<td><?php echo $row['from_date']; ?></td>

<td><?php echo $row['to_date']; ?></td>

<td><?php echo $row['reason']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>