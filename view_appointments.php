<?php
session_start();

// Check if receptionist is logged in
if (!isset($_SESSION['receptionist'])) {
    header('Location: receptionist_login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'hospital_management');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all appointments
$appointments = $conn->query("
    SELECT appointment.id, patients.name AS patient_name, doctors.name AS doctor_name, appointments.appointment_date, appointments.reason
    FROM appointments
    JOIN patients ON appointment.patient_id = patients.id
    JOIN doctors ON appointment.doctor_id = doctors.id
    ORDER BY appointment.appointment_date ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments</title>
</head>
<body>
    <h2>Appointments</h2>
    <a href="receptionist_dashboard.php">Back to Dashboard</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Doctor Name</th>
                <th>Appointment Date</th>
                <th>Reason</th>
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
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
