<?php
session_start();
if (!isset($_SESSION['patient'])) {
    header('Location: patient_login.php');
    exit;
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch list of doctors
$doctors = $conn->query("SELECT id, name, specialization FROM doctors");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = $_POST['patient_name'];
    $patient_contact = $_POST['patient_contact'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $reason = $_POST['reason'];

    // Check if patient is already registered
    $stmt = $conn->prepare("SELECT id FROM patient WHERE contact = ?");
    $stmt->bind_param("s", $patient_contact);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Patient already exists
        $stmt->bind_result($patient_id);
        $stmt->fetch();
    } else {
        // Insert new patient record if not found
        $stmt = $conn->prepare("INSERT INTO patient (name, contact) VALUES (?, ?)");
        $stmt->bind_param("ss", $patient_name, $patient_contact);
        $stmt->execute();
        $patient_id = $stmt->insert_id; // Get the newly created patient ID
    }
    $stmt->close();

    // Insert appointment record
    $stmt = $conn->prepare("INSERT INTO appointment (patient_id, doctor_id, appointment_date, reason) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $reason);

    if ($stmt->execute()) {
        $success = "Appointment booked successfully!";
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
    <title>Patient Appointment</title>
    <style>
        /* General body and layout styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        /* Navbar styling */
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

        /* Container for the appointment form */
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"], input[type="date"], textarea, select {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .back-link {
    display: block;
    text-align: center;
    margin-top: 15px;
    font-size: 1rem;
    text-decoration: none;
    color: #007BFF;
}

.back-link:hover {
    text-decoration: underline;
}


        p {
            text-align: center;
            font-weight: bold;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar-links {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar a {
                padding: 10px 0;
            }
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

    <!-- Appointment Form Container -->
    <div class="container">
        <h2>Book an Appointment</h2>


        <!-- Appointment Form -->
        <form method="POST">
            <label for="patient_name">Patient Name</label>
            <input type="text" name="patient_name" id="patient_name" required>

            <label for="patient_contact">Contact</label>
            <input type="text" name="patient_contact" id="patient_contact" required>

            <label for="doctor_id">Choose Doctor</label>
            <select name="doctor_id" id="doctor_id" required>
                <option value="" disabled selected>Select a doctor</option>
                <?php while ($doctor = $doctors->fetch_assoc()): ?>
                    <option value="<?= $doctor['id'] ?>">
                        <?= $doctor['name'] ?> (<?= $doctor['specialization'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="appointment_date">Appointment Date</label>
            <input type="date" name="appointment_date" id="appointment_date" required>

            <label for="reason">Reason for Appointment</label>
            <textarea name="reason" id="reason" rows="4" required></textarea>

            <button type="submit">Book Appointment</button>
            <a class="back-link" href="patient_dashboard.php">Back to Dashboard</a>
        </form>

       

        <?php if (!empty($success)): ?>
            <p class="success"><?= $success ?></p>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
    </div>
    <footer>
        &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
    </footer>
</body>
</html>
