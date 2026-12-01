<?php
include 'database/db.php';

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM employees WHERE id=$id");

header("Location:view_employee.php");
?>