<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        body {
            margin: 0;
            /* Adjust according to footer height */
            padding-bottom: 0px; /* Adjust according to footer height */
        }

        footer {
            background-color: #333;
            color: #fff;
            padding: 20px 0;
            text-align: center;
            width: 100%;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-container p {
            margin: 0;
        }

        .footer-container ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-container ul li {
            display: inline-block;
            margin-right: 20px;
        }

        .footer-container ul li:last-child {
            margin-right: 0;
        }

        .footer-container ul li a {
            color: #fff;
            text-decoration: none;
        }

        .footer-container ul li a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Your page content goes here -->
    <div style="min-height: 100vh;">
        <!-- Your page content -->
    </div>

    <footer>
        <div class="footer-container">
            <p>&copy; <?php echo date("Y"); ?> Satsanga Pratisthan Nepal</p>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>
    </footer>
</body>
</html>
