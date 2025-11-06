<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    
<?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $database = "register_db";

            $conn = new mysqli($servername, $username, $password, $database);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM interactions";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    
                    displaypost($row);
                }
            } else {
                echo "No feedbacks made.";
            }

            $conn->close();
            ?> 
            
        
    </div>

        

<?php
function displaypost($row) {
    echo "<div>";
    if (isset($row["post"]) && !empty($row["post"])) {
       
    }
     echo "<h3>". $row["user_name"] ."</h3>"; 
    echo "<p>" . $row["post"] . "</p>";

    

   
    
   
    echo"<br><br>";

}
?>
</body>
</html>