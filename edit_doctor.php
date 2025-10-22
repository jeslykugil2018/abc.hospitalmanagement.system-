<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'hospital_management');

$message = ""; // To store success/error message

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect the form data
    $doctor_id = $_POST['doctor_id'];
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $contact = $_POST['contact'];

    // Update the doctor's details
    $stmt = $conn->prepare("UPDATE doctors SET name = ?, specialization = ?, contact = ? WHERE id = ?");
    $stmt->bind_param('sssi', $name, $specialization, $contact, $doctor_id);
    
    if ($stmt->execute()) {
        $message = "<p class='success'>Doctor details updated successfully!</p>";
    } else {
        $message = "<p class='error'>Error updating doctor: " . $stmt->error . "</p>";
    }
}

// Get doctor details
if (isset($_GET['id'])) {
    $doctor_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->bind_param('i', $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $doctor = $result->fetch_assoc();

    if (!$doctor) {
        echo "<p class='error'>Doctor not found.</p>";
        exit;
    }
} else {
    echo "<p class='error'>No doctor ID provided.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            background-image: url('doctorlog.png'); 
            background-size: 150%; 
            background-position: center center; 
            background-repeat: no-repeat; 
            display: flex;
            flex-direction: column;
            min-height: 100vh; 
        }

        .navbar {
            background-color: #007BFF;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar img {
            height: 80px; 
            width: auto;
        }

        .navbar-links {
            display: flex;
            gap: 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.5rem;
            padding: 5px 10px;
            transition: background-color 0.3s;
        }

        .navbar a:hover {
            background-color: #0056b3;
            border-radius: 5px;
        }

        .container {
            width: 400px;
            margin: 100px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.2); 
            backdrop-filter: blur(10px); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.4); 
            color: #333; 
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"], 
        input[type="tel"], 
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.2); 
            border: 1px solid rgba(255, 255, 255, 0.4); 
            border-radius: 5px;
            font-size: 16px;
            color: #333; 
            backdrop-filter: blur(5px); 
            outline: none; 
            transition: all 0.3s ease; 
        }

        input[type="text"]:focus, 
        input[type="tel"]:focus, 
        select:focus {
            border-color: rgba(255, 255, 255, 0.6); 
            background: rgba(255, 255, 255, 0.3); 
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.5); 
        }

        button {
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%; 
        }

        button:hover {
            background-color: #0056b3;
        }

        .success, .error {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            font-weight:1rem;
            color: #007BFF;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            padding: 10px 0;
            background-color: #007BFF;
            color: white;
            margin-top: auto;
        }

        footer a {
            color: #ffdd57;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <img src="abclogo.png" alt="ABC Hospital Logo">
        <div class="navbar-links">
            <a href="home.html">Home</a>
            <a href="about.html">About Us</a>
            <a href="services.html">Services</a>
            <a href="contact.html">Contact</a>
        </div>
    </div>

    <div class="container">
        <h2>Edit Doctor</h2>
        <form method="POST">
            <input type="hidden" name="doctor_id" value="<?= $doctor['id'] ?>">
            
            <label for="name">Doctor Name</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($doctor['name']) ?>" required>

            <label for="specialization">Specialization</label>
            <input type="text" name="specialization" id="specialization" value="<?= htmlspecialchars($doctor['specialization']) ?>" required>

            <label for="contact">Contact Number</label>
            <input type="tel" name="contact" id="contact" value="<?= htmlspecialchars($doctor['contact']) ?>" required>

            <button type="submit">Update Doctor</button>
        </form>

        <?= $message ?>

        <a class="back-link" href="admin_dashboard.php">Back to Dashboard</a>
    </div>
    
    <footer>
        &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
    </footer>
</body>
</html>
