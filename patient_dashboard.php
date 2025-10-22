<?php
session_start();

// Check if patient is logged in
if (!isset($_SESSION['patient'])) {
    // Redirect to login page if not logged in
    header('Location: patient_login.php');
    exit;
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the patient details from the database
$patient_id = $_SESSION['patient'];
$stmt = $conn->prepare("SELECT * FROM patient WHERE id = ?");
if ($stmt === false) {
    die("Error preparing the statement: " . $conn->error);
}

// Bind the patient_id parameter
$stmt->bind_param("i", $patient_id);

// Execute the statement
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$patient = $result->fetch_assoc();

// Check if patient exists
if (!$patient) {
    die("Patient not found.");
}

// Get the appointments for the patient
$appointments_stmt = $conn->prepare("SELECT a.id, a.appointment_date, a.reason, d.name AS doctor_name
                                      FROM appointment a
                                      JOIN doctors d ON a.doctor_id = d.id
                                      WHERE a.patient_id = ?");
if ($appointments_stmt === false) {
    die("Error preparing the appointment query: " . $conn->error);
}

$appointments_stmt->bind_param("i", $patient_id);
$appointments_stmt->execute();
$appointments_result = $appointments_stmt->get_result();

// Handle new appointment booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appointment'])) {
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $reason = $_POST['reason'];

    if (empty($doctor_id) || empty($appointment_date) || empty($reason)) {
        $error_message = "All fields are required!";
    } else {
        // Insert the appointment into the database
        $appointment_stmt = $conn->prepare("INSERT INTO appointment (patient_id, doctor_id, appointment_date, reason) VALUES (?, ?, ?, ?)");
        if ($appointment_stmt === false) {
            die("Error preparing the appointment insert: " . $conn->error);
        }

        $appointment_stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $reason);
        if ($appointment_stmt->execute()) {
            $success_message = "Appointment booked successfully!";
        } else {
            $error_message = "Error booking the appointment.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <style>
        /* Dashboard Styling */
       /* General Body and Layout Styling */
       body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    background-image: url('doctorlog.png'); 
    background-size: 165%;
    background-position: center center; 
    background-repeat: no-repeat; 
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Navigation Bar Styling */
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
    font-size: 1.8rem;
    padding: 5px 20px;
    transition: background-color 0.3s;
}

.navbar a:hover {
    background-color: #0056b3;
    border-radius: 5px;
}

/* Dashboard Container Styling */
.dashboard-container {
    width: 50%;
    margin: 50px auto;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.3);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    backdrop-filter: blur(10px);
    color: #333;
}


/* Header Styling */
h2 {
    text-align: center;
    color: #333;
}

/* Patient Information Section */
.patient-info {
    margin-top: 20px;
}

.patient-info p {
    font-size: 18px;
    margin: 10px 0;
}

/* Appointment Table Styling */
.appointments {
    margin-top: 30px;
}

.appointments table {
    width: 100%;
    border-collapse: collapse;
}

.appointments th, .appointments td {
    padding: 12px;
    text-align: left;
    border: 1px solid #ddd;
    background-color: rgba(255, 255, 255, 0.3);

}

.appointments th {
    background-color: #007BFF;
    color: white;
}

.appointments tr:nth-child(even) {
    background-color: rgba(255, 255, 255, 0.3);

}

/* Appointment Form Styling */
.appointment-form {
    margin-top: 30px;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.3);
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.appointment-form h3 {
    text-align: center;
    color: #333;
}

.appointment-form label {
    display: block;
    margin: 10px 0 5px;
    font-weight: bold;
}

.appointment-form input,
.appointment-form select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 5px;
    font-size: 1rem;
    background: rgba(255, 255, 255, 0.2);
    color: #333;
    box-sizing: border-box;
    outline: none;
    transition: all 0.3s ease;
}

.appointment-form input:focus,
.appointment-form select:focus {
    border-color: rgba(255, 255, 255, 0.6);
    background: rgba(255, 255, 255, 0.3);
    box-shadow: 0 0 8px rgba(255, 255, 255, 0.5);
}

.appointment-form button {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .appointment-form button:hover {
            background-color: #0056b3;
        }

/* Logout Button */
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

/* Footer Styling */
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
    <!-- Navigation Bar -->
    <div class="navbar">
        <img src="abclogo.png" alt="ABC Hospital Logo">
        <div class="navbar-links">
            <a href="home.html">Home</a>
            <a href="about.html">About Us</a>
            <a href="services.html">Services</a>
            <a href="contact.html">Contact</a>
        </div>
    </div>

    <!-- Patient Dashboard -->
    <div class="dashboard-container">
        <h2>Welcome, <?= htmlspecialchars($patient['name']) ?>!</h2>
        
        <div class="patient-info">
            <p><strong>Email:</strong> <?= htmlspecialchars($patient['email']) ?></p>
            <p><strong>Contact Number:</strong> <?= htmlspecialchars($patient['contact']) ?></p>
        </div>

        <!-- Appointments Section -->
        <div class="appointments">
            <h3>Your Appointments:</h3>
            <table>
                <thead>
                    <tr>
                        <th>Appointment Date</th>
                        <th>Doctor</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($appointment = $appointments_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($appointment['appointment_date']) ?></td>
                            <td><?= htmlspecialchars($appointment['doctor_name']) ?></td>
                            <td><?= htmlspecialchars($appointment['reason']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- New Appointment Booking Section -->
        <div class="appointment-form">
            <h3>Book a New Appointment</h3>
            <?php if (isset($error_message)): ?>
                <p style="color: red;"><?= htmlspecialchars($error_message) ?></p>
            <?php elseif (isset($success_message)): ?>
                <p style="color: green;"><?= htmlspecialchars($success_message) ?></p>
            <?php endif; ?>
            <form method="POST" action="">
                <label for="doctor_id">Select Doctor:</label>
                <select name="doctor_id" id="doctor_id" required>
                    <option value="">Select a doctor</option>
                    <?php
                    $doctor_query = $conn->query("SELECT id, name FROM doctors");
                    while ($doctor = $doctor_query->fetch_assoc()) {
                        echo "<option value='" . $doctor['id'] . "'>" . $doctor['name'] . "</option>";
                    }
                    ?>
                </select>

                <label for="appointment_date">Appointment Date:</label>
                <input type="datetime-local" name="appointment_date" id="appointment_date" required>

                <label for="reason">Reason for Appointment:</label>
                <input type="text" name="reason" id="reason" required>

                <button type="submit" name="book_appointment">Book Appointment</button>

                
            </form>
        </div>

        <!-- Logout Button -->
        <form action="home.html" method="POST">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
    </footer>
</body>
</html>
