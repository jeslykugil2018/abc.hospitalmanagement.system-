<?php
session_start();

// Check if the doctor is logged in
if (!isset($_SESSION['doctor_id'])) {
    header('Location: doctor_login.php');
    exit;
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'];

// Fetch appointments for the logged-in doctor
$query = "SELECT appointment.id, patient.name AS patient_name, appointment.appointment_date, appointment.reason
    FROM appointment 
    JOIN patient ON appointment.patient_id = patient.id 
    WHERE appointment.doctor_id = '$doctor_id' 
    ORDER BY appointment.appointment_date ASC";

// Execute the query and check for errors
$appointments = $conn->query($query);

if (!$appointments) {
    // If the query fails, output the error
    die("Error executing query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <style>
        /* General styling */
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    background-image: url('doctorlog.png'); 
    background-size: 100%; 
    background-position: center center; 
    background-repeat: no-repeat; 
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh; 
}
.container {
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.5); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            flex-grow: 1;
            border: 1px solid rgba(255, 255, 255, 0.7); 
        }

        h2 {
            text-align: center;
            color: #333;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007BFF;
            font-size: 16px;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            font-size: 16px;
            background-color: rgba(255, 255, 255, 0.3);
        }

        table a {
    color: #007BFF; 
        }  

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            background-color: rgba(255, 255, 255, 0.3);

        }

        th {
            background-color: #007BFF;
            color: white;
        }

        td {
            background-color: rgba(255, 255, 255, 0.5);
        }

        td, th {
            text-align: center;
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

        /* Navbar styling */
        .navbar {
            background-color: #007BFF;
            padding: 10px 20px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar img {
            height: 100px;
        }

        .navbar-links {
            display: flex;
            gap: 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 2rem;
            padding: 5px 20px;
            transition: background-color 0.3s;
        }

        .navbar a:hover {
            background-color: #0056b3;
            border-radius: 5px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 10px 0;
            background-color: #007BFF;
            color: white;
            font-size: 0.9rem;
            margin-top: 20px;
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

    <!-- Doctor Dashboard -->
    <div class="container">
        <h2>Welcome, <?= htmlspecialchars($doctor_name) ?></h2>

        <h3>Your Scheduled Appointments</h3>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient Name</th>
                    <th>Appointment Date</th>
                    <th>Reason</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php while ($appointment = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><?= $appointment['id'] ?></td>
                        <td><?= htmlspecialchars($appointment['patient_name']) ?></td>
                        <td><?= htmlspecialchars($appointment['appointment_date']) ?></td>
                        <td><?= htmlspecialchars($appointment['reason']) ?></td>
                        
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
