<?php
            include 'connect.php';

            if(isset($_POST['submit'])) {
                $username=$_POST['user_name'];
                $post = $_POST['post'];
           
                if(!empty($post) && !empty($username)){

                mysqli_query($conn, "INSERT INTO interactions (post, user_name) VALUES ('$post','$username')");
                                        
                } else {
                    echo "Post and name is required.";
                }
            }
            

