<?php
include 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$connection) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    // Define variables and initialize with empty values
    $username = $email = $password = "";

    // Processing form data when form is submitted
    $username = test_input($_POST["username"]);
    $email = test_input($_POST["email"]);
    $password = test_input($_POST["password"]); 

    // Prepare and bind SQL statement
    $stmt = $connection->prepare("INSERT INTO account (username, email, pass_key) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    // Execute the SQL statement
    if ($stmt->execute()) {
        // Registration successful
        echo "<h2>Registration successful!</h2>";
        echo "<p>Your username: " . $username . "</p>";
        echo "<p>Your email: " . $email . "</p>";
        // Redirect to login page
        header("Location: login.php");
        exit(); // Terminate script execution
    } else {
        // Error occurred
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();

// Function to sanitize and validate input data
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
