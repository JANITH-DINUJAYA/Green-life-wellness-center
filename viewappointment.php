<?php
session_start();

$appointmentDetails = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $PhoneNumber = trim($_POST['PhoneNumber'] ?? '');


    if (empty($PhoneNumber)) {
        $appointmentDetails = "Please enter a phone number.";
    } else {
        $conn = new mysqli("localhost", "root", "", "greenlife_wellness_center");

        if ($conn->connect_error) {
            $appointmentDetails = "Database connection failed: " . $conn->connect_error;
        } else {
            $stmt = $conn->prepare("SELECT FullName, PhoneNumber, ServiceType, AppointmentDate, Time, Notes FROM bookappointment WHERE PhoneNumber = ?");

            if ($stmt === false) {
                $appointmentDetails = "Error preparing statement: " . $conn->error;
            } else {
                $stmt->bind_param("s", $PhoneNumber);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows == 1) {
                    $row = $result->fetch_assoc();

             

                    $appointmentDetails = "--- Appointment Details ---\n";
                  
                    $appointmentDetails .= "FullName: " . htmlspecialchars($row['FullName'] ?? 'N/A') . "\n";
                    $appointmentDetails .= "PhoneNumber: " . htmlspecialchars($row['PhoneNumber'] ?? 'N/A') . "\n"; 
                    $appointmentDetails .= "ServiceType: " . htmlspecialchars($row['ServiceType'] ?? 'N/A') . "\n";
                    $appointmentDetails .= "AppointmentDate: " . htmlspecialchars($row['AppointmentDate'] ?? 'N/A') . "\n";
                    $appointmentDetails .= "Time: " . htmlspecialchars($row['Time'] ?? 'N/A') . "\n";
                    $appointmentDetails .= "Notes: " . htmlspecialchars($row['Notes'] ?? 'N/A') . "\n";
                   

                   
                 

                    $_SESSION['PhoneNumber'] = $PhoneNumber;

                } else {
                    $appointmentDetails = "No appointment found for this phone number. Please check your number.";
                }

                $stmt->close();
            }
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>view_an_appointments</title>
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
             <button id="back">Back</button>
        <script>
    document.getElementById('back').addEventListener('click', function() {
    window.history.back();
});
</script>
   <div id="logo">
      <img src="images/Green_and_White_Plants_Organic_Logo__2_-removebg-preview.png" class="logo">
   </div>
   <style>    



        


*{
    margin-left: 0%;
    
    box-sizing: border-box;
    font-family: 'poppins', sans-serif;
}

body{
    
    box-sizing: border-box;
    background: white;
    color: black;
    margin: 0;
}
body{
    background-image: url("images/images (17).jpg");
    width: 100%;
    height: 100vh;
    background-size: cover;
    background-position: center center;
    background-attachment: fixed;
    background-repeat: no-repeat;
   
}
#back{
    position:absolute;
    top: 20px;
    left: 10px;
    background-color:  rgb(54, 215, 255);
    padding: 10px 15px;
  text-decoration: none;
  color: black;
  border-radius: 20px;
  z-index: 10;
  cursor: pointer;
  transition: background-color 0.3s ease;
}
.back:hover {
  background-color: hotpink;
  color: white;
}
.logo{
  position: absolute;
    width: 110px;
    height: auto;
    right: 1%;
    margin-top: 20px;
   
}
h1{
    padding-top: 30px;
    color:rgb(150, 245, 7);
    text-align: center;
    margin-bottom: 45px;
}
.photo{
    margin-top: 11%;
    
}
#ih{
     
    display: flex;
    flex-direction: column;
   justify-content: center;
    position: absolute;
     align-items: flex-start;
    background-color: white;
    filter: brightness(90%);
     border: 2px solid black;
     padding: 140px 245px;
     padding-top: 50px;
     padding-right: 70px;
     padding-left: 60px;
     padding-bottom: 40px;
     top: 23%;
     left: 40%;
     gap: 20px;
}

#searchInput{
    width: 500px;
    margin-bottom:10px

}

