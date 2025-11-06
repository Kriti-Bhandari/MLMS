<?php include 'navbar.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>elevatEd- Event Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }
        form {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="datetime-local"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"]{
            width: 100%;
            padding: 10px;
            background-color: #016064;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background-color: #014d4f;
        }
        .text h1{
            font-size: 15px;
            text-align: center;
        }
        select, p {
            margin: 10px 0;
        }
        .link-button {
            background-color: #016064;
            border: 1px solid rgb(9, 90, 104);
            color: #ddd;
            text-decoration: none;
            padding: 8px 16px;
            cursor: pointer;
            font: inherit;
            outline: none;
            transition: background-color 0.3s, color 0.3s;
            display: inline-block;
            border-radius: 4px;
            margin-left: 20px;
        }

        .link-button:hover {
            text-decoration: none;
        }

    </style>
</head>
<body>
<div class="text">
    <h1>Fill the form below to register for a session.</h1></div>
    <form method="post" action="registersessionconnect.php">
    <h2>Event Registration</h2>
        
        <h3>Basic Info:</h3>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="phone">Phone:</label>
        <input type="tel" id="phone" name="phone" required>
        
        <h3>Event Details:</h3>
        
        <select id="seminar-dropdown" onchange="displayPrice()">
        <option value="" data-price="">-- Select Seminar --</option>
        <?php
        // Database connection
        $conn = new mysqli("localhost", "root", "", "register_db");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $result = $conn->query("SELECT id, title, price FROM seminars");

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['id']}' data-price='{$row['price']}'>{$row['title']}</option>";
            }
        } else {
            echo "<option disabled>No seminars available</option>";
        }

        $conn->close();
        ?>
    </select>
    <p id="price-display"></p>
    <input type="hidden" id="price" name="price">
        <input type="hidden" id="id" name="id">

        <a href="ereg.php" class="link-button">Pay with Esewa</a>
        
        <label for="location">Location(Your desired location for the event. Format: 'District,City'):</label>
        <input type="text" id="location" name="location" required>
        
        <h3>Registration Type:</h3>
        <label for="type">Select Type:</label>
        <select id="type" name="type" required>
            <option value="webinar">Webinar</option>
            <option value="seminar">Seminar</option>
            <option value="workshop">Workshop</option>
        </select>
        
        <h3>Attendee Info:</h3>
        <label for="referral">How did you hear about us?</label>
        <textarea id="referral" name="referral" rows="4" required></textarea>
        
        <h3>Terms and Conditions:</h3>
        <label for="terms">
            <input type="checkbox" id="terms" name="terms" required>
            I agree to the Terms and Conditions.
        </label>
        
        <h3>Best Wishes,SPN.</h3>
        
        <input type="submit" name="register" value="Register">
    </form>
    <script>
        function displayPrice() {
            const dropdown = document.getElementById('seminar-dropdown');
            const price = dropdown.options[dropdown.selectedIndex].getAttribute('data-price');
            const priceDisplay = document.getElementById('price-display');

            priceDisplay.textContent = price ? `Price: Rs.${price}` : '';
        }
    </script>
</body>
</html>
