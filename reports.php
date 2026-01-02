<?php

$conn = new mysqli("localhost", "root", "", "greenlife_wellness_center");


$username =isset($_POST['username']) ? $_POST['username']: '';


$username = $conn->real_escape_string($username);


$sql = "SELECT * FROM reports WHERE username = '$username'";
$result = $conn->query($sql);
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
    background-color: rgb(54, 215, 255);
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

}

#Notes{
     width: 680px;
    height: 340px;
     resize: vertical;   
  padding: 8px;
  font-size: 14px;
}
footer{
        background:#313131;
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
    h3{
        font-size: 28px;
        margin-bottom: 15px;
        text-align: center;
		color: white;
    }
    p{
        color:black;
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

<h1><strong>VIEW YOUR REPORTS: <?php echo htmlspecialchars($username); ?></strong></h1>

<div id="photo">
<img src="images/Screenshot_2025-06-03_171743-removebg-preview.png" class="photo">
</div>

<div id="ih">
  <h2><strong>View Your Reports</strong></h2>
<form method="POST" action="">
    <label for="username"><strong>Enter Your Username:</strong></label>
    <input type="text" name="username" id="searchInput" placeholder="Enter your username" required value="<?php echo htmlspecialchars($username); ?>" />
    <br><br>
    <input type="submit" value="Search Reports" class="btn btn-primary" /><br>
    <br>
     <?php
  if ($result->num_rows > 0) {
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
    $filename = basename($row['filepath']);  

    echo "<li>";
   
    echo "<a href='/Green_Life/admin/uploads/" . $filename . "' target='_blank'>View PDF</a> | ";

    
    echo "<a href='/Green_Life/therapist/uploads/" . $filename . "' target='_blank'>View PDF</a>";
    echo "</li>";
}

    echo "</ul>";
  } else {
    echo "No reports found for this user.";
  }

  $conn->close();
  ?>
</form>


</div>


 
<footer>
        <div class="container">
            <div class="contact">
                <h2>Contact Us</h2>
                <p>Email:Info@Greenlife.com</p>
                <p>Phone:+94725686864</p>
                <p>Address:123 Wellness Lane, Colombo, Sri Lanka</p>
            </div>
            
            <div class="footer-content">
                <h3>Follow Us</h3>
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