<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f9f9f9;
        }

        .events-container {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            gap: 20px; /* Add spacing between sections */
        }

        .section {
            flex: 1; /* Allow both sections to take equal width */
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f1f1f1;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        .section-heading {
            font-size: 24px;
            margin-bottom: 10px;
            text-align: center;
            color: #333;
        }

        .small-line {
            width: 50%;
            height: 2px;
            background-color: black;
            margin: 0 auto 20px;
        }
        .long-line {
            width: 100%;
            height: 3px;
            background-color: black;
            margin: 0 auto 20px;
        }

        .media-box {
            border: 1px solid #ccc;
            margin-top: 10px;
            padding: 10px;
            background-color: white;
            text-align: center;
        }

        .media-box img, 
        .media-box video {
            max-width: 100%;
            height: auto;
        }

        .event-item {
            margin-bottom: 20px;
        }

        .event-item h3 {
            margin: 10px 0;
        }

        .event-item p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="events-container">
        
        <div class="section">
            <h2 class="section-heading">Past Events</h2>
            <div class="small-line"></div>
            <div class="long-line"></div>


            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $database = "register_db";

            $conn = new mysqli($servername, $username, $password, $database);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql_past = "SELECT * FROM events WHERE status = 'past'";
            $result_past = $conn->query($sql_past);

            if ($result_past->num_rows > 0) {
                while ($row = $result_past->fetch_assoc()) {
                    displayEvent($row);
                    echo "<div class='long-line'>";
    
   
    echo "</div><br><br>";
                }
            } else {
                echo "<p>No past events found</p>";
            }
            ?>
           
        </div>

        <div class="section">
            <h2 class="section-heading">Upcoming Events</h2>
            <div class="small-line"></div><br><br>
            <div class="long-line"></div>



            <?php
            $sql_upcoming = "SELECT * FROM events WHERE status = 'upcoming'";
            $result_upcoming = $conn->query($sql_upcoming);
            

            if ($result_upcoming->num_rows > 0) {
                while ($row = $result_upcoming->fetch_assoc()) {
                    displayEvent($row);
                    $id= $row['id'];
                    echo "<button onclick=\"window.location.href='registersession.php?event_id=$id';\" style='padding: 10px 20px; background-color: #016064; color: white; border: none; border-radius: 5px; cursor: pointer;'>Register</button><br><br>";
                    echo "<div class='long-line'>";
                    echo "<br><br>";
                    echo "</div><br><br>";


                }
            } else {
                echo "<p>No upcoming events found</p>";
            }

            $conn->close();
            ?>
            

        </div> 
    </div> 
</body>
</html>

<?php
function displayEvent($row) {
    echo "<div class='event-item'>";

    echo "<p><strong>Date:</strong> " . $row["date"] . "</p>";
    echo "<h3>" . $row["title"] . "</h3>";
    echo "<p>" . $row["description"] . "</p>";
    
    if (!empty($row["images"])) {
        echo "<div class='media-box'>";
        echo "<img src='" . $row["images"] . "' alt='" . $row["title"] . " Image'>";
        echo "</div>";
    }
    if (!empty($row["videos"])) {
        echo "<div class='media-box'>";
        echo "<video controls>";
        echo "<source src='" . $row["videos"] . "' type='video/mp4'>";
        echo "Your browser does not support the video tag.";
        echo "</video>";
        echo "</div>";
        echo"<br><br>";
    }
    
    echo "</div>";
}
?>
