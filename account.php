<?php include 'navbar.php';
 

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>elevatEd- Account</title>
  <style>
     body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .content {
            display: flex;
            flex-direction: column;
            width: fit-content;
            margin-left: 20px;
            align-items: left;
            padding: 20px;
        }
     #form-container {
            display: none;
            width: 400px;
            padding: 30px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            margin-top: 20px;
            box-sizing: ;
        }
        #form-container input {
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        #form-container button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        #login-btn {
          padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            background-color: #016064;
            color: white;
            border-radius: 5px;
        }
        .h3{
          font-size: 15px;
        }
        .btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #016064;
     
}
        

  </style>
</head>
<body>
  <div class="content">
  <div class="form-container">
  <h3 class="h3">Please log in again to access your account details.</h3>
<form method="post" action="">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Login" id="login-btn" name="submit" required>
    </form>
    </div>
    </div>
    <div id="profile-container">
        <?php include 'profileformconnect.php'; ?>
    </div>
    <a class="btn" href="goals.php">Set Your Goals</a>
<script>
   function validateForm() {
        var UserName = document.getElementById("username").value;
        var email = document.getElementById("email").value;
        var password = document.getElementById("password").value;

      

        var nameRegex = /^[A-Za-z_]+$/;
        var emailRegex = /^[A-Za-z0-9._%+-]+@(gmail|yahoo)\.com$/;
        var passwordRegex = /^(?=.*[A-Za-z])(?=.*\d).{6,}$/;

        if (UserName === "" || email === "" || password === "" )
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
</script>
</body>
</html>