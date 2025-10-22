<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch doctors
$doctors = $conn->query("SELECT * FROM doctors");

// Fetch appointments
$appointments = $conn->query("
    SELECT appointment.id, patient.name AS patient_name, doctors.name AS doctor_name, appointment.appointment_date, appointment.reason
    FROM appointment
    LEFT JOIN patient ON appointment.patient_id = patient.id
    LEFT JOIN doctors ON appointment.doctor_id = doctors.id
");

// Fetch receptionists
$receptionists = $conn->query("SELECT * FROM receptionists");

// Session timeout
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset();
    session_destroy();
    header('Location: admin_login.php');
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* General styling */
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    background-image: url('doctorlog.png'); 
    background-size: 300%; 
    background-position: center center; 
    background-repeat: no-repeat; 
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

        /* General form styling */
        form {
    display: flex;
    flex-direction: column;
    margin-top: 20px;
    gap: 15px;
    background: rgba(255, 255, 255, 0.2); 
    backdrop-filter: blur(10px); 
    padding: 20px;
    border: 1px solid rgba(255, 255, 255, 0.4); 
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
}


        /* Label styling */
        form label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        /* Input field styling */
        form input[type="text"],
form input[type="email"],
form input[type="tel"],
form select {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    background: rgba(255, 255, 255, 0.2); 
    border: 1px solid rgba(255, 255, 255, 0.4); 
    border-radius: 5px;
    font-size: 16px;
    color: #333; 
    backdrop-filter: blur(5px); 
    outline: none; 
    transition: all 0.3s ease; 
}

form input[type="text"]:focus,
form input[type="email"]:focus,
form input[type="tel"]:focus,
form select:focus {
    background: rgba(255, 255, 255, 0.3); 
    border-color: rgba(255, 255, 255, 0.6); 
    box-shadow: 0 0 8px rgba(255, 255, 255, 0.5); 
}


        /* Button styling */
        form button {
            padding: 12px 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        /* Button hover effect */
        form button:hover {
            background-color: #0056b3;
        }

        /* Error and success messages */
        .error {
            color: red;
            text-align: center;
            font-weight: bold;
        }

        .success {
            color: green;
            text-align: center;
            font-weight: bold;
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

        /* Container styling */
        .container {
    max-width: 900px;
    width: 100%;
    margin: 50px auto;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.3); 
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.5); 
}

/* Responsive adjustments for smaller screens */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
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

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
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
        table a {
    color: #007BFF; 
        }   

        /* Logout button styling */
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


        /* Footer styling */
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
        <h2>Admin Dashboard</h2>

        <!-- Doctor Registration Form -->
        <h3>Doctor Registration</h3>
        <form action="register_doctor.php" method="POST">
            <label for="name">Doctor Name</label>
            <input type="text" id="name" name="name" required>
            <label for="specialization">Specialization</label>
            <input type="text" id="specialization" name="specialization" required>
            <label for="contact">Contact</label>
            <input type="text" id="contact" name="contact" required>
            <button type="submit">Register</button>
        </form>

        <!-- All Doctors -->
        <h3>All Doctors</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Contact</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($doctor = $doctors->fetch_assoc()): ?>
                    <tr>
                        <td><?= $doctor['id'] ?></td>
                        <td><?= htmlspecialchars($doctor['name']) ?></td>
                        <td><?= htmlspecialchars($doctor['specialization']) ?></td>
                        <td><?= htmlspecialchars($doctor['contact']) ?></td>
                        <td><a href="edit_doctor.php?id=<?= $doctor['id'] ?>">Edit</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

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

        <!-- All Receptionists -->
        <h3>All Receptionists</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Contact</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($receptionists->num_rows > 0): ?>
                    <?php while ($receptionist = $receptionists->fetch_assoc()): ?>
                        <tr>
                            <td><?= $receptionist['id'] ?></td>
                            <td><?= htmlspecialchars($receptionist['name']) ?></td>
                            <td><?= htmlspecialchars($receptionist['username']) ?></td>
                            <td><?= htmlspecialchars($receptionist['email']) ?></td>
                            <td><?= htmlspecialchars($receptionist['phone']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No receptionists found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <footer>
    &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
    </footer>
</body>
</html>
