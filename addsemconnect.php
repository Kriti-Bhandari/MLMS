<?php
    $servername = "localhost"; 
    $username = "root"; 
    $password = ""; 
    $database = "register_db"; 
    
    $conn = mysqli_connect($servername, $username, $password, $database);
    
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
     if(isset($_POST['submit'])) {
        $title=$_POST['title'];
        $price = $_POST['price'];
   
        if(!empty($title) && !empty($price)){

        mysqli_query($conn, "INSERT INTO seminars (title, price) VALUES ('$title','$price')");
                                
        
            }    else {
            echo "title and price is required.";
        }
    }
    ?>