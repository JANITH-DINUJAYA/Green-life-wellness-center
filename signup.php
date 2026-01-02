<?php

$username = '';
$accounttype = '';
$errorMessage = '';
$successMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirmpassword = trim($_POST['confirmpassword']);
    $accounttype = trim($_POST['accounttype']);

   
    if (empty($username) || empty($password) || empty($confirmpassword) || empty($accounttype)) {
        $errorMessage = "Please fill in all fields.";
    } elseif ($accounttype === "Choose An Option") { 
        $errorMessage = "Please select a valid Account Type.";
    }
    
    elseif ($password !== $confirmpassword) {
        $errorMessage = "Passwords do not match.";
    } else {
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $conn = new mysqli("localhost", "root", "", "greenlife_wellness_center");

        if ($conn->connect_error) {
            $errorMessage = "Connection failed: " . $conn->connect_error;
        } else {
         
            $stmt = $conn->prepare("INSERT INTO signup (username, password, accounttype) VALUES (?, ?, ?)");
           
            if ($stmt === false) {
                $errorMessage = "Error preparing statement: " . $conn->error;
            } else {
                $stmt->bind_param("sss", $username, $hashedPassword, $accounttype);

                if ($stmt->execute()) {
                    $successMessage = "Sign Up Successful!";
                    
                    $username = '';
                    $accounttype = 'Choose An Option'; 
                } else {
                   
                    if ($conn->errno == 1062) { 
                        $errorMessage = "Username already exists. Please choose a different username.";
                    } else {
                        $errorMessage = "Error during sign up: " . $stmt->error;
                    }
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
    <title>Green Life Registration</title>
    <link rel="stylesheet" href="signup.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'poppins', sans-serif;
        }

        body {
            background: white;
            color: black;
            margin: 0;
        }

        #header {
            background-image: url(images/Gym-background.jpg);
            background-size: cover;
            background-position: center;
            height: 100vh;
            filter: brightness(60%);
        }

        .back {
            position: absolute;
            top: 20px;
            left: 10px;
            background-color: rgb(54, 215, 255);
            color: black;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 20px;
            z-index: 10;
        }
        .back:hover{
            background-color:rgb(54, 215, 255);
            color:black;
        }

        #Reg {
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: absolute;
            align-items: center;
            top: 2%;
            left: 65%;
            border: 2px solid black;
            padding: 160px 125px;
            padding-right: 35px;
            padding-left: 0px;
            margin-top: 50px;
            padding-top: 60px;
            padding-bottom: 65px;
        }

        .logo {
            width: 120px;
            height: auto;
            margin-bottom: 20px;
            margin-left: 50px;
        }

        .username input,
        .password input,
        .Confirm-Password input {
            width: 350px;
            height: 35px;
            margin-top: 15px;
            margin-left: 80px;
            font-size: 16px;
        }

        label {
            margin-top: 10px;
            margin-left: 80px;
            color: white; 
        }

        .type {
            width: 350px;
            height: 35px;
            margin-top: 10px;
            margin-left: 80px;
            margin-bottom: 15px;
        }

        .register {
            position: absolute;
            bottom: 2%;
            left: 40%;
            text-decoration: none;
            background-color: rgb(54, 215, 255);
            z-index: 10;
            font-weight:bold;
            padding: 11px 17px;
            border-radius: 20px;
        }
        .register:hover{
            background-color:#0056b3;
            color:
        }
        .message {
            margin-top: 10px;
            text-align: center;
            font-weight: bold;
            color: red; 
        }
        .message.success {
            color: green;
        }
    </style>
</head>
<body>
    <a href="index.html" class="back">Back</a>

    <div id="header"></div>
    <div id="Reg">
        <img src="images/Green_and_White_Plants_Organic_Logo__2_-removebg-preview.png" class="logo">
        <form action="signup.php" method="post">
            <label for="username">Username</label>
            <div class="username"><input type="text" name="username" placeholder="username...." value="<?php echo htmlspecialchars($username); ?>"></div>

            <label for="password">Password</label>
            <div class="password"><input type="password" name="password" placeholder="Password...."></div> <label for="Confirm-Password">Confirm Password</label>
            <div class="Confirm-Password"><input type="password" name="confirmpassword" placeholder="Confirm Password...."></div> <label for="type">Account Type</label>
            <select class="type" name="accounttype">
                <option value="Choose An Option" <?php if($accounttype === 'Choose An Option') echo 'selected'; ?>>Choose An Option</option>
                <option value="Client" <?php if($accounttype === 'Client') echo 'selected'; ?>>Client</option>
                <option value="Therapist" <?php if($accounttype === 'Therapist') echo 'selected'; ?>>Therapist</option>
                <option value="Admin" <?php if($accounttype === 'Admin') echo 'selected'; ?>>Admin</option>
            </select>

            <button type="submit" class="register">Sign Up</button>
        </form>

        <?php
        if (!empty($errorMessage)) {
            echo '<p class="message">' . htmlspecialchars($errorMessage) . '</p>';
        } elseif (!empty($successMessage)) {
            echo '<p class="message success">' . htmlspecialchars($successMessage) . '</p>';
        }
        ?>
    </div>
</body>
</html>