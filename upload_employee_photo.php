<?php
include("database/db.php");

if(isset($_POST['submit']))
{
    $employee_id = $_POST['employee_id'];

    // Create upload folder path
    $upload_dir = __DIR__ . "/uploads/employee_photos/";

    // Create folder if not exists
    if(!file_exists($upload_dir))
    {
        mkdir($upload_dir, 0777, true);
    }

    $photo_name = time() . "_" . basename($_FILES['photo']['name']);
    $temp_name = $_FILES['photo']['tmp_name'];

    $folder = $upload_dir . $photo_name;

    if(move_uploaded_file($temp_name, $folder))
    {
        $query = "UPDATE employees
        SET photo='$photo_name'
        WHERE id='$employee_id'";

        $result = mysqli_query($conn, $query);

        if($result)
        {
            echo "<script>
            alert('Employee Photo Uploaded Successfully');
            </script>";
        }
        else
        {
            echo mysqli_error($conn);
        }
    }
    else
    {
        echo "<script>
        alert('Photo Upload Failed');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Employee Photo</title>

<style>
body{
font-family:Arial;
background:#f4f6f9;
padding:40px;
}

.container{
width:450px;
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
box-sizing:border-box;
}

button{
width:100%;
padding:12px;
background:#2c3e50;
color:white;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#3498db;
}

.back-btn{
display:block;
text-align:center;
background:green;
padding:12px;
color:white;
text-decoration:none;
border-radius:8px;
margin-top:15px;
}
</style>

</head>

<body>

<div class="container">

<h2>📷 Upload Employee Photo</h2>

<form method="POST" enctype="multipart/form-data">

Employee ID
<input type="number"
name="employee_id"
required>

Select Photo
<input type="file"
name="photo"
required>

<button type="submit"
name="submit">

Upload Photo

</button>

</form>

<a href="dashboard.php"
class="back-btn">

⬅ Back to Dashboard

</a>

</div>

</body>
</html>