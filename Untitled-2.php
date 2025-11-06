<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <style>
        .body{
            background-color: #000000;
        }
        .events-container {
            display: flex;
            justify-content: space-between;
        }
        
        /* Style for the individual event sections */
        .events-section {
            margin-top: 25px;
            width: 45%; /* Adjust width as needed */
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
        }

        /* Style for the heading of each section */
        .section-heading {
            font-size: 24px;
            margin-bottom: 10px;
        }

        /* Style for individual events */
        .event {
            margin-bottom: 10px;
        }
        
        /* Style for the media box */
        .media-box {
            border: 1px solid #ccc;
            margin-top: 10px;
            padding: 10px;
        }

        /* Style for images inside the media box */
        .media-box img {
            max-width: 100%;
            height: auto;
        }

        /* Style for videos inside the media box */
        .media-box video {
            max-width: 100%;
            height: auto;
        }

        /* Style for past events section */
        .past-events-section {
            float: left;
        }

        /* Style for upcoming events section */
        .upcoming-events-section {
            float: right;
        }
    </style>
</head>
<body>
<div class="events-container">
<!-- Past Events Section -->
<div class="events-section past-events-section">
    <h2 class="section-heading">Past Events</h2>
    <?php
    // Database connection settings
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "register_db";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // SQL query to retrieve past events
    $sql_past = "SELECT * FROM events WHERE status = 'past'";
    $result_past = $conn->query($sql_past);

    // Check if there are any past events
    if ($result_past->num_rows > 0) {
        // Output data of each past event
        while($row = $result_past->fetch_assoc()) {
            // Call a function to display the event
            displayEvent($row);
        }
    } else {
        echo "No past events found";
    }

    // Close the database connection
    $conn->close();
    ?>
</div>

<!-- Upcoming Events Section -->
<div class="events-section upcoming-events-section">
    <h2 class="section-heading">Upcoming Events</h2>
    <?php
    // Create connection (you can reuse the existing connection)
    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // SQL query to retrieve upcoming events
    $sql_upcoming = "SELECT * FROM events WHERE status = 'upcoming'";
    $result_upcoming = $conn->query($sql_upcoming);

    // Check if there are any upcoming events
    if ($result_upcoming->num_rows > 0) {
        // Output data of each upcoming event
        while($row = $result_upcoming->fetch_assoc()) {
            // Call a function to display the event
            displayEvent($row);
        }
    } else {
        echo "No upcoming events found";
    }

    // Close the database connection
    $conn->close();
    ?>
</div>
</div>
<?php
    // Function to display event details
    function displayEvent($row) {
        
    ?>
        <div class="event">
            <h3><?php echo $row["title"]; ?></h3>
            <p><?php echo $row["description"]; ?></p>
            <?php if (!empty($row["images"])): ?>
                <div class="media-box">
                    <img src="<?php echo $row["images"]; ?>" alt="<?php echo $row["title"]; ?> Image">
                </div>
            <?php endif; ?>
            <?php if (!empty($row["videos"])): ?>
                <div class="media-box">
                    <video controls>
                        <source src="<?php echo $row["videos"]; ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            <?php endif; ?>
        </div>
    <?php
    }
    ?>

</body>
</html>
