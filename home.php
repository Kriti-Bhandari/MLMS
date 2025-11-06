<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>elevatEd-Home</title>
        <link rel="stylesheet" href="home.css">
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
    </div>
    <div class="text">
        <div class="h1">WELCOME TO ELEVATED!!<br></div>
        <div class="h2">Your journey towards mindfulness starts here.<br>Click on the register button below to start.<br></div>
        <a href="register.php" class="link-button">Register</a>
    </div>

    <script>
       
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
            setTimeout(showSlides, 2000); 
        }

    </script> 
    <?php include 'footer.php'; ?> 
      
</body>
</html>