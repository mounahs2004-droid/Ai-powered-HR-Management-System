<?php
session_start();
include("database/db.php");

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM hr_login 
              WHERE username='$username' 
              AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)>0)
    {
        $_SESSION['admin']=$username;
        header("Location: dashboard.php");
    }
    else
    {
        echo "<script>alert('Invalid Login Credentials')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>HR Management Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#3498db,#8e44ad);
}

.login-container{
    width:400px;
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0px 8px 25px rgba(0,0,0,0.2);
}

.login-container h1{
    text-align:center;
    color:#2c3e50;
    margin-bottom:10px;
}

.login-container p{
    text-align:center;
    color:gray;
    margin-bottom:30px;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    font-weight:bold;
    color:#2c3e50;
}

.input-group input{
    width:100%;
    padding:12px;
    margin-top:8px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:16px;
}

.input-group input:focus{
    border-color:#3498db;
    outline:none;
}

button{
    width:100%;
    background:#3498db;
    color:white;
    border:none;
    padding:14px;
    border-radius:10px;
    font-size:18px;
    cursor:pointer;
}

button:hover{
    background:#2980b9;
}

.footer-text{
    text-align:center;
    margin-top:20px;
    color:gray;
    font-size:14px;
}

</style>
</head>

<body>

<div class="login-container">

<h1>HR Management</h1>
<p>Admin Login Portal</p>

<form method="POST">

<div class="input-group">
<label>Username</label>
<input type="text" name="username" placeholder="Enter Username" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>
</div>

<button type="submit" name="login">
Login
</button>

</form>

<p class="footer-text">
HR Management System © 2026
</p>

</div>

</body>
</html>