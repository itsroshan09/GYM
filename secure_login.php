<?php
// Include database connection
include './include/db_conn.php';

// Fetch username and password from POST data
$user_id_auth = isset($_POST['user_id_auth']) ? $_POST['user_id_auth'] : '';
$pass_key = isset($_POST['pass_key']) ? $_POST['pass_key'] : '';

// Trim leading and trailing whitespace
$user_id_auth = trim($user_id_auth);
$pass_key = trim($pass_key);



// If both fields are empty
if ($pass_key == "" && $user_id_auth == "") {
    echo "<head><script>alert('Username and Password can\'t be empty');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=index.php'>";
} 
// If only password field is empty
elseif ($pass_key == "") {
    echo "<head><script>alert('Password can\'t be empty');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=index.php'>";
} 
// If only username field is empty
elseif ($user_id_auth == "") {
    echo "<head><script>alert('Username can\'t be empty');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=index.php'>";
} else {
    // Escape special characters to prevent SQL injection
    $user_id_auth = mysqli_real_escape_string($con, $user_id_auth);
    $pass_key = mysqli_real_escape_string($con, $pass_key);
    
    // Check admin table
    $admin_sql = "SELECT * FROM admin WHERE username='$user_id_auth' AND pass_key='$pass_key'";
    $admin_result = mysqli_query($con, $admin_sql);
    $admin_count = mysqli_num_rows($admin_result);
    
    // Check user table
    
    $user_sql = "SELECT * FROM account WHERE username='$user_id_auth' AND pass_key='$pass_key'";
    $user_result = mysqli_query($con, $user_sql);
    $user_count = mysqli_num_rows($user_result);
    
    
    // If admin login
    if ($admin_count == 1) {
        // Start session and redirect to admin dashboard
        session_start();
        $_SESSION['user_data'] = $user_id_auth;
        $_SESSION['logged'] = "start";
        $_SESSION['full_name'] = $user_id_auth;
        $_SESSION['username'] = $user_id_auth;
        header("location: ./dashboard/admin/");
    } 
    // If user login
    elseif ($user_count == 1) {
        session_start();
        $_SESSION['logged'] = "start";
        $_SESSION['username'] = $user_id_auth;
        // Fetch user's email from the database
        $user_email_query = "SELECT email FROM account WHERE username='$user_id_auth'";
        $user_email_result = mysqli_query($con, $user_email_query);
        $user_email_data = mysqli_fetch_assoc($user_email_result);
        $user_email = $user_email_data['email'];
        setcookie("username", $user_id_auth, time() + (86400 * 1), "/");
        setcookie("password", $pass_key, time() + (86400 * 1), "/");
        
        // Store user's email in session
        $_SESSION['email'] = $user_email;
        
        $login_time = date('Y-m-d H:i:s');
        // Insert login session with user's username
        $insert_session_sql = "INSERT INTO login_sessions (user_email, login_time) VALUES ('$user_email', '$login_time')";
        mysqli_query($con, $insert_session_sql);
        header("location: ./index.php");
    } 
    // If invalid credentials
    else {
        // Include index.php and show error message
        include 'index.php';
        echo "<html><head><script>alert('Username OR Password is Invalid...! You Are Guest Member');</script></head></html>";
    }
}
?>
