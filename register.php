
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>elevatEd-Registration </title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #016064;
            overflow: hidden;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .navbar .logo {
            padding: 10px;
            height: 40px;
            width: auto;
           
        }
        

        .navbar .navbar-links {
            margin-left: auto;
            margin-right: 20px;
            align-items: center;
        }

        .navbar a {
            display: inline-block;
           
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

       
        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }
.admin-button {
    display: inline-block;
    padding: 10px 20px;
    background-color: #016064;
    color: white;
    text-decoration: none;
    border-radius: 50%;
    transition: background-color 0.3 ease;
}

.admin-button:hover {
    background-color: #014547;
}

.admin-button i {
    margin-right: 5px; 
}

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
<div class="navbar">

        
            <img src="logo.png" alt="Logo" class="logo">
    </a>

    <div class="navbar-links">
        <a href="home.php">Home</a>
       <a href="login.php">Login</a>
       <a href="register.php">Register</a>
        
    </div>
    <div class="admin-button">
    <a href="adminlogin.php" class="admin-button"><i class="fas fa-user-cog"></i></a>

    </div>
    </div>
<div class="container">
    <div class="row col-md-6 col-md-offset-3">
        <div class="panel panel-primary">
            <div class="panel-heading text-center">
        <h2>Registration</h2>
            </div>
            <div class="panel-body">
                
        <form action="registerconnect.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
                <label for="profile">Upload Photo:</label>
                <input type="file" id="profile" name="profile[]" accept="image/*" required/>

            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" class="form-control" name="username" required/>
            </div>
            
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div><br>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required/>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required/>
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" required/>
            </div>
            
            <div class="form-group">
                <label for="bio">Bio :</label>
                <input type="text" id="bio" name="bio" required/>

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
                <input type="submit" class="btn btn-primary" name="submit"/>
            </div>
</form>
<p>Already have an account?<a href="login.php">Login</a></p>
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
        var password = document.getElementById("password").value;
        var gender = document.getElementById("gender").value;

        var phone = document.getElementById("phone").value;
        var profile=document.getElementById("profile").value;
        var bio=document.getElementById("bio").value;

        var nameRegex = /^[A-Za-z_]+$/;
        var emailRegex = /^[A-Za-z0-9._%+-]+@(gmail|yahoo)\.com$/;
        var passwordRegex = /^(?=.*[A-Za-z])(?=.*\d).{6,}$/;
        var phoneRegex = /^\d{10}$/;

        if (UserName === "" || email === "" || password === "" || gender === "" || phone === "" || profile==="" || bio==="") {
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