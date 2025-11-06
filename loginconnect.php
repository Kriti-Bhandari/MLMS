<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
        header("Location: admin.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

$login = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $admin_email = 'bkriti30@gmail.com';
    $admin_password = '12345'; 

    if ($email === $admin_email && $password === $admin_password) {
        $_SESSION['loggedin'] = true;
        $_SESSION['email'] = $email;
        $_SESSION['is_admin'] = true;
        header("Location: admin.php");
        exit;
    }

    $conn = new mysqli('localhost', 'root', '', 'register_db');

    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    } else {
        $stmt = $conn->prepare("SELECT * FROM register WHERE email = ?");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                if (password_verify($password, $row['password'])) {
                    $_SESSION['loggedin'] = true;
                    $_SESSION['email'] = $email;
                    $_SESSION['is_admin'] = false;
                    $_SESSION['user_id'] = $row['id']; 
                    $_SESSION['username'] = $row['username']; 
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $showError = "Login failed. Incorrect password.";
                }
            } else {
                $showError = "Login failed. User not found.";
            }

            $stmt->close();
        } else {
            $showError = "SQL error: " . $conn->error;
        }

        $conn->close();
    }
}
