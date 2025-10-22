<?php
session_start();

// Check if receptionist is logged in
if (!isset($_SESSION['receptionist'])) {
    header('Location: receptionist_login.php');
    exit;
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch appointments with error handling
$appointments = $conn->query("
    SELECT appointment.*, patient.name AS patient_name, doctors.name AS doctor_name 
    FROM appointment 
    LEFT JOIN patient ON appointment.patient_id = patient.id 
    LEFT JOIN doctors ON appointment.doctor_id = doctors.id
");

if (!$appointments) {
    die("Error executing query for appointments: " . $conn->error);  // Display query error if any
}

// Fetch receptionists (added this query for displaying receptionists)
$receptionists = $conn->query("SELECT * FROM receptionists");

if (!$receptionists) {
    die("Error executing query for receptionists: " . $conn->error);
}

// Session timeout (optional)
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset();
    session_destroy();
    header('Location: receptionist_login.php');
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Dashboard</title>
    <style>
        /* Your existing styles */
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    background-image: url('doctorlog.png'); /* Background Image */
    background-size: 150%; /* Make the background image 80% of the original size */
    background-position: center center; /* Center the background image */
    background-repeat: no-repeat; /* Prevent the image from repeating */
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh; /* Ensures the body spans the full height of the viewport */
}
        .navbar {
            background-color: #007BFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            font-size: 2rem;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar img {
            height: 100px;
        }

        .navbar-links {
            display: flex;
            gap: 15px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .navbar a:hover {
            background-color: #0056b3;
            border-radius: 5px;
        }
        .container {
    width: 900px;
    margin: 100px auto;
    padding: 50px;
    background: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
    backdrop-filter: blur(10px); /* Creates the glass blur effect */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Soft shadow */
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.4); /* Optional border for glass effect */
    color: #333; /* Text color for contrast */
}

        

        h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        h3 {
            color: #333;
            margin-bottom: 20px;
        }

        button {
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .logout-btn {
            display: block;
            width: 150px;
            padding: 10px;
            background-color: #c82333;;
            color: white;
            border: none;
            border-radius: 5px;
            text-align: center;
            margin: 20px auto;
            text-decoration: none; 
        }

        .logout-btn:hover {
            background-color: #c82333;
            text-decoration: none; 
        }


        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }
        td {
            background-color: rgba(255, 255, 255, 0.5);
        }

        th, td {
            padding: 10px;
            text-align: left;
            background-color: rgba(255, 255, 255, 0.3);
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        

        footer {
            text-align: center;
            padding: 10px 0;
            background-color: #007BFF;
            color: white;
            font-size: 0.9rem;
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

    <!-- Navbar -->
    <div class="navbar">
        <img src="abclogo.png" alt="ABC Hospital Logo">
        <div class="navbar-links">
            <a href="home.html">Home</a>
            <a href="about.html">About Us</a>
            <a href="services.html">Services</a>
            <a href="contact.html">Contact</a>
        </div>
    </div>

    <!-- Receptionist Dashboard Container -->
    <div class="container">
        <h2>Receptionist Dashboard</h2>

        <!-- All Appointments -->
        <h3>All Appointments</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Reason</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($appointment = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><?= $appointment['id'] ?></td>
                        <td><?= htmlspecialchars($appointment['patient_name']) ?></td>
                        <td><?= htmlspecialchars($appointment['doctor_name']) ?></td>
                        <td><?= htmlspecialchars($appointment['appointment_date']) ?></td>
                        <td><?= htmlspecialchars($appointment['reason']) ?></td>
                        <td><a href="edit_appointment.php?id=<?= $appointment['id'] ?>">Edit</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Logout Button -->
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <footer>
        &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
    </footer>
</body>
</html>
