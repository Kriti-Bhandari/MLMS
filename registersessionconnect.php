<?php
session_start();

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "register_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if(isset($_POST["register"])){
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$title = $_POST['title'];
$location = $_POST['location'];
$type = $_POST['type'];
$referral = $_POST['referral'];
$terms = $_POST['terms'];

$_SESSION['name'] = $name;
    $_SESSION['email'] = $email;


$sql = "INSERT INTO registersession(name, email, phone, title, location, type, referral, terms )
        VALUES ('$name', '$email', '$phone', '$title', '$location', '$type', '$referral', '$terms')";

if ($conn->query($sql) === TRUE) {
    echo "Registration successful";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
}

