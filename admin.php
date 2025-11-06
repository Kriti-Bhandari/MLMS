<?php include 'adminnavbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>elevatEd- Admin</title>
    <style>
        .body{
            margin: 0;
            background-color: black;
        }
     .center-container{
            margin : 0;
            text-align: center;
            width: 100%;
        }   
        .button {
  display: inline-block;
  padding: 15px 25px;
  margin-top: 10px;
  font-size: 16px;
  color: white;
  background-color: #016064;
  border: none;
  border-radius: 10px;
  text-decoration: none;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease-in-out;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.button:hover {
  background-color: #21a5b7;
  color: white;
  box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
  transform: translateY(-2px);
}

.button:active {
  background-color: #21a5b7;
  color: white;
  box-shadow: 0 3px 5px rgba(0, 0, 0, 0.2);
  transform: translateY(1px);
}


       </style>
</head>
<body>
    <div class="center-container">
    <div class="button">
    <a href="adminevent.php" value="btn btn-primary" type="button" class="button">Add new Event</a><br>
    <a href="transactions.php" value="btn btn-primary" type="button" class="button">Transactions</a><br>
    <a href="Registrations.php" value="btn btn-primary" type="button" class="button">Registrations</a><br>
    <a href="addseminars.php" value="btn btn-primary" type="button" class="button">Add new seminars/webinars</a>




    </div>
    
    </div>
</body>
</html>