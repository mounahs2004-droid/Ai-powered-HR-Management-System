<?php
include("database/db.php");

if(isset($_POST['submit']))
{
    $employee_name = $_POST['employee_name'];
    $email = $_POST['email'];

    $resume_name = $_FILES['resume']['name'];
    $temp_name = $_FILES['resume']['tmp_name'];

    $folder = __DIR__ . "/uploads/resumes/" . $resume_name;

    if(move_uploaded_file($temp_name, $folder))
    {
        $query = "INSERT INTO resumes
        (employee_name, email, resume_file)

        VALUES

        ('$employee_name',
        '$email',
        '$resume_name')";

        $result = mysqli_query($conn, $query);

        if($result)
        {
            echo "<script>
            alert('Resume Uploaded Successfully');
            </script>";
        }
    }
    else
    {
        echo "<script>
        alert('File Upload Failed');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Resume Upload</title>

<style>

body{
margin:0;
font-family:Arial, sans-serif;
background:#f4f6f9;
}

.container{
width:450px;
margin:60px auto;
background:white;
padding:35px;
border-radius:15px;
box-shadow:0px 4px 20px rgba(0,0,0,0.15);
}

h2{
text-align:center;
color:#2c3e50;
margin-bottom:30px;
}

label{
font-weight:bold;
color:#333;
}

input{
width:100%;
padding:12px;
margin-top:8px;
margin-bottom:20px;
border:1px solid #ccc;
border-radius:8px;
font-size:15px;
box-sizing:border-box;
}

button{
width:100%;
padding:14px;
background:#2c3e50;
color:white;
border:none;
border-radius:8px;
font-size:17px;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#3498db;
}

.dashboard-btn{
display:block;
text-align:center;
margin-top:15px;
padding:12px;
background:green;
color:white;
text-decoration:none;
border-radius:8px;
font-size:16px;
transition:0.3s;
}

.dashboard-btn:hover{
background:darkgreen;
}

</style>

</head>

<body>

<div class="container">

<h2>📄 Resume Upload</h2>

<form method="POST" enctype="multipart/form-data">

<label>Employee Name</label>
<input type="text"
name="employee_name"
placeholder="Enter employee name"
required>

<label>Email</label>
<input type="email"
name="email"
placeholder="Enter email address"
required>

<label>Upload Resume (PDF/DOC)</label>
<input type="file"
name="resume"
required>

<button type="submit"
name="submit">

Upload Resume

</button>

</form>

<a href="dashboard.php"
class="dashboard-btn">

⬅ Back to Dashboard

</a>

</div>

</body>
</html>