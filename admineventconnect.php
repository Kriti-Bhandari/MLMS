<?php
include 'connect.php';


if(isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    if(!empty($title) && !empty($description) && !empty($status)){

        $image_names = $_FILES['images']['name'];
        $image_tmp_names = $_FILES['images']['tmp_name'];

        $video_names = $_FILES['videos']['name'];
        $video_tmp_names = $_FILES['videos']['tmp_name'];

        $image_folder = 'uploads/images/';
        $video_folder = 'uploads/videos/';

        mysqli_query($conn, "INSERT INTO events (title, description,status) VALUES ('$title', '$description','$status')");
        $event_id = mysqli_insert_id($conn); 

        foreach($image_names as $key => $image_name) {
            $image_temp = $image_tmp_names[$key];
            $image_target = $image_folder . $image_name;
            if(move_uploaded_file($image_temp, $image_target)) {
                mysqli_query($conn, "UPDATE events SET images = '$image_target' WHERE id = $event_id");
            } else {
                echo "Error uploading image: $image_name<br>";
            }
        }

        foreach($video_names as $key => $video_name) {
            $video_temp = $video_tmp_names[$key];
            $video_target = $video_folder . $video_name;
            if(move_uploaded_file($video_temp, $video_target)) {
                mysqli_query($conn, "UPDATE events SET videos = '$video_target' WHERE id = $event_id");
            } else {
                $fail = "Error uploading video: $video_name<br>";
            }
        }

        if(empty($video_names)) {
            $msz = "Please select a video to upload.";
        } else {
            $success = "Files uploaded successfully";
        }
    } else {
        echo "Title and description are required.";
    }
}

