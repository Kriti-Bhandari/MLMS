<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

.profile-details {
  margin-top: 20px;
  padding: 20px;
  width: max-content;
  top:20%;
  left: 50%;
  transform: translateX(-50%);
  border: 1px solid black;
  border-radius: 5px;
  background-color: white;
  position: absolute;
}
.profile-details h3 {
  font-size: 17px;
  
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
.btn{
          padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            background-color: #016064;
            color: white;
            border-radius: 5px;
}
.Ses-details{
    margin-top: 20px;
  padding: 20px;
  width: 400px;
  top:20%;
  left: 80%;
  transform: translateX(-50%);
  border: 1px solid black;
  border-radius: 5px;
  background-color: white;
  position: absolute;
}
.goal-details{
    margin-top: 20px;
  padding: 20px;
  width: 400px;
  top:85%;
  left: 30%;
  transform: translateX(-50%);
  border: 1px solid black;
  border-radius: 5px;
  background-color: white;
  position: absolute;
}
.small-line {
    width: 200px;
    height: 2px; 
    background-color: black; 
}

    </style>
</head>
<body>
    
<?php include 'connect.php'; ?>
<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {
$submitted_username = $_POST['username'];
$submitted_password = $_POST['password'];
$submitted_email=$_POST['email'];

$sql = "SELECT * FROM register WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $submitted_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($submitted_password, $user['password'])) {
        $username = $user['username'];
        $bio = $user['bio'];
        $gender = $user['gender'];
        $email = $user['email'];
        $password = $user['password']; 
        $phone = $user['phone'];
        
        if (isset($user["profile"]) && !empty($user["profile"])) {
            echo "<div class='profile-details'>";
            echo "<div class='profilephoto'>";
            echo "<img src='" . $user["profile"] . "' alt='" . $user["username"] . " Image'>";
            echo "</div>";
        }
        echo "<h3>Username: " . $username . "</h3><br>";
        echo "<p>Bio: " . $bio . "</p><br>";
              
        echo"<a href='delete_profile.php?id=$user[id]' value='Delete' class='btn'>Delete profile</a>";
        echo "</div>";
    }

        
        $query_reg = "SELECT * FROM registersession WHERE name='$submitted_username'";
        $result_reg = mysqli_query($conn, $query_reg);
        if(mysqli_num_rows($result_reg) > 0) {
            $row = mysqli_fetch_assoc($result_reg);
            if ($submitted_username==$row['name']) {
                $phone=$row['phone'];
                $email=$row['email'];
                $date=$row['datetime'];
                $title=$row['title'];
                $location=$row['location'];
                $type=$row['type'];
                $referral=$row['referral'];
                $terms=$row['terms'];
                
                echo "<div class='Ses-details'>";
                echo "<h3>Session Registrations:</h3> ";
                echo "<div class='small-line'></div>";
                
                echo "<p>Date: " . $date. "</p><br>";
                echo "<p>Title: " . $title. "</p><br>";
                echo "<p>Type: " . $type. "</p><br>";
                echo "<p>location:" . $location. "</p><br>";
                echo "<div class='small-line'></div><br>";
                echo"<a href='delete-reg.php?id=$row[id]' value='Delete' class='btn'>Delete Registration</a><br>";
                echo"<a href='update_reg.php?id=$row[id]& name=$row[name] & phone=$row[phone] & email=$row[email] & title=$row[title] & date=$row[datetime] & location=$row[location] & type=$row[type] & referral=$row[referral] & terms=$row[terms]' class='btn'>Update Registration Details</a>";

                echo "</div>";



    } else {
        echo "Invalid password for session registration.";
    }

} else {
    echo "No user found with that username in Session Registration.";
}
$qry = "SELECT * FROM goal WHERE email='$submitted_email'";
        $res = mysqli_query($conn, $qry);
        if(mysqli_num_rows($res) > 0) {
            $r = mysqli_fetch_assoc($res);
            if ($submitted_email==$r['email']) {
                $email=$r['email'];
                $des=$r['description'];
                $obj=$r['objectives'];
                $date=$r['deadline'];
                $ref=$r['reflection'];
                $adj=$r['adjustment'];
                
                echo "<div class='goal-details'>";
                echo "<h3> Your Goals:</h3> ";
                echo "<div class='small-line'></div>";
                
                echo "<p>Description: " . $des. "</p><br>";
                echo "<p>Objectives: " . $obj. "</p><br>";
                echo "<p>Deadline: " . $date. "</p><br>";
                echo "<p>Reflection:" . $ref. "</p><br>";
                echo "<div class='small-line'></div><br>";
                echo"<a href='delete-goal.php?id=$r[id]' value='Delete' class='btn'>Delete Goal</a>";

                echo "</div>";

            } else {
                echo "Invalid email or password.";
            }
        
        } else {
            echo "No goals found for this user .";
        }


$stmt->close();
$conn->close();
}
}
?>

</body>
</html>

