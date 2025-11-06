
<?php 
include 'connect.php';
$id= $_GET['id'];
$query="SELECT * FROM register where id='$id' ";
$data = mysqli_query($conn, $query);
$total= mysqli_num_rows($data);
$result=mysqli_fetch_assoc($data);
?>
<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>elevatEd-Registration </title>
  <style>
     .container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
        }
    .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #0056b3;
        }
  </style>  
  </head>
    <body>
<div class="container">
    <div class="row col-md-6 col-md-offset-3">
        <div class="panel panel-primary">
            <div class="panel-heading text-center">
        <h2>Update Profile</h2>
            </div>
            <div class="panel-body">
                
        <form action="profileformconnect.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
                <label for="profile">Upload Photo:</label>
                <input type="file" id="profile" name="profile[]" value="<?php echo htmlspecialchars($result['profile']); ?>" accept="image/*" required/>

            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" value="<?php echo $result['username'];?>"class="form-control" name="username" required/>
            </div>
            
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" value="<?php echo $result['gender'];?>" name="gender" required>   
                <option value="male" <?php 
                if ($result['gender']=='male'){
                    echo "Selected";
                }
                 ?>>Male</option>
                    <option value="female" <?php 
                if ($result['gender']=='female'){
                    echo "Selected";
                }
                 ?>>Female</option>
                    <option value="other">Other</option>
                </select>
            </div><br>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" value="<?php echo $result['email'];?>" name="email" required/>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" value="<?php echo $result['password'];?>" name="password" required/>
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" value="<?php echo $result['phone'];?>" name="phone" required/>
            </div>
            
            <div class="form-group">
                <label for="bio">Bio :</label>
                <input type="text" id="bio" value="<?php echo $result['bio'];?>" name="bio" required/>

            </div>
            <?php
         if(isset($success)){?>
         <div class="alert alert-success">
            <?php echo $success;?>
         </div>
         <?php } ?>
         <?php if(isset($fail)){?>
            <div class="alert alert-danger">
            <?php echo $fail; ?>
            </div>
            <?php } ?>
            <?php if(isset($msz)) { ?>
                <div class="alert alert-danger">
                    <?php echo $msz;?>
                </div>
                    <?php } ?>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" name="update" value="Update"/>
            </div>
</form>
            </div>
        </div>
    </div>
        </div>
        <div class="panel-footer text-right">
            <small>&copy; Satsanga Pratisthan Nepal</small>
        </div>
    </div>
    <script>
       
    function validateForm() {
        var UserName = document.getElementById("username").value;
        var email = document.getElementById("email").value;
        var gender = document.getElementById("gender").value;
        var password = document.getElementById("password").value;
        var phone = document.getElementById("phone").value;
        var profile=document.getElementById("profile").value;
        var bio=document.getElementById("bio").value;

        var nameRegex = /^[A-Za-z_]+$/;
        var emailRegex = /^[A-Za-z0-9._%+-]+@(gmail|yahoo)\.com$/;
        var passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/;
        var phoneRegex = /^\d{10}$/;

        if (UserName === "" || email === "" || gender ==="" || password === "" || phone === "" || profile==="" || bio==="") {
        alert("All fields are required");
        return false;
    }

        if (!nameRegex.test(UserName)) {
            alert("User name must contain only alphabets and underscores.");
            return false;
        }
    if (UserName.trim() === "") {
        alert("Please enter a username.");
        return false;
    }
    

        if (!emailRegex.test(email)) {
            alert("Email must be a valid Gmail or Yahoo address");
            return false;
        }

        if (!passwordRegex.test(password)) {
            alert("Password must be at least 6 characters long and contain alphabets and numbers");
            return false;
        }

        if (!phoneRegex.test(phone)) {
            alert("Phone number must be 10 digits long and contain only numbers");
            return false;
        }

        return true;
    }


        </script>
</body>
</html>
<?php
if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = $_POST['password']; 
    $phone = $_POST['phone'];
    $bio = $_POST['bio'];

   
    if (!empty($password)) {
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    } else {
        
        $hashedPassword = $result['password'];
    }

    $image_names = $_FILES['profile']['name'];
    $image_tmp_names = $_FILES['profile']['tmp_name'];
    $image_folder = 'upload1';

    $query = "UPDATE register SET username='$username', gender='$gender', email='$email', password='$hashedPassword', phone='$phone', bio='$bio' WHERE id='$id'";

    $data = mysqli_query($conn, $query);
    $profile_id = mysqli_insert_id($conn);
    if ($data) {
        
        foreach ($image_names as $key => $image_name) {
            $image_temp = $image_tmp_names[$key];
            $image_target = $image_folder . $image_name;
            if (move_uploaded_file($image_temp, $image_target)) {
                mysqli_query($conn, "UPDATE register SET profile = '$image_target' WHERE id = $id");
            } else {
                echo "Error uploading image: $image_name<br>";
            }
        }
        $success = "Record Updated.";
    } else {
        $fail = 'Update Failed.';
    }
}
?>