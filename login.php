
<?php include 'loginconnect.php';?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>elevatEd-Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        <style>
        /* Basic styling for the navigation bar */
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
        /* CSS for the admin button and icon */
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
    margin-right: 5px; /* Adjust the spacing between the icon and text */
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
    <a href="home.php">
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
    
    <form action="loginconnect.php" method="post">
    <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading text-center">
                <h2>Login</h2>
                <?php
        if ($showError) {
            echo '<div class="alert alert-danger">' . $showError . '</div>';
        }
        ?>
            </div>
            <div class="panel-body">
                <form action="loginconnect.php" method="POST">
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required/>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required/>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Login"/>
                    </div>
                </form>
                <p>Don't have an account? <a href="register.php">Register here</a></p>

            </div>
        </div>
    </div>
    </form>
</body>

</html>