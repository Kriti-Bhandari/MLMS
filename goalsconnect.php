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
if(isset($_POST["Save"])){
$email = $_POST['email'];
$des = $_POST['description'];
$obj = $_POST['objectives'];
$date = $_POST['deadline'];
$ref= $_POST['reflection'];
$adj = $_POST['adjustment'];



$sql = "INSERT INTO goal( email, description, objectives, deadline, reflection, adjustment)
        VALUES ( '$email', '$des', '$obj', '$date', '$ref', '$adj')";
if ($conn->query($sql) === TRUE) {
    echo " Congratulations on setting your Goals!!! We wish you the absolute best.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
}