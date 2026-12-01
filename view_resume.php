<?php
include("database/db.php");

/* DELETE RESUME */
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    // Get file name first
    $get_file =
    mysqli_query($conn,
    "SELECT * FROM resumes
    WHERE id='$id'");

    $file =
    mysqli_fetch_assoc($get_file);

    // Delete file from folder
    $filepath =
    "uploads/resumes/" .
    $file['resume_file'];

    if(file_exists($filepath))
    {
        unlink($filepath);
    }

    // Delete database record
    mysqli_query($conn,
    "DELETE FROM resumes
    WHERE id='$id'");

    echo "<script>
    alert('Resume Deleted Successfully');
    window.location='view_resume.php';
    </script>";
}

/* FETCH RESUMES */
$query =
mysqli_query($conn,
"SELECT * FROM resumes");
?>

<!DOCTYPE html>
<html>
<head>

<title>View Resumes</title>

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
border-collapse:collapse;
background:white;
box-shadow:0px 0px 10px rgba(0,0,0,0.1);
margin-top:20px;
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

.view-link{
text-decoration:none;
color:blue;
font-weight:bold;
}

/* Buttons */
.action-btn{
padding:8px 12px;
border-radius:5px;
text-decoration:none;
color:white;
margin:2px;
display:inline-block;
}

.delete-btn{
background:red;
}

.delete-btn:hover{
background:darkred;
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

.no-data{
text-align:center;
font-size:18px;
color:gray;
padding:20px;
}

</style>

</head>

<body>

<h2>Uploaded Resumes</h2>

<table>

<tr>

<th>ID</th>
<th>Employee Name</th>
<th>Resume</th>
<th>Uploaded Time</th>
<th>Action</th>

</tr>

<?php
if(mysqli_num_rows($query) > 0)
{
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

<a class="view-link"

href="uploads/resumes/<?php echo $row['resume_file']; ?>"

target="_blank">

View Resume

</a>

</td>

<td>

<?php
echo isset($row['uploaded_at'])
? $row['uploaded_at']
: 'N/A';
?>

</td>

<td>

<a class="action-btn delete-btn"

href="view_resume.php?delete=<?php echo $row['id']; ?>"

onclick="return confirm('Are you sure you want to delete this resume?');">

Delete

</a>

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
No Resume Records Found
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