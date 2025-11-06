<?php include 'navbar.php';?>
<?php include 'goalsconnect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .goals-form-container{
         max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .h3 {
  font-size: 25px;
  font-family: Arial, Helvetica, sans-serif;

  
}
.form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #0056b3;
        }

        </style>
    
</head>
<body>
<div class="goals-form-container">
    <div class="goals-form">
        <form action="goalsconnect.php" method="POST">
            <div class="h3"> Set Goals</div><br>
            <div class="form-group">
            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required><br><br>
            </div>
            <div class="form-group">
            <label for="description">Description of your Goal:</label>
            <input type="text" id="description" name="description" required><br><br>
            </div>
            <div class="form-group">
            <label for="objectives">What are your objectives?</label>
            <input type="text" id="objectives" name="objectives" required><br><br>
            </div>
            <div class="form-group">
            <label for="deadline">Completion Date</label>
            <input type="date" id="deadline" name="deadline" required><br><br>
            </div>
            <p>-Reflection/Adjustment</p>
            <div class="form-group">
            <label for="reflection">How often will you reflect on your Progress?</label>
            <select id="reflection" name="reflection" required>
                <option value="Daily">Daily</option>
                <option value="Weekly">Weekly</option>
                <option value="Monthly">Monthly</option>
            </select><br><br></div>
            <div class="form-group">
            <label for="adjustment">Open to adjusting your goals if needed?</label><br>
            <select id="adjustment" name="adjustment" required>
            <option value="yes">yes</option>
                <option value="no">no</option> 
                </select>   
        </div>
            
            <div class="form-group">
            <input type="submit" class="link-button" value="Save" name="Save" required></div>
        </form>
    </div>
</div>
<script>
    function validateForm() {
        var email = document.getElementById("email").value;
        var des = document.getElementById("description").value;
        var obj = document.getElementById("objectives").value;
        var deadline = document.getElementById("deadline").value;

        var ref = document.getElementById("reflection").value;
        var adjustment=document.getElementById("adjustment").value;

       
        var emailRegex = /^[A-Za-z0-9._%+-]+@(gmail|yahoo)\.com$/;

        if (adjustment === "" || email === "" || description === "" || objectives === "" || deadline === "" || reflection ==="" || bio==="") {
        alert("All fields are required");
        return false;
    }

        if (!emailRegex.test(email)) {
            alert("Email must be a valid Gmail or Yahoo address");
            return false;
        }

        return true;
    }


        
</script>
</body>
</html>