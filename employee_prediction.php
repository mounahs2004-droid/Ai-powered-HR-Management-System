<?php

$result = "";

if(isset($_POST['predict']))
{
    $attendance = $_POST['attendance'];
    $salary = $_POST['salary'];
    $leave_count = $_POST['leave_count'];

    $data = array(
        "attendance" => $attendance,
        "salary" => $salary,
        "leave_count" => $leave_count
    );

    $options = array(
        'http' => array(
            'header' => "Content-Type: application/json\r\n",
            'method' => 'POST',
            'content' => json_encode($data)
        )
    );

    $context = stream_context_create($options);

    $response = file_get_contents(
        "http://127.0.0.1:5000/predict",
        false,
        $context
    );

    $result = json_decode($response, true);
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Employee Performance Prediction</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, sans-serif;
}

body{
background:linear-gradient(135deg, #1e3c72, #2a5298);
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
padding:20px;
}

.container{
width:450px;
background:white;
padding:35px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

.title{
text-align:center;
margin-bottom:25px;
}

.icon{
font-size:50px;
margin-bottom:10px;
}

.title h2{
color:#2c3e50;
font-size:28px;
margin-bottom:8px;
}

.title p{
color:#666;
font-size:14px;
}

.input-box{
margin-bottom:20px;
}

label{
display:block;
font-weight:bold;
margin-bottom:8px;
color:#333;
}

input{
width:100%;
padding:14px;
border:1px solid #ccc;
border-radius:10px;
font-size:15px;
outline:none;
transition:0.3s;
}

input:focus{
border-color:#3498db;
box-shadow:0 0 8px rgba(52,152,219,0.3);
}

button{
width:100%;
padding:14px;
background:linear-gradient(to right,#2c3e50,#3498db);
color:white;
border:none;
border-radius:10px;
font-size:17px;
cursor:pointer;
transition:0.3s;
font-weight:bold;
}

button:hover{
transform:translateY(-2px);
}

.result{
margin-top:25px;
padding:18px;
border-radius:12px;
background:#ecfdf5;
border-left:6px solid green;
text-align:center;
font-size:22px;
font-weight:bold;
color:#1b5e20;
box-shadow:0px 3px 10px rgba(0,0,0,0.1);
}

.dashboard-btn{
display:block;
text-align:center;
margin-top:20px;
padding:14px;
background:#27ae60;
color:white;
text-decoration:none;
border-radius:10px;
font-size:16px;
font-weight:bold;
transition:0.3s;
}

.dashboard-btn:hover{
background:#1e8449;
}

</style>

</head>

<body>

<div class="container">

<div class="title">

<div class="icon">📊</div>

<h2>Employee Performance Prediction</h2>

<p>
Predict employee performance using AI & Machine Learning
</p>

</div>

<form method="POST">

<div class="input-box">
<label>Attendance %</label>

<input
type="number"
name="attendance"
placeholder="Enter Attendance Percentage"
required>
</div>

<div class="input-box">
<label>Salary</label>

<input
type="number"
name="salary"
placeholder="Enter Salary"
required>
</div>

<div class="input-box">
<label>Leave Count</label>

<input
type="number"
name="leave_count"
placeholder="Enter Leave Count"
required>
</div>

<button
type="submit"
name="predict">

Predict Performance

</button>

</form>

<?php
if(!empty($result))
{
    echo "<div class='result'>
    Performance: ".$result['prediction']."
    </div>";
}
?>

<a href="dashboard.php"
class="dashboard-btn">

⬅ Back to Dashboard

</a>

</div>

</body>
</html>