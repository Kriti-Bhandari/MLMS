<?php include 'adminnavbar.php';
?>
<?php include 'connect.php';?>
<?php include 'admineventconnect.php'; ?>
<!DOCTYPE html>
<html>
    <style>
        .form{
        margin-top: 20px;
        margin-left: 300px;
      width: 700px;
      height: 500px; /* Set width of the form */
      padding: 20px; /* Add some padding */
      border: 1px solid black; /* Add a border */
      border-radius: 5px; /* Add border radius */
      background-color: white; 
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
<head>
    <title>Admin Event</title>
</head>
<body>
    <div class="form">
    <h2>Add New Event</h2>
    <form method="post" enctype="multipart/form-data">
        
        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" required><br><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description" required></textarea><br><br>

        <label for="status">Status:</label><br>
            <select id="status" name="status">
                <option value="past">Past</option>
                <option value="upcoming">Upcoming</option>
            </select><br><br>

        <label for="images">Upload Image:</label><br><br>
        <input type="file" id="images" name="images[]" accept="image/*" multiple><br><br>

        <label for="videos">Upload Video:</label><br><br>
        <input type="file" id="videos" name="videos[]" accept="video/*" multiple><br><br>

        <?php
         if(isset($success)){?>
         <div class="alert alert-success">
            <?php echo $success;?>
         </div>
         <?php } ?>
         <?php if(isset($fail)){?>
            <div class="alert alert-danger">
            <?php echo $fail; ?>
            </div>
            <?php } ?>
            <?php if(isset($msz)) { ?>
                <div class="alert alert-danger">
                    <?php echo $msz;?>
                </div>
                    <?php } ?>

        <button type="submit" class="link-button" name='submit' value="Add">Add</button>
    </form>
    </div>
    <script>
        var title = document.getElementById("title").value;
        var description = document.getElementById("description").value;
        var status = document.getElementById("status").value;
        

        if ( title=== "" || description === "" || status === "" ) {
        alert("All fields are required");
        return false;
    }
        return true;
    
    </script>
</body>
</html>