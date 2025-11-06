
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
            justify-content: space-between;
            padding:20px;
            overflow: hidden;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .navbar .logo {
            width: 270px;
            background-color:  #016064;
        }

        .navbar .navbar-links {
            margin-left: 20px;
            justify-content: center;
            align-items: center;
            float: left;
            display: flex;
            padding: 10px;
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
            margin-right: 30px;
            display: inline-block;
        }

        .profile-icon img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: burlywood;
            min-width: 160px;
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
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

        
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="dashboard.php">
            <img src="logo.png" alt="Logo" class="logo">
        </a>

       

        
    </div>

</body>

</html>
