<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Prepare SQL query to insert data into the database
    $query = "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)";

    // Prepare the statement
    if ($stmt = $conn->prepare($query)) {
        // Bind parameters to the prepared statement
        $stmt->bind_param("sss", $name, $email, $message);

        // Execute the statement
        if ($stmt->execute()) {
            // If insertion is successful, send a success response
            echo "<script>alert('Thank you for contacting us! Your message has been sent.'); window.location.href = 'contact.html';</script>";
        } else {
            // If there's an error during insertion, show an error message
            echo "<script>alert('Oops! Something went wrong. Please try again later.'); window.location.href = 'contact.html';</script>";
        }

        // Close the prepared statement
        $stmt->close();
    } else {
        // If the statement cannot be prepared, show an error message
        echo "<script>alert('Error preparing the query. Please try again later.'); window.location.href = 'contact.html';</script>";
    }
} else {
    // Redirect to contact page if accessed directly
    header("Location: contact.html");
    exit();
}

// Close the database connection
$conn->close();
?>
