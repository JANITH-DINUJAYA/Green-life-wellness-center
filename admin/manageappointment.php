<?php
$conn = new mysqli("localhost", "root", "", "greenlife_wellness_center");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_GET['delete'])) {
    $phonenumber= $_GET['delete'];
    $conn->query("DELETE FROM bookappointment WHERE PhoneNumber = '$phonenumber'");
    header("Location: manageappointment.php"); 
    exit;
}


$result = $conn->query("SELECT * FROM bookappointment");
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
               white-space:nowrap;
                height: 740px;
                width: 250px;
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
                margin-top:1%;
                margin-left:10%;
                white-space:nowrap;
            }
         table{
          top:20%;
           border-collapse:collapse;
           width:60%;
           margin:30px auto;
            position: relative;
                text-align: center;
                right:22%;
                top:10%;
          }
          th, td{
             
            border:1px solid black;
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
<h2>Manage Appointment</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Phone Number</th>
         <th>Service</th>
          <th>Date</th>
        <th>Time</th>
        <th>Action</th>
        <th>Attendent</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['FullName']) ?></td>
        <td><?= htmlspecialchars($row['PhoneNumber']) ?></td>
         <td><?= htmlspecialchars($row['ServiceType']) ?></td>
        <td><?= htmlspecialchars($row['AppointmentDate']) ?></td>
        <td><?= htmlspecialchars($row['Time']) ?></td>
        <td><a href="?delete=<?= urlencode($row['PhoneNumber']) ?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a></td>
   <td> <button class="btn btn-danger btn-sm" onclick="toggleRespond(this)">
           No
        </button></td>
    </tr>
    </tr>
    <?php endwhile; ?>
    <script>
function toggleRespond(button) {
    if (button.classList.contains('btn-danger')) {
        button.classList.remove('btn-danger');
        button.classList.add('btn-success');
        button.innerText = "Yes";
    } else {
        button.classList.remove('btn-success');
        button.classList.add('btn-danger');
        button.innerText = "No";
    }
}
</script>
</table>
    </body>
    </html>

