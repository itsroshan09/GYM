<?php

// Include database connection
include './include/db_conn.php';

// Include header file
include_once 'header.php';
// Check if the user is logged in
    if (!isset($_SESSION['username'])) {
        echo "<h1>You are a guest user. Please log in to access this page.</h1>";
        exit; // Stop further execution
    }

// Fetch username from session
$username = $_SESSION['username'];

// Fetch user data from database
$user_sql = "SELECT * FROM account WHERE username='$username'";
$user_result = mysqli_query($con, $user_sql);

// Check if user exists and fetch user details
if (mysqli_num_rows($user_result) == 1) {
    // Fetch user details
    $user_data = mysqli_fetch_assoc($user_result);

    if (isset($_POST['new_password']) && isset($_POST['confirm_password'])) {
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password == $confirm_password) {
            // Update password in the database
            $update_sql = "UPDATE account SET pass_key='$confirm_password' WHERE username='$username'";
            mysqli_query($con, $update_sql);
            echo "<p>Password updated successfully!</p>";
            $user_data['pass_key'] = $new_password;
        } else {
            echo "<p>Passwords do not match!</p>";
        }
    }
    // Display user profile information in a form
    echo "<div class='main'>";
    echo "<div class='container1'>";
    echo "<h3>Welcome, {$user_data['username']}</h3>";
    echo "<form method='post'>"; // Specify method="post"
    echo "<label>Username:</label>";
    echo "<input type='text' name='username' value='{$user_data['username']}'><br>"; // Change input type to text
    echo "<label>Email:</label>";
    echo "<input type='text' name='email' value='{$user_data['email']}'><br>"; // Change input type to text

    // Add password field with a checkbox to show/hide the password
    echo "<label>Password:</label>";
    echo "<input type='password' name='password' id='password' value='{$user_data['pass_key']}'><br>";
    echo "<input type='checkbox' id='showPassword' onclick='togglePassword()'>";
    echo "<label for='showPassword'>Show Password</label><br>";
    echo "<label>New Password:</label>";
    echo "<input type='password' name='new_password' ><br>";
    echo "<label>Confirm Password:</label>";
    echo "<input type='password' name='confirm_password' ><br>";
    echo "<input type='submit' value='Update Password'>";
    echo "</form>";
    echo "</div>";

    // Fetch and display login sessions
    $user_id = $user_data['id'];
    $user_email = $user_data['email'];

    $login_sessions_sql = "SELECT * FROM login_sessions WHERE user_email='$user_email'";
    $login_sessions_result = mysqli_query($con, $login_sessions_sql);

    if (mysqli_num_rows($login_sessions_result) > 0) {
        echo "<div class='container2'>";
        echo "<h3>Login Sessions for $user_email</h3>";
        echo "<table>";
        echo "<tr><th>Login Time</th></tr>";
        while ($session = mysqli_fetch_assoc($login_sessions_result)) {
            echo "<tr><td>{$session['login_time']}</td></tr>";
        }
        echo "</table>";
        echo "</div>";
        echo "</div>"; // Close main div
    } else {
        echo "<p>No login sessions found.</p>";
    }
    
} else {
    // Show error message if user not found
    echo "<h1>Error: User not found</h1>";
}

?>

<!-- JavaScript for toggling password visibility -->
<script>
    function togglePassword() {
        var passwordField = document.getElementById("password");
        if (passwordField.type === "password") {
            passwordField.type = "text";
        } else {
            passwordField.type = "password";
        }
    }
</script>

<style>
/* Add your custom CSS styles here */
.main {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-around;
    align-items: flex-start;
    max-width: 1000px;
    margin: 0 auto;
}

.container1, .container2 {
    width: 45%;
    margin: 10px;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.container1 {
    background: url(img/forgotbg.jpeg);
}

.container2 {
    background: #333;
    color: white;
}

h3 {
    color: #ff4c33;
    text-align: center;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #666;
}

input[type="text"], input[type="password"] {
    width: calc(100% - 22px); /* Adjusted width to accommodate the scrollbar */
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 3px;
    box-sizing: border-box;
}

input[type="checkbox"] {
    width: auto;
    margin-bottom: 20px;
}

input[type="checkbox"] + label {
    margin-left: 5px;
    float: left;
    font-weight: normal;
}

input[type="submit"] {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 3px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #0056b3;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    color:#004F6F;
    background-color: #f2f2f2;
}


</style>
