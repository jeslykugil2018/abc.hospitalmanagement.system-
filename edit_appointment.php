<?php
session_start();

// Ensure the user is logged in as either an admin or receptionist
if (!isset($_SESSION['receptionist']) && !isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve appointment details by ID
if (isset($_GET['id'])) {
    $appointment_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT appointment.*, patient.name AS patient_name FROM appointment
                            JOIN patient ON appointment.patient_id = patient.id 
                            WHERE appointment.id = ?");
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc();

    if (!$appointment) {
        die("Appointment not found.");
    }
} else {
    die("Invalid appointment ID.");
}

// Update appointment logic when form is submitted (editing)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_appointment'])) {
    $appointment_date = $_POST['appointment_date'];
    $reason = $_POST['reason'];
    $doctor_id = $_POST['doctor_id'];

    $update_stmt = $conn->prepare("UPDATE appointment SET appointment_date = ?, reason = ?, doctor_id = ? WHERE id = ?");
    $update_stmt->bind_param("ssii", $appointment_date, $reason, $doctor_id, $appointment_id);
    $update_stmt->execute();

    header('Location: receptionist_dashboard.php');
    exit;
}

// Delete appointment logic when form is submitted (deleting)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_appointment'])) {
    $delete_stmt = $conn->prepare("DELETE FROM appointment WHERE id = ?");
    $delete_stmt->bind_param("i", $appointment_id);
    $delete_stmt->execute();

    header('Location: receptionist_dashboard.php');
    exit;
}

// Fetch available doctors for the dropdown
$doctors_result = $conn->query("SELECT id, name FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body and Container Styling */
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    background-image: url('doctorlog.png'); 
    background-size: 150%; 
    background-position: center center; 
    background-repeat: no-repeat; 
    color: #333;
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
            height: 100px;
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
            font-size: 2rem;
            padding: 5px 10px;
            transition: background-color 0.3s;
        }

        .navbar a:hover {
            background-color: #0056b3;
            border-radius: 5px;
        }

        /* Container Styling */
        .container {
    width: 400px;
    margin: 100px auto;
    padding: 20px;
    background: rgba(255, 255, 255, 0.2); 
    backdrop-filter: blur(10px); 
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
    border-radius: 8px; 
    border: 1px solid rgba(255, 255, 255, 0.4); 
}


        h2 {
            font-size: 2rem;
            color:  #333;
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            margin-top: 20px;
        }

        label {
            font-size: 1rem;
            color: #333;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="datetime-local"],
select,
textarea,
button {
    font-size: 1rem;
    padding: 12px;
    width: 100%;
    margin-bottom: 20px;
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.4); 
    border-radius: 5px;
    color: #333; 
    backdrop-filter: blur(5px); 
    outline: none; 
    transition: all 0.3s ease; 
}

/* Focus Styles */
input[type="datetime-local"]:focus,
select:focus,
textarea:focus,
button:focus {
    border-color: rgba(255, 255, 255, 0.6); 
    background: rgba(255, 255, 255, 0.3); 
    box-shadow: 0 0 8px rgba(255, 255, 255, 0.5); 
}

/* Button Hover Styles */
button:hover {
    background: rgba(255, 255, 255, 0.4); 
    cursor: pointer; 
}

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Danger button */
        .btn-danger {
            background-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 1rem;
            color: #007BFF;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* Footer Styling */
        footer {
            text-align: center;
            padding: 10px 0;
            background-color: #007BFF;
            color: white;
            margin-top: 20px;
        }

        footer a {
            color: #ffdd57;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .container {
                padding: 20px;
                width: 90%;
            }

            h2 {
                font-size: 1.6rem;
            }

            button,
            input,
            select,
            textarea {
                font-size: 1rem;
            }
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

<!-- Main Content Container -->
<div class="container">
    <h2>Edit Appointment</h2>

    <!-- Edit Appointment Form -->
    <form method="POST" action="edit_appointment.php?id=<?= $appointment_id ?>">

        <!-- Display Patient Name -->
        <label for="patient_name">Patient Name:</label>
        <input type="text" id="patient_name" value="<?= htmlspecialchars($appointment['patient_name']) ?>" disabled><br>

        <!-- Display Doctor Dropdown -->
        <label for="doctor_id">Doctor:</label>
        <select id="doctor_id" name="doctor_id" required>
            <?php while ($doctor = $doctors_result->fetch_assoc()): ?>
                <option value="<?= $doctor['id'] ?>" <?= ($appointment['doctor_id'] == $doctor['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($doctor['name']) ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <!-- Display Appointment Date -->
        <label for="appointment_date">Appointment Date:</label>
        <input type="datetime-local" id="appointment_date" name="appointment_date" value="<?= $appointment['appointment_date'] ?>" required><br>

        <label for="reason">Reason:</label>
        <textarea id="reason" name="reason" required><?= htmlspecialchars($appointment['reason']) ?></textarea><br>

        <!-- Submit button for editing the appointment -->
        <button type="submit" name="edit_appointment">Save Changes</button>
    </form>

    <!-- Delete Appointment Form -->
    <form method="POST" action="edit_appointment.php?id=<?= $appointment_id ?>">
        <button type="submit" name="delete_appointment" class="btn-danger">Delete Appointment</button>
    </form>

    <a href="admin_dashboard.php" class="back-link">Back to Dashboard</a>
</div>

<!-- Footer -->
<footer>
    &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
</footer>

</body>
</html>
