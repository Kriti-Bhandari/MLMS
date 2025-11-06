<?php include 'addsemconnect.php';  ?>
<?php include 'navbar.php';  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    .center-container{
            margin : 0;
            text-align: center;
            width: 100%;
        }   
        .button {
  display: inline-block;
  padding: 15px 25px;
  margin-top: 30px;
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
<form method="post" action="esewaindex.php" class="button">
<?php
        // Database connection
        $conn = new mysqli("localhost", "root", "", "register_db");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $result = $conn->query("SELECT id, title, price FROM seminars");

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $p=$row['price'];
                $t=$row['title'];
                $p_id=$row['id'];
            }
        } else{
            echo "Connection failed!! Couldn't fetch.";
        }

        $conn->close();
        ?>
    <input type="hidden" id="price" name="price" value="<?php echo $p ; ?>">
    <input type="hidden" id="title" name="title" value="<?php echo $t ; ?>">
    <input type="hidden" id="id" name="id" value="<?php echo $p_id ; ?>">


    <button type="submit" class="button" name="submit">Pay with Esewa</button>
</form>
<script>
const esewaForm = document.querySelector('form[action="esewaindex.php"]');
    esewaForm.addEventListener('submit', () => {
        document.getElementById('price').value = document.getElementById('price').value;
        document.getElementById('title').value = document.getElementById('title').value;
        document.getElementById('id').value = document.getElementById('id').value;
    });
</script>
</div>
    
</body>
</html>