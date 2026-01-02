<?php
$conn = new mysqli("localhost", "root", "", "greenlife_wellness_center");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $file = $_FILES['report'];

    if ($file['type'] == 'application/pdf') {
        $target = "uploads/" . time() . "_" . basename($file['name']);
        move_uploaded_file($file['tmp_name'], $target);

        $conn->query("INSERT INTO reports (username, filepath) VALUES ('$username', '$target')");
        echo "";
    } else {
        echo "Only PDF files are allowed.";
    }
}
?>



<!doctype html>
<html>
    <head>
        <title>Greenlife_panel</title>
        <link
  href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  rel="stylesheet"
/>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <script src="https://kit.fontawesome.com/1165876da6.js" crossorigin="anonymous"></script>
</head>
    </head>
    <body>
        <style>
            body{
	background: rgb(197, 212, 243);
	color: black;
	margin: 0;
	background-image: url("../images/images (17).jpg");
	background-size: cover;
	background-position: center;
	display: flex;
	
	width: 100%;
    height: 90vh;
}
            .logo{
                display: absolute;
                width: 110px;
                border: round;
                margin-left: 40px;
                margin-bottom: 30px;
        
            }
            nav{
                padding-top: 10px;
                display: inline-block;
                line-height: 5;
                border: 2px solid black;
               
                height: 740px;
                width: 245px;
                text-decoration:none ;
                background-color: #313131;
            }
            nav ul li{
                text-decoration:none ;
                text-decoration:none ;
            }
            ul li a{
                text-decoration: none;
               color: white;
               border: 1px solid transparent;
               padding: 10px 20px;
             
                
            }
            ul li a:hover{
                background-color: rgb(153, 255, 0);
                transition: color;
                transition-duration: 200;
            }
          h2{  
               padding-top: 1%;
                margin-left:8%;
                white-space:nowrap;
            }
            label{
                margin-top:40%;
            }
        </style>
        <nav>
<ul>
     <img src="../images/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIzLTAxL3JtNjA5LXNvbGlkaWNvbi13LTAwMi1wLnBuZw-removebg-preview.png" class="logo"> 
    <li><a href="panel.php" >Dashboard</a></li>
        <li><a href="manageprofiles.php" >Manage Profiles</a></li>
            
                <li><a href="inquiries.php" >Inquiries</a></li>
                    <li><a href="addreport.php" >Add Reports</a></li>
                         <li><a href="manageappointment.php" >Manage Appointments</a></li>
                             <li><a href="../Welcome.html" >Log Out</a>
                            </li>

</ul>
</nav>
<!DOCTYPE html>
<html>
<head>
    <title>Add Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body><h2>Add Reports</h2>
     <form action="addreport.php" method="post" enctype="multipart/form-data">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>choose File:</label>
    <input type="file" name="report" accept="application/pdf" required><br><br>

    <button type="submit">Upload</button>
</form>

</body>
</html>

    </body>
    </html>

