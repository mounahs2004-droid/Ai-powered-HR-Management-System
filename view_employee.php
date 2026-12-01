<?php 
include("database/db.php");

$search = "";

if(isset($_POST['search']))
{
    $search = $_POST['search'];

    $query = mysqli_query($conn,
    "SELECT * FROM employees 
     WHERE name LIKE '%$search%' 
     OR department LIKE '%$search%'");
}
else
{
    $query = mysqli_query($conn,
    "SELECT * FROM employees");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Employees</title>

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

.search-box{
    text-align:center;
    margin-bottom:20px;
}

input{
    padding:12px;
    width:300px;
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

.employee-photo{
    width:70px;
    height:70px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #ddd;
}

.back-btn{
    display:inline-block;
    background:#27ae60;
    color:white;
    padding:12px 20px;
    text-decoration:none;
    border-radius:8px;
    font-size:16px;
    margin-top:20px;
}

.back-btn:hover{
    background:#219150;
}

.action-btn{
    padding:6px 10px;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin:2px;
    display:inline-block;
}

.edit-btn{
    background:orange;
}

.edit-btn:hover{
    background:darkorange;
}

.delete-btn{
    background:red;
}

.delete-btn:hover{
    background:darkred;
}

</style>

</head>

<body>

<h2>Employee List</h2>

<div class="search-box">

<form method="POST">

<input type="text"
name="search"
placeholder="Search by Name or Department">

<button type="submit">
Search
</button>

</form>

</div>

<table>

<tr>
    <th>ID</th>
    <th>Photo</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Department</th>
    <th>Salary</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)) { ?>

<tr>

    <td>
    <?php echo $row['id']; ?>
    </td>

    <td>

    <?php
    if(!empty($row['photo']))
    {
    ?>

    <img
    src="uploads/employee_photos/<?php echo $row['photo']; ?>"
    class="employee-photo"

    onerror="this.src='https://via.placeholder.com/70';">

    <?php
    }
    else
    {
        echo "No Photo";
    }
    ?>

    </td>

    <td>
    <?php echo $row['name']; ?>
    </td>

    <td>
    <?php echo $row['email']; ?>
    </td>

    <td>
    <?php echo $row['phone']; ?>
    </td>

    <td>
    <?php echo $row['department']; ?>
    </td>

    <td>
    ₹<?php echo $row['salary']; ?>
    </td>

    <td>

        <a class="action-btn edit-btn"
        href="update_employee.php?id=<?php echo $row['id']; ?>">
        Edit
        </a>

        <a class="action-btn delete-btn"
        href="delete_employee.php?id=<?php echo $row['id']; ?>"
        onclick="return confirm('Are you sure you want to delete this employee?');">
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