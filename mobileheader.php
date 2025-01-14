<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {
    margin: 0;
    font-family: Arial;
    color: black;
}

.topnav {
    overflow: hidden;
    background-color: white;
}

.topnav a {
    float: left;
    display: block;
    color: black;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
    font-size: 17px;
}

.active {
    background-color: rgb(2, 167, 212);
    color: white;
}

.topnav .icon {
    display: none;
}

.dropdown {
    float: left;
    overflow: hidden;
}

.dropdown .dropbtn {
    font-size: 17px;
    border: none;
    outline: none;
    color: white;
    padding: 14px 16px;
    background-color: inherit;
    font-family: inherit;
    margin: 0;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
    z-index: 1;
}

.dropdown-content a {
    float: none;
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    text-align: left;
}

.topnav a:hover,
.dropdown:hover .dropbtn {
    background-color: rgb(2, 167, 212);
    color: white;
}

.dropdown-content a:hover {
    background-color: #ddd;
    color: black;
}

.dropdown:hover .dropdown-content {
    display: block;
}

/* Correction for dropdown visibility */
.dropbtn:hover .dropdown-content {
    display: block;
}

@media screen and (max-width: 600px) {
    .topnav a:not(:first-child),
    .dropdown .dropbtn {
        display: none;
    }

    .topnav a.icon {
        float: right;
        display: block;
    }

    .topnav.responsive {
        position: relative;
    }

    .topnav.responsive .icon {
        position: absolute;
        right: 0;
        top: 0;
    }

    .topnav.responsive a {
        float: none;
        display: block;
        text-align: left;
    }

    .topnav.responsive .dropdown {
        float: none;
    }

    .topnav.responsive .dropdown-content {
        position: relative;
    }

    .topnav.responsive .dropdown .dropbtn {
        display: block;
        width: 100%;
        text-align: left;
    }
}
</style>
</head>
<body>

<div class="topnav" id="myTopnav">
    <a href="index.php">
        <img src="images/logo3.jpg" alt="">
    </a>
    <a href="index.php">Home</a>
    <a href="about-us.php">About</a>
    <a href="schedule.php">Schedule</a>
    <a href="gallery.php">Portfolio</a>
    <a href="workouts.php">Workouts</a>
    <a href="blog.php">Products</a>
    <a href="contact.php">Contacts</a>

    <div class="dropdown">
        <button class="dropbtn" style="color: black;" onclick="show()">Account</button>
        <div class="dropdown-content" id="dropdown-content">
            <a href="login.php">Login</a>
            <a href="create_account.php">Create Account</a>
            <a href="logout.php">Logout</a>
            <a href="account.php">Profile</a>
            <a href="login.php">Admin Login</a>
        </div>
    </div>
    <a href="#" style="font-size:15px;" class="icon" onclick="myFunction()">&#9776;</a>
    <a href="#">
        <?php 
            if (isset($_SESSION['username'])) {
                echo "Welcome, {$_SESSION['username']}";
                // You can add additional content or functionality here
            } else {
                // Show error message if username is not set
                echo "Guest User";
            }
        ?>
    </a>
</div>

<script>
function myFunction() {
    var x = document.getElementById("myTopnav");
    if (x.className === "topnav") {
        x.className += " responsive";
    } else {
        x.className = "topnav";
    }
}


function show(){
    var d=document.getElementById("dropdown-content");
    d.style.display="block";
}
</script>

</body>
</html>
