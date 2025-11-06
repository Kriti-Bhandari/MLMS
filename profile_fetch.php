<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
.profile-details {
  margin-top: 20px;
  padding: 20px;
  border: 1px solid black;
  border-radius: 5px;
  background-color: white;
}

.profile-details h3 {
  font-size: 24px;
  margin-bottom: 10px;
}

.profile-details p {
  font-size: 16px;
  margin-bottom: 20px;
}

.profile-details .profilephoto {
  margin-top: 10px;
  text-align: center; 
}

.profile-details .profilephoto img {
  width: 150px; 
  height: 150px; 
  border-radius: 50%;
  border: 1px solid #ddd; 
}
.profile-section {
    margin-top: 25px;
    margin-left: 20px;
    margin-right: 20px;
    width: 45%; 
    border: 1px solid #ccc;
    padding: 20px;
    margin-bottom: 20px;
    background-color: white; 
    box-sizing: border-box; 
}

.updateprofile-container {
            display: none; 
            flex-direction: column; 
        }

    </style>
</head>
<body>
<div class="profile-details">
<?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $database = "register_db";

            $conn = new mysqli($servername, $username, $password, $database);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM profile";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    
                    displayprofile($row);
                }
            } else {
                echo "No profile selected";
            }

            $conn->close();
            ?> 
            
        
    </div>
            <button class="delete-button" name="delete" id="delete">Delete Profile</button>

           

    </div>
</body>
</html>
<?php
function displayprofile($row) {
    echo "<div>";
    if (isset($row["profile"]) && !empty($row["profile"])) {
        echo "<div class='profilephoto'>";
        echo "<img src='" . $row["profile"] . "' alt='" . $row["Name"] . " Image'>";
        echo "</div>";
    }
    echo "<div class='acc'>acc. no.:</div>";
    echo "<p class='acc'>".$row['id']."</p>";
     echo "<h3>". $row["Name"] ."</h3>"; 
    echo "<p>" . $row["bio"] . "</p>";
    echo"<a href='update_profile.php?id=$row[id]& Nm=$row[Name] & bio=$row[bio]'>Update profile</a>";

    

   
    
   
    echo"<br><br>";

}
?>


    