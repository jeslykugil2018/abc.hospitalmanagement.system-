<?php
session_start();

if (!isset($_SESSION['receptionist'])) {
    header('Location: receptionist_login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("INSERT INTO patients (name, contact) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $contact);

    if ($stmt->execute()) {
        $success = "Patient added successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Patient</title>
</head>
<body>
    <h2>Add New Patient</h2>
    <a href="receptionist_dashboard.php">Back to Dashboard</a>

    <form method="POST">
        <label>Patient Name</label><br>
        <input type="text" name="name" required><br><br>

        <label>Contact</label><br>
        <input type="text" name="contact" required><br><br>

        <button type="submit">Add Patient</button>
    </form>

    <?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>
