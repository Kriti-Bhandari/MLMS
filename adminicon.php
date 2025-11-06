<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <style>
        /* Basic styling for the navigation bar */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #016064;
            padding:10px 20px;
            overflow: hidden;
            display: flex;
            align-items: center;
            width: 100%;
            justify-content: center;
        }

        .navbar .logo {
            padding: 10px;
            height: 40px;
            width: auto;
        }

        .navbar .navbar-links {
            margin-left: auto;
            margin-right: auto;
            display: inline-block;
        }

        .navbar a {
            display: inline-block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        .profile-icon {
            margin-left: auto;
            display: inline-block;
            color: #ddd;
        }

        .profile-icon img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: burlywood;
            min-width: 160px;
            box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            display: block;
            color: black;
            padding: 12px 16px;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background-color: #ddd;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }

        /* CSS for the admin button and icon */
        .admin-icon {
            display: inline-block;
            margin-left: auto;
            margin-right: 20px;        
        }

        .fade {
            -webkit-animation-name: fade;
            -webkit-animation-duration: 2s;
            animation-name: fade;
            animation-duration: 2s;
        }

        @-webkit-keyframes fade {
            from {opacity: .4}
            to {opacity: 1}
        }

        @keyframes fade {
            from {opacity: .4}
            to {opacity: 1}
        }

        .slideshow-container {
            position: relative;
            width: 100%;
            max-width: 1000px;
            margin: auto;
        }

        .mySlides {
            display: none;
        }
        
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="dashboard.php">
            <img src="logo.png" alt="Logo" class="logo">
        </a>

        <div class="navbar-links">
            <a href="dashboard.php">Home</a>
            <a href="events.php">Events</a>

            <!-- Dropdown for Register -->
           
                <a href="registersession.php" class="dropbtn">Register</a>
               
           
            <a href="account.php">Account</a>
            <a href="interactions.php">Interactions</a>
            <a href="speaker.php">Speaker's Corner</a>
        </div>
        <div class="admin-icon">
            <a href="admin.php" class="admin-icon">Admin</a>
        </div>

        
    </div>

</body>

</html>
