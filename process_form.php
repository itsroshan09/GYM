<?php
// Include your database connection file (connect.php)
include 'connect.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST["name"];
    $email = $_POST["email"];
    $subject = $_POST["subject"];
    $message = $_POST["message"];

    // Validate and sanitize input data (you can add more validation if needed)

    // Insert data into the 'messages' table
    $query = "INSERT INTO messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($connection, $query)) {
        // Data inserted successfully
        echo '<script>  alert("Message Sent Successfully..!"); window.location.href="index.php"; </script>  ';
    } else {
        // Error in inserting data
        echo '<script>  alert("Message Sending Failed"); </script> ';
    }
    // Close database connection
    mysqli_close($connection);
} else {
    // Redirect or handle the case where the form is not submitted
    header("Location: your_form_page.php"); // Replace with the actual form page
    exit();
}
?>
