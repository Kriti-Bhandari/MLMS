<?php 
include 'connect.php';
$id= $_GET['id'];
$qry="SELECT * FROM registersession where id='$id' ";
$data = mysqli_query($conn, $qry);
$result=mysqli_fetch_assoc($data);
?>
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
        input[type="submit"] {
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
    </style>
</head>
<body>
<div class="text">
    <h1>Fill the form below to update the register for a session.</h1></div>
    <form method="post" action="">
    <h2>Edit Registration details: </h2>
        
        <h3>Basic Info:</h3>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo $result['name'];?>" required>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $result['email'];?>"required>
        
        <label for="phone">Phone:</label>
        <input type="tel" id="phone" name="phone" value="<?php echo $result['phone'];?>" required>
        
        <h3>Event Details:</h3>
        <label for="title">Event Title(Subject of the event you want to attend):</label>
        <input type="text" id="title" name="title" value="<?php echo $result['title'];?>" required>
        
        <label for="location">Location(Your desired location for the event. Format: 'District,City'):</label>
        <input type="text" id="location" name="location" value="<?php echo $result['location'];?>" required>
        
        <h3>Registration Type:</h3>
        <label for="type">Select Type:</label>
        <select id="type" name="type" value="<?php echo $result['type'];?>" required>
            <option value="webinar" <?php if ($result['type']=='webinar'){
                    echo "Selected";
                }
                 ?>>Webinar</option>
            <option value="seminar" <?php if ($result['type']=='seminar'){
                    echo "Selected";
                }
                 ?>>Seminar</option>
            <option value="workshop" <?php if ($result['type']=='workshop'){
                    echo "Selected";
                }
                 ?>>Workshop</option>
        </select>
        
        <h3>Attendee Info:</h3>
        <label for="referral">How did you hear about us?</label>
        <input type="text" id="referral" name="referral" rows="4" value="<?php echo $result['referral'];?>" required>
        
        <h3>Terms and Conditions:</h3>
        <label for="terms">
            <input type="checkbox" id="terms" name="terms" value="<?php if($result['terms']) echo "checked";?>"required>
            I agree to the Terms and Conditions.
        </label>
        
        <h3>Best Wishes,SPN.</h3>
        
        <input type="submit" name="update" value="update">
    </form>
</body>
</html>
<?php
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $title= $_POST['title']; 
    $date = $_POST['datetime'];
    $location= $_POST['location'];
    $type= $_POST['type'];
    $referral = $_POST['referral'];
    $terms=$_POST['terms'];

    $qry = "UPDATE registersession SET name='$name', phone='$phone', email='$email', title='$title', datetime='$date', location='$location', type='$type', referral='$referral', terms='$terms' WHERE id='$id'";

    $data = mysqli_query($conn, $qry);
    
    if ($data) {
       
           echo "Record Updated.";
    } else {
        echo 'Update Failed.';
    }
}
?>
