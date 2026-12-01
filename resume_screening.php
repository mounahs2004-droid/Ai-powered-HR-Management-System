<?php

$result = "";

if(isset($_POST['screen']))
{
    if(isset($_FILES['resume']))
    {
        $file = $_FILES['resume'];

        $cfile = new CURLFile(
            $file['tmp_name'],
            $file['type'],
            $file['name']
        );

        $postData = [
            'resume' => $cfile
        ];

        $curl = curl_init();

        curl_setopt_array($curl, [

            CURLOPT_URL =>
            "http://127.0.0.1:5000/resume_screening",

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_POST => true,

            CURLOPT_POSTFIELDS =>
            $postData

        ]);

        $response =
        curl_exec($curl);

        curl_close($curl);

        $data =
        json_decode(
            $response,
            true
        );

        $result = $data;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>
Resume Screening AI
</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f1f5f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* Main Card */

.container{
width:650px;
background:white;
border-radius:25px;
overflow:hidden;
box-shadow:
0 10px 30px
rgba(0,0,0,0.15);
}

/* Header */

.header{
background:
linear-gradient(
135deg,
#2563eb,
#1e40af
);

padding:35px;
text-align:center;
color:white;
}

.header h1{
font-size:34px;
margin-bottom:10px;
}

.header p{
font-size:16px;
opacity:0.9;
}

/* Content */

.content{
padding:40px;
}

.upload-box{
border:2px dashed #2563eb;
padding:30px;
border-radius:20px;
text-align:center;
background:#f8fbff;
}

.upload-box input{
margin-top:15px;
font-size:15px;
}

/* Buttons */

.btn{
width:100%;
padding:15px;
border:none;
border-radius:12px;
font-size:17px;
font-weight:bold;
cursor:pointer;
margin-top:20px;
transition:0.3s;
}

.screen-btn{
background:#2563eb;
color:white;
}

.screen-btn:hover{
background:#1d4ed8;
}

.dashboard-btn{
background:#0f172a;
color:white;
text-decoration:none;
display:block;
text-align:center;
margin-top:15px;
padding:15px;
border-radius:12px;
font-weight:bold;
}

.dashboard-btn:hover{
background:#1e293b;
}

/* Result */

.result{
margin-top:30px;
background:#eff6ff;
padding:25px;
border-radius:18px;
border-left:6px solid #2563eb;
}

.result h2{
color:#1e3a8a;
margin-bottom:15px;
}

.score{
font-size:32px;
font-weight:bold;
color:green;
margin-bottom:15px;
}

.skills{
display:flex;
flex-wrap:wrap;
gap:10px;
margin-top:10px;
}

.skill{
background:#2563eb;
color:white;
padding:8px 15px;
border-radius:30px;
font-size:14px;
}

</style>

</head>

<body>

<div class="container">

<!-- Header -->

<div class="header">

<h1>
🤖 Resume Screening AI
</h1>

<p>
Upload resume and analyze skills using AI
</p>

</div>

<!-- Content -->

<div class="content">

<form
method="POST"
enctype="multipart/form-data">

<div class="upload-box">

<h3>
📄 Upload Resume
</h3>

<input
type="file"
name="resume"
required>

</div>

<button
type="submit"
name="screen"
class="btn screen-btn">

Screen Resume

</button>

</form>

<a
href="dashboard.php"
class="dashboard-btn">

⬅ Back to Dashboard

</a>

<!-- Result -->

<?php
if(!empty($result))
{
?>

<div class="result">

<h2>
AI Screening Result
</h2>

<div class="score">

Resume Score:
<?php
echo
$result[
'Resume Score'
];
?>%

</div>

<h3>
Matched Skills
</h3>

<div class="skills">

<?php

foreach(
$result[
'Matched Skills'
]
as $skill)
{
echo
"<div class='skill'>
$skill
</div>";
}

?>

</div>

</div>

<?php
}
?>

</div>

</div>

</body>
</html>