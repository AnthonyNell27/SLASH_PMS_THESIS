<?php
session_start();
include 'includes/header2.php'; 
if(isset($_SESSION['UID'])) {
    header('location:pages/index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: url("https://images.unsplash.com/photo-1500964757637-c85e8a162699?q=80&w=2103&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            margin: 0;
            padding: 0;
            color: #fff;
            font-family: Arial, sans-serif;
        }
        #login-panel {
            background-color: #CFE2DA;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
            max-width: 400px;
            width: 90%;
            margin: auto;
        }
        #msg .alert {
            display: none;
        }
        #logo {
            text-align: center;
            margin-bottom: 20px;
        }
        #logo img {
            max-width: 100px; /* Adjust the max-width as needed */
            height: auto;
        }
        #login-panel h2 {
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        #login-panel .form-group label {
            color: #333;
            font-size: 18px; /* Increase font size */
        }
        #login-panel .form-control {
            font-size: 18px; /* Increase font size */
            padding: 15px; /* Increase padding */
        }
        #login-panel .btn-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
            padding: 10px;
            font-size: 20px;
        }
        #login-panel .btn-info:hover {
            background-color: #138496;
            border-color: #138496;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center h-100">
        <div id="login-panel">
            <div id="logo">
                <img src="https://www.slash.ph/wp-content/uploads/2016/05/test.png" alt="Logo">
            </div>
            <h2>LOG IN</h2>
            <form id="login_form">
                <div class="form-group">
                    <label for="user">Username</label>
                    <input class="form-control" id="user" name="user" type="text">
                </div>
                <div class="form-group">
                    <label for="pass">Password</label>
                    <input type="password" name="pass" id="pass" class="form-control">
                </div>
                <div class="form-group" id="msg">
                    <div class="alert alert-success" id="correct">Successfully logged in!</div>
                    <div class="alert alert-danger" id="error">Username or Password Error!</div>
                </div>
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-info btn-block">Login</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#login_form").submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: "POST",
                    url: "includes/login.php",
                    data: formData,
                    success: function(response) {
                        if (response === 'true') {
                            $('#error').hide();
                            $("#correct").slideDown();
                            setTimeout(function() {
                                window.location.href = 'pages/index.php?page=home';
                            }, 2000);
                        } else {
                            $('#error').slideDown();
                            setTimeout(function() {
                                $('#error').slideUp();
                            }, 2000);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
