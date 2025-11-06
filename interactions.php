<?php include 'postsconnect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>elevatEd- Interactions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .content {
            display: flex;
            flex-direction: column;
            margin-left: 40px;
            align-items: left;
            padding: 20px;
        }
        #interaction-container {
            position: relative;
        }
        #write-btn {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            background-color: #016064;
            color: white;
            border-radius: 5px;
        }
        #form-container {
            display: none;
            width: 400px;
            padding: 30px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            margin-top: 20px;
        }
        #form-container input, #form-container textarea {
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        #form-container button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        #post-btn {
            background-color: #016064;
            color: white;
            margin-right: 10px;
        }
        #cancel-btn {
            background-color: #016064;
            color: white;
        }
        .error-message {
            color: red;
            font-size: 14px;
            display: none;
        }
        #posts-container {
            margin-top: 20px;
            width: 100%;
            max-width: 500px;
        }
        .post {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .post h4 {
            margin: 0;
        }
        .post p {
            margin: 5px 0 0 0;
        }
        .post small {
            color: #888;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="content">
    <div id="interaction-container">
        <button id="write-btn">Give your Feedbacks</button>
        <div id="form-container">
            <form id="interaction-form" action="postsconnect.php" method="POST">
                <input type="text" id="user_name" name="user_name" placeholder="Who's writing?" required>
                <div id="name-error" class="error-message">Name must be at least 6 characters long.</div>
                <textarea id="post" name="post" placeholder="What's your feedback?" required></textarea>
                <div id="feedback-error" class="error-message">Feedback cannot be empty.</div>
                <button type="submit" name="submit" id="post-btn">Post</button>
                <button type="button" id="cancel-btn">Cancel</button>
            </form>
        </div>
    </div>
    <div id="posts-container">
        <?php include 'postdisplay.php'; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const writeBtn = document.getElementById('write-btn');
        const formContainer = document.getElementById('form-container');
        const cancelBtn = document.getElementById('cancel-btn');
        const postBtn = document.getElementById('post-btn');
        const nameField = document.getElementById('user_name');
        const feedbackField = document.getElementById('post');
        const nameError = document.getElementById('name-error');
        const feedbackError = document.getElementById('feedback-error');

        writeBtn.addEventListener('click', function() {
            formContainer.style.display = 'block';
        });

        cancelBtn.addEventListener('click', function() {
            formContainer.style.display = 'none';
            clearForm();
        });

        postBtn.addEventListener('click', function(event) {
            let isValid = true;

            if (nameField.value.length < 6) {
                nameError.style.display = 'block';
                isValid = false;
            } else {
                nameError.style.display = 'none';
            }

            if (!feedbackField.value.trim()) {
                feedbackError.style.display = 'block';
                isValid = false;
            } else {
                feedbackError.style.display = 'none';
            }

            if (!isValid) {
                event.preventDefault();
            }
        });

        function clearForm() {
            nameField.value = '';
            feedbackField.value = '';
            nameError.style.display = 'none';
            feedbackError.style.display = 'none';
        }
    });
</script>

</body>
</html>
