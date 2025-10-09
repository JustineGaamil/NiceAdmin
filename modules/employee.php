<?php

include('database/db_connection.php');

$first_name = $conn->real_escape_string($_POST['first_name']);
$last_name = $conn->real_escape_string($_POST['last_name']);
$birth_date= $conn->real_escape_string($_POST['birth_date']);
$phone = $conn->real_escape_string($_POST['phone']);
$email = $conn->real_escape_string($_POST['email']);
$address = $conn->real_escape_string($_POST['address']);

$sql = "INSERT INTO `employee_form`(`Id`, `first_name`, `last_name`,`birth_date`,`phone`, `email`, `address`) VALUES(null,'$first_name','$last_name','$birth_date','$phone','$email','$address')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../forms-elements.php"); 
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>