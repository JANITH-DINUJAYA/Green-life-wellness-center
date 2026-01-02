<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $FullName = trim($_POST['FullName']);
    $PhoneNumber = trim($_POST['PhoneNumber']);
    $ServiceType = trim($_POST['ServiceType']);
    $AppointmentDate = trim($_POST['AppointmentDate']);
    $Time = trim($_POST['Time']);
    $Notes = trim($_POST['Notes']);

    
    if (empty($FullName) || empty($PhoneNumber) || empty($ServiceType)|| empty($AppointmentDate)|| empty($Time)|| empty($Notes)) {
        echo "Please fill in all fields.";
        exit;
    }

if (!preg_match("/^\+?[0-9\s\-()]{7,20}$/", $PhoneNumber)) {
    echo "Invalid phone number format.";
    exit;
}
    
    $conn = new mysqli("localhost", "root", "", "greenlife_wellness_center");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

   
    $stmt = $conn->prepare("INSERT INTO bookappointment (FullName, PhoneNumber, ServiceType, AppointmentDate, Time, Notes) VALUES (?, ?, ?,?,?,?)");
    $stmt->bind_param("ssssss", $FullName, $PhoneNumber, $ServiceType, $AppointmentDate, $Time, $Notes);

    if ($stmt->execute()) {
        echo "Appointment Booked!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>