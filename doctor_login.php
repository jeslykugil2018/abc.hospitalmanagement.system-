<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $doctor_id = $_POST['doctor_id'];

    // Validate doctor ID
    $result = $conn->query("SELECT * FROM doctors WHERE id = '$doctor_id'");
    $doctor = $result->fetch_assoc();

    if ($doctor) {
        $_SESSION['doctor_id'] = $doctor_id;
        $_SESSION['doctor_name'] = $doctor['name'];
        header('Location: doctor_dashboard.php');
        exit;
    } else {
        $error = "Invalid Doctor ID!";
    }
}

// Fetch list of doctors for the dropdown
$doctors = $conn->query("SELECT id, name FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Login</title>
    <style>
        /* General Styling */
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

        .navbar {
            background-color: #007BFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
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
            font-size: 2rem;
            padding: 5px 10px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .navbar a:hover {
            background-color: #0056b3;
            border-radius: 5px;
        }

        .container {
            width: 400px;
            margin: 100px auto;
            padding: 50px;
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

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        select, 
        input[type="text"] {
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

        select:focus, 
        input[type="text"]:focus {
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

        /* Footer */
        footer {
            text-align: center;
            padding: 10px 0;
            background-color: #007BFF;
            color: white;
            font-size: 0.9rem;
            margin-top: 20px;
            position: relative;
            bottom: 0;
            width: 100%;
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
        <h2>Doctor Login</h2>

        <!-- Doctor Login Form -->
        <form method="POST">
            <label>Select Your Name</label><br>
            <select name="doctor_id" required>
                <option value="" disabled selected>Select your name</option>
                <?php while ($doctor = $doctors->fetch_assoc()): ?>
                    <option value="<?= $doctor['id'] ?>"><?= $doctor['name'] ?></option>
                <?php endwhile; ?>
            </select><br><br>

            <button type="submit" name="login">Already have an account? Login</button>
        </form>

        <a class="back-link" href="home.html">Back to Home</a>

        <!-- Error Message -->
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    </div>

    <footer>
        &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
    </footer>

</body>
</html>
