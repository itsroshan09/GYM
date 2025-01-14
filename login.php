<!DOCTYPE html>
<html>

<head>
<title>Gold's Gym</title>
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" type="text/css" href="./css/entypo.css">

    <style>
        /* Body styles */
        body {
            background-image: url(img/gym.jpeg);
            font-family: Arial, sans-serif;
         
            background-repeat:no-repeat;
            margin: 0;
            padding: 0;
            background-size: 100% 190%; /* Set width to 100px and height auto (maintaining aspect ratio) */
        }

        /* Container styles */
        #container {
           
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-image: url(img/forgotbg.jpeg);
            background-size:cover;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Heading styles */
        h1 {
            color: #5B2C6F;
            text-align: center;
            margin-bottom: 20px;
        }

        /* Form styles */
        .login-form {
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .input-group {
            display: flex; /* Use flexbox */
            align-items: center; /* Vertically center the content */
            position: relative;
           
        }

        .input-group-addon {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            right: 10px; /* Place the icon on the right */
            color: #777;
        }

        .form-control {
            width: calc(100% - 40px); /* Adjust width to accommodate the icon */
            padding:10px 90px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #208906;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .login-bottom-links {
            text-align: center;
            margin-top: 10px;
        }

        .login-bottom-links a {
            color: #777;
            text-decoration: none;
            font-size: 14px;
        }

        .login-bottom-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div id="container">
        <h1>GYM MANAGEMENT SYSTEM</h1>
        <div class="login-form">
            <div class="login-content">
                <form action="secure_login.php" method='post' id="bb">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" placeholder="Username" class="form-control" name="user_id_auth"
                                id="textfield" data-rule-minlength="6" data-rule-required="true" style="padding:10px;">
                            <div class="input-group-addon">
                                <i class="entypo-user"></i>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <input type="password" name="pass_key" id="pwfield" class="form-control"
                                data-rule-required="true" data-rule-minlength="6" placeholder="Password" style="padding:10px;">
                            <div class="input-group-addon">
                                <i class="entypo-key"></i>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" name="btnLogin" class="btn">
                            Login
                            <i class="entypo-login"></i>
                        </button>
                    </div>
                </form>
                <div class="login-bottom-links">
                  <b>  <a href="create_account.php" style="color:#208906;">Create Account</a>  </b>
                </div>
                <div class="login-bottom-links">
                <a href="forgot_password.php">Forgot your password?</a>
                </div>
               
            </div>
        </div>
    </div>
</body>

</html>
