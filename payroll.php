<?php
include("database/db.php");

if(isset($_POST['submit']))
{
    $employee_name = $_POST['employee_name'];
    $basic_salary = $_POST['basic_salary'];
    $bonus = $_POST['bonus'];
    $deduction = $_POST['deduction'];

    $total_salary = $basic_salary + $bonus - $deduction;

    $query = "INSERT INTO payroll
    (employee_name, basic_salary, bonus, deduction, total_salary)
    VALUES
    ('$employee_name',
    '$basic_salary',
    '$bonus',
    '$deduction',
    '$total_salary')";

    $result = mysqli_query($conn, $query);

    if($result)
    {
        echo "<script>
        alert('Payroll Added Successfully');
        window.location.href='view_payroll.php';
        </script>";
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payroll Management</title>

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
}

input{
width:100%;
padding:12px;
margin-top:10px;
margin-bottom:20px;
border:1px solid #ddd;
border-radius:8px;
}

button{
width:100%;
padding:12px;
background:#2c3e50;
color:white;
border:none;
border-radius:8px;
font-size:18px;
cursor:pointer;
}

button:hover{
background:#3498db;
}
</style>

</head>

<body>

<div class="container">

<h2>Payroll Management</h2>

<form method="POST">

Employee Name
<input type="text" name="employee_name" required>

Basic Salary
<input type="number" name="basic_salary" required>

Bonus
<input type="number" name="bonus" required>

Deduction
<input type="number" name="deduction" required>

<button type="submit" name="submit">
Generate Payroll
</button>

</form>

</div>

</body>
</html>