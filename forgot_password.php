<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"><![endif]-->
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Neon Admin Panel" />
    <meta name="author" content="Laborator.co" />
    
    <title>Gold's Gym</title>
    <link rel="stylesheet" href="./css/style.css"/>
	<link rel="stylesheet" type="text/css" href="./css/entypo.css">
    <style>
        body {
            background-image: url(img/forgot.jpeg);
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0; 
			background-size: 100% 150%; /* Set width to 100px and height auto (maintaining aspect ratio) */

        }

        .login-container {
            background-image: url(img/forgotbg.jpeg);
            border-radius: 8px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
			background-size: cover;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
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
            width: 100%;
            padding-left: 30px;
            height: 40px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            outline: none;
        }

        .btn-primary {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .login-links {
            text-align: center;
            margin-top: 20px;
        }

        .login-links a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>

<body class="page-body  login-form-fall">
    <div class="login-container">
        <h2>Login to Gold's Gym</h2>
        <form action="change_s_pwd.php" method="POST">	

            <div class="form-group">					
                <div class="input-group">
                   
                    <input type="text" class="form-control" name="login_id" placeholder="Your Login ID" required minlength="6"/>
					<div class="input-group-addon">
                        <i class="entypo-user"></i>
                    </div>
                </div>
            </div>				

            <div class="form-group">					
                <div class="input-group">
                    <div class="input-group-addon">
                        <i class="entypo-key"></i>
                    </div>
                    <input type="text" name="login_key" class="form-control" placeholder="Your secret key" required minlength="6">
                </div>				
            </div>

            <div class="form-group">					
                <div class="input-group">
                    <div class="input-group-addon">
                        <i class="entypo-key"></i>
                    </div>
                    <input type="password" name="pwfield" class="form-control" required minlength="6" placeholder="Your new password">
                </div>				
            </div>

            <div class="form-group">					
                <div class="input-group">
                    <div class="input-group-addon">
                        <i class="entypo-key"></i>
                    </div>
                    <input type="password" name="confirmfield" class="form-control" data-rule-equalto="#pwfield" required minlength="6" placeholder="Confirm your new password">
                </div>				
            </div>

            <div class="form-group">
                <button type="Submit" name="btnLogin" class="btn btn-primary">Login</button>
                <a href="./index.php" class="btn btn-secondary">Cancel</a>
            </div>

        </form>
    </div>	
		
</body>
</html>
