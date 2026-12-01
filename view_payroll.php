<?php
include("database/db.php");

/* DELETE PAYROLL */
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM payroll WHERE id='$id'");

    echo "<script>
    alert('Payroll Deleted Successfully');
    window.location='view_payroll.php';
    </script>";
}

/* UPDATE PAYROLL */
if(isset($_POST['update']))
{
    $id = $_POST['id'];

    $employee_name =
    $_POST['employee_name'];

    $basic_salary =
    $_POST['basic_salary'];

    $bonus =
    $_POST['bonus'];

    $deduction =
    $_POST['deduction'];

    $total_salary =
    ($basic_salary + $bonus)
    - $deduction;

    mysqli_query($conn,

    "UPDATE payroll SET

    employee_name='$employee_name',
    basic_salary='$basic_salary',
    bonus='$bonus',
    deduction='$deduction',
    total_salary='$total_salary'

    WHERE id='$id'");

    echo "<script>
    alert('Payroll Updated Successfully');
    window.location='view_payroll.php';
    </script>";
}

/* FETCH DATA */
$query =
mysqli_query($conn,
"SELECT * FROM payroll");
?>

<!DOCTYPE html>
<html>
<head>

<title>View Payroll</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:30px;
}

h2{
text-align:center;
color:#2c3e50;
}

table{
width:100%;
background:white;
border-collapse:collapse;
margin-top:20px;
box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}

th,td{
padding:15px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#2c3e50;
color:white;
}

/* Buttons */

.action-btn{
padding:8px 12px;
color:white;
text-decoration:none;
border-radius:5px;
margin:2px;
border:none;
cursor:pointer;
}

.edit-btn{
background:orange;
}

.delete-btn{
background:red;
}

.edit-btn:hover{
background:darkorange;
}

.delete-btn:hover{
background:darkred;
}

/* Edit Form */

.edit-box{
width:500px;
margin:auto;
background:white;
padding:25px;
border-radius:15px;
box-shadow:0px 0px 10px rgba(0,0,0,0.1);
margin-bottom:30px;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ddd;
border-radius:8px;
}

button{
padding:12px 20px;
background:#2c3e50;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

button:hover{
background:#3498db;
}

.back-btn{
display:inline-block;
background:#27ae60;
color:white;
padding:12px 20px;
text-decoration:none;
border-radius:8px;
margin-top:20px;
}

.back-btn:hover{
background:#219150;
}

</style>

</head>

<body>

<h2>Payroll Records</h2>

<?php
/* EDIT FORM SHOW */
if(isset($_GET['edit']))
{
    $edit_id = $_GET['edit'];

    $edit_query =
    mysqli_query($conn,
    "SELECT * FROM payroll
    WHERE id='$edit_id'");

    $edit_row =
    mysqli_fetch_assoc($edit_query);
?>

<div class="edit-box">

<h2>Edit Payroll</h2>

<form method="POST">

<input type="hidden"
name="id"
value="<?php echo $edit_row['id']; ?>">

<input type="text"
name="employee_name"
value="<?php echo $edit_row['employee_name']; ?>"
required>

<input type="number"
name="basic_salary"
value="<?php echo $edit_row['basic_salary']; ?>"
required>

<input type="number"
name="bonus"
value="<?php echo $edit_row['bonus']; ?>"
required>

<input type="number"
name="deduction"
value="<?php echo $edit_row['deduction']; ?>"
required>

<button type="submit"
name="update">

Update Payroll

</button>

</form>

</div>

<?php } ?>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Salary</th>
<th>Bonus</th>
<th>Deduction</th>
<th>Total Salary</th>
<th>Actions</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($query))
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

<td>

<!-- EDIT BUTTON -->

<a class="action-btn edit-btn"

href="view_payroll.php?edit=<?php echo $row['id']; ?>">

Edit

</a>

<!-- DELETE BUTTON -->

<a class="action-btn delete-btn"

href="view_payroll.php?delete=<?php echo $row['id']; ?>"

onclick="return confirm('Are you sure you want to delete this payroll?');">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="dashboard.php"
class="back-btn">

Back to Dashboard

</a>

</body>
</html>