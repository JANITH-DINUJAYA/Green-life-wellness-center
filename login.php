<?php
session_start();


$username = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        echo "Please enter both username and password.";
        exit;
    }

    
    $conn = new mysqli("localhost", "root", "", "greenlife_wellness_center");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
   
    $stmt = $conn->prepare("SELECT username, password, accounttype FROM signup WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {
    $stmt->bind_result($dbusername, $hashedPassword, $accounttype);
    $stmt->fetch();

 
    echo "Entered: $password<br>";
    echo "From DB: $hashedPassword<br>";

    if (password_verify($password, $hashedPassword)) {
        $_SESSION['username'] = $dbusername;
 
        $_SESSION['accounttype'] = $accounttype;

        if ($accounttype === 'Client') {
    header("Location: index.html");
} elseif ($accounttype === 'Admin') {
    header("Location: /Green_Life/admin/panel.php");
} elseif ($accounttype === 'Therapist') {
    header("Location: /Green_Life/therapist/therapistindex.php");
} else {
    echo "Unknown account type.";
    exit;
}
exit;

    } else {
        echo "Incorrect password.";
    }
} else {
    echo "User not found.";
}


    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>