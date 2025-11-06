<?php
if(isset($_POST['submit'])) {
    if(isset($_POST['username']) && !empty($_POST['username']) && isset($_POST['email']) && !empty($_POST['email'] && !empty($_POST['password']))) {
        $username = $_POST['username'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $bio=$_POST['bio'];

        $image_names = $_FILES['profile']['name'];
                    $image_tmp_names = $_FILES['profile']['tmp_name'];

                    $image_folder = 'upload1/';

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $conn = new mysqli('localhost', 'root', '', 'register_db');
        if($conn->connect_error){
            die('Connection failed: '.$conn->connect_error);
        }

        $stmt = $conn->prepare("SELECT * FROM register WHERE username=?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo "Error: Username already exists";
                exit();
            }
            $stmt->close();
        } else {
            echo "SQL error: " . $conn->error;
            exit();
        }

        $stmt = $conn->prepare("SELECT * FROM register WHERE email=?");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo "Error: Email address already exists";
                exit();
            }
            $stmt->close();
        } else {
            echo "SQL error: " . $conn->error;
            exit();
        }
                    

        $stmt = $conn->prepare("INSERT INTO register (username, gender, email, password, phone, bio) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt) {
            $stmt->bind_param('ssssss', $username, $gender, $email, $hashed_password, $phone, $bio);
            if ($stmt->execute()) {
                $profile_id = $conn->insert_id;   
                foreach($image_names as $key => $image_name) {
                    $image_temp = $image_tmp_names[$key];
                    $image_target = $image_folder . $image_name;
                    if(move_uploaded_file($image_temp, $image_target)) {
                        mysqli_query($conn, "UPDATE register SET profile = '$image_target' WHERE id = $profile_id");
                        $_SESSION['profile'] = $image_target . $image_name;
                    } else {
                        echo "Error uploading image: $image_name<br>";
                    }
                }              
                if(empty($image_names)) {
                    $msz = "Please select an image to upload.";
                } else {
                    $success = "Registration successful.";
                }
                header("location: login.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "SQL error: " . $conn->error;
        }

        $conn->close();
    } else {
        echo "Error: Username or email or bio or password is empty.";
    }
} else {
    echo "Error: Form not submitted";
}

