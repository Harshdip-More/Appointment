<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$date = $_POST['date'];
$time = $_POST['time'];
$message = $_POST['message'];

$sql = "INSERT INTO appointment (name, email, date, time, message) 
        VALUES ('$name', '$email', '$date', '$time', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Appointment booked successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
