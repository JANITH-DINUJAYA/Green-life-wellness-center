<?php

$conn = new mysqli("localhost", "root", "", "greenlife_wellness_center");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$result = $conn->query("SELECT COUNT(*) AS total_members FROM signup");


$row = $result->fetch_assoc();
$total_members = $row['total_members'];


$results = $conn->query("SELECT accounttype, COUNT(*) AS total FROM signup GROUP BY accounttype");

$user_counts = [];
while ($row = $results->fetch_assoc()) {
    $user_counts[$row['accounttype']] = $row['total'];
}
$result = $conn->query("SELECT COUNT(*) AS total_messages FROM contact");

$row = $result->fetch_assoc();
$total_messages = $row['total_messages'];

$result = $conn->query("SELECT COUNT(*) AS total_appointments FROM bookappointment");

if ($result) {
    $row = $result->fetch_assoc();
    $total_appointments = $row['total_appointments'];
} else {
    $total_appointments = 0;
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
                width: 280px;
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
            .mem{
                margin-top:50px;
                display:absolute;
                border:2px solid black;
                padding:10px 60px;
                margin-bottom:440px;
                position: relative;
                text-align: center;
                left:50%;
            }
            h3{
                margin-top:10px;
            }
            .memt{
                 margin-top:50px;
                display:absolute;
                border:2px solid black;
                padding:10px 60px;
                margin-bottom:440px;
                position: relative;
                text-align: center;
                right:10%;
            }
            .inq{
                  margin-top:500px;
                display:absolute;
                border:2px solid black;
                padding:10px 105px;
                Right:31.5%;
                position: relative;
                text-align: center;
            }
            h4{
                margin-top:20px;
            }

        .app{   margin-top:500px;
                display:absolute;
                border:2px solid black;
                padding:10px 30px;
                Right:12.5%;
                position: relative;
                text-align: center;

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

<div class="mem">
  <h2>Total Members</h2>
  <h3><?= $total_members ?></h3>
</div>

<div class="memt">
  <h2>Account Type</h2>
  <ul>
    <li>Admins: <?= $user_counts['Admin'] ?? 0 ?></li>
    <li>Therapists: <?= $user_counts['Therapist'] ?? 0 ?></li>
    <li>Clients: <?= $user_counts['Client'] ?? 0 ?></li>
  </ul>
</div>

<div class="inq">
    <h4>Inquiries </h4>
<h4><?= $total_messages ?></h4>

        </div>

        <div class="app">
            <h2>Total Appointments</h2>
            <h5> <?= $total_appointments ?></h5>

        </div>
    </body>
    </html>







