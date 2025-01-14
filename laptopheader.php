<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:300,400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/themify-icons.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/styleuser.css" type="text/css">
    <style>

      
    /* Dropdown Button */
    .nav-menu .mainmenu{
        display:inline;
       
    }
.nav-menu .mainmenu ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex; /* Use flexbox to display menu items horizontally */
}

.nav-menu .mainmenu ul li {
    margin-right: 20px; /* Adjust margin between menu items */
}

.nav-menu .mainmenu ul li:last-child {
    margin-right: 0; /* Remove margin from the last menu item */
}

.nav-menu .mainmenu ul li a {
    text-decoration: none;
    color: white;
    padding: 10px 15px;
    display: flex; /* Use flexbox to align items vertically */
    align-items: center; /* Center items vertically */
    transition: color 0.3s ease;
}

.nav-menu .mainmenu ul li a:hover {
    color: white;
     /* Change color on hover */
}

/* Circular background shape */
.nav-menu .mainmenu ul li a .circle {
    width: 30px;
    height: 30px;
    background-color: #f9f9f9;
    border-radius: 50%; /* Create a circular shape */
    display: flex;
    justify-content: center; /* Center content horizontally */
    align-items: center; /* Center content vertically */
    margin-right: 20px; /* Adjust spacing between shape and text */
}

/* Dropdown button and content */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
}

.dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
}

.dropdown-content a:hover {
    background-color:black;
    color: #f9f9f9;
}

.dropdown:hover .dropdown-content {
    display: block;
}

    </style>
</head>
<body>
    <!-- Header Section Begin -->
    <header class="header-section header-normal">
        <div class="container">
            <div class="logo" style="margin-left:-180px;">
                <a href="index.php">
                <img src="images/logo3.jpg" alt="" style="margin-bottom: 2%;"> 
                </a>
            </div>
            <div class="nav-menu">
            <nav class="mainmenu mobile-menu">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li class="active"><a href="about-us.php">About</a></li>
                        <li><a href="schedule.php">Schedule</a></li>
                        <li><a href="gallery.php">Portfolio</a></li>
                        <li><a href="workouts.php">Workouts</a>
                        <li><a href="blog.php">Products</a>
                          
                        </li>
                        <li><a href="contact.php">Contacts</a></li>
                        <div class="dropdown">
                            <button class="dropbtn" style="background:transparent;color:black;border:none;width:50px;margin-top:33px;font-size:18px;font-family:Oswald,sans-serif;" >Account</button>
                                <div class="dropdown-content">
                                    <a href="login.php">Login</a>
                                    <a href="create_account.php">Create Account</a>
                                    <a href="logout.php">Logout</a>
                                    <a href="account.php">Profile</a>
                                    <a href="login.php">Admin Login</a>
                                </div>
                        </div>     
                                
                                <li style="margin-left:50px;margin-top:37px;font-weight:bold;color:#06695C;font-family:Oswald,sans-serif;font-szie:20px">
                                <?php 
                                if (isset($_SESSION['username'])) {
                                    echo "Welcome, {$_SESSION['username']}";
                                    // You can add additional content or functionality here
                                } else {
                                    // Show error message if username is not set
                                    echo "Guest User";
                                }?>
                                <!-- header.php -->


                                </li>
                                
                    </ul>
            </nav>
                
          
            </div>
           
      
     
    </header>
</body>
<script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</html>