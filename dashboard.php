<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboardcss.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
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
        
        <div class="profile-icon">
            <div class="dropdown">
                <img src="default_image.jpg" alt="Profile" class="profile-image">
                <div class="dropdown-content">
                    <a href="account.php">View Profile</a>
                    <a href="logout.php" id="logout" >Logout</a>
                </div>
            </div>
        </div>
        
        <div class="admin-icon">
            <a href="adminlogin.php" class="admin-icon">Admin</a>
        </div>
    </div>
    <div class="intro-text">
        <h1>WELCOME to <br>elevatEd:</h1>
        <p>Your Gateway to Elevated Living and Learning.</p>
    <h2>A Premier Destination for Personal Growth <br>and Success.</h2>    
    <h3>This website is affiliated with Satsanga Pratisthan Nepal.</h3>

</div>
    <!-- Page Content -->
    <div class="slideshow-container">
        <div class="fade">
            <img class="mySlides" src="1.jpg" style="width:100%">
        </div>
        
        <div class="fade">
            <img class="mySlides" src="img2.jpg" style="width:100%">
        </div>
        
        <div class="fade">
            <img class="mySlides" src="img3.jpg" style="width:100%">
        </div>
        <div class="fade">
            <img class="mySlides" src="img4.jpg" style="width:100%">
        </div>
    </div>

    <script>
        // JavaScript for slideshow
        var slideIndex = 0;
        showSlides();

        function showSlides() {
            var i;
            var slides = document.getElementsByClassName("mySlides");
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";  
            }
            slideIndex++;
            if (slideIndex > slides.length) {slideIndex = 1}    
            slides[slideIndex-1].style.display = "block";  
            setTimeout(showSlides, 2000); // Change image every 2 seconds
        }

        // Logout functionality
        document.getElementById("logout").addEventListener("click", function() {
            window.location.href = "home.php";
        });
    </script> 
    <?php include 'footer.php'; ?> 

</body>

</html>