#Notes{
     width: 680px;
    height: 340px;
     resize: vertical;   
  padding: 8px;
  font-size: 14px;
}
footer{
        background: #b0b0b0;
        padding-top: 40px;
		
		
    }
    .container{
        width: 1140px;
		height: 120px;
        margin: auto;
        display: flex;
        justify-content: center;
		color: white;
		gap: 400px;
    }
    .footer-content{
        width: 33.3%;
    }
    h3{
        font-size: 28px;
        margin-bottom: 15px;
        text-align: center;
		color: white;
    }
    
	   h2{
		margin-right: 180px;
        font-size: 28px;
        margin-bottom: 15px;
        text-align: center;
		color: white;
    }
    p{
        color:black;
    }
    h3{
        font-size: 28px;
        margin-bottom: 15px;
        text-align: center;
		color: white;
    }
    .contact-content p{
        width:190px;
        margin: auto;
        padding: 7px;
		
    }
    .contact-content ul{
        text-align: center;
    }
 
    .social-icons{
        text-align: center;
        padding: 0;
    }
    .social-icons li{
        display: inline-block;
        text-align: center;
        padding: 5px;
    }
    .social-icons i{
        color: white;
        font-size: 25px;
    }
    a{
        text-decoration: none;
    }
    a:hover{
        color: #f18930;
    }
    .social-icons i:hover{
        color: #f18930;
    }
    .bottom-bar{
        background: #cfffe6;
        text-align: center;
        padding: 4px 0;
        margin-top: 50px;
    }
    .bottom-bar p{
        color: #343434;
        margin: 0;
        font-size: 16px;
        padding: 7px;
    }

footer{
        background: #313131;
        padding-top: 40px;
		
		
    }
    .container{
        width: 1140px;
		height: 120px;
        margin: auto;
        display: flex;
        justify-content: center;
		color: white;
		gap: 400px;
    }
    .footer-content{
        width: 33.3%;
    }
   
	   h5{
		margin-right: 180px;
        font-size: 28px;
        margin-bottom: 15px;
        text-align: center;
		color: white;
    }
    h6{
        font-size: 28px;
        margin-bottom: 15px;
        text-align: center;
		color: white;
    }
    .contact-content p{
        width:190px;
        margin: auto;
        padding: 7px;
		
    }
    .contact-content ul{
        text-align: center;
    }
 
    .social-icons{
        text-align: center;
        padding: 0;
    }
    .social-icons li{
        display: inline-block;
        text-align: center;
        padding: 5px;
    }
    .social-icons i{
        color: white;
        font-size: 25px;
    }
    a{
        text-decoration: none;
    }
    a:hover{
        color: #f18930;
    }
    .social-icons i:hover{
        color: #f18930;
    }
    .bottom-bar{
        background: #cfffe6;
        text-align: center;
        padding: 4px 0;
        margin-top: 60px;
    }
    .bottom-bar p{
        color: #343434;
        margin: 0;
        font-size: 16px;
        padding: 7px;
    }


</style>

<h1><strong>VIEW YOUR APPOINTMENTS</strong></h1>
<div id="photo">
<img src="images/Screenshot_2025-06-03_171743-removebg-preview.png" class="photo">
</div>

<div id="ih">
    <h2><strong>View Your Appointments</strong></h1>
      <form action="viewappointment.php" method="post">
<div class="search-container">
    <label for="PhoneNumber">Phone Number</label>
  <input type="text" id="searchInput" name="PhoneNumber" placeholder="Search appointments...">
  <button onclick="searchAppointments()">Search</button>
</div>
 <div class="form-row">
    
    <textarea id="Notes"name="Notes" placeholder="" readonly><?php echo htmlspecialchars($appointmentDetails); ?></textarea>
  </div>
</div>
</form>
<footer>
        <div class="container">
            <div class="contact">
                <h5>Contact Us</h5>
                <p>Email:Info@Greenlife.com</p>
                <p>Phone:+94725686864</p>
                <p>Address:123 Wellness Lane, Colombo, Sri Lanka</p>
            </div>
            
            <div class="footer-content">
                <h6>Follow Us</h6>
                <ul class="social-icons">
                 <li><a href=""><i class="fab fa-facebook"></i></a></li>
                 <li><a href=""><i class="fab fa-twitter"></i></a></li>
                 <li><a href=""><i class="fab fa-instagram"></i></a></li>
                 <li><a href=""><i class="fab fa-linkedin"></i></a></li>
                </ul>
                </div>
        </div>
        <div class="bottom-bar">
            <p>&copy; 2025 Green Life Wellness Center . All rights reserved</p>
        </div>
    </footer>
    </body>
</html>