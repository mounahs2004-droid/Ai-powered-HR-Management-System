<?php
include 'database/db.php';

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM employees WHERE id=$id");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$department=$_POST['department'];
$salary=$_POST['salary'];

mysqli_query($conn,"UPDATE employees SET
name='$name',
email='$email',
phone='$phone',
department='$department',
salary='$salary'
WHERE id=$id");

header("Location:view_employee.php");
}
?>

<h2>Update Employee</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo $row['name']; ?>">

<input type="email" name="email" value="<?php echo $row['email']; ?>">

<input type="text" name="phone" value="<?php echo $row['phone']; ?>">

<input type="text" name="department" value="<?php echo $row['department']; ?>">

<input type="number" name="salary" value="<?php echo $row['salary']; ?>">

<button type="submit" name="update">Update</button>

</form>