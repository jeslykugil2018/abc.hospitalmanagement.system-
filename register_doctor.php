<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $contact = $_POST['contact'];

    // Insert doctor record into the database
    $stmt = $conn->prepare("INSERT INTO doctors (name, specialization, contact) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $specialization, $contact);

    if ($stmt->execute()) {
        // Redirect to admin dashboard after successful registration
        $_SESSION['message'] = "Doctor registered successfully!";
        header('Location: admin_dashboard.php');
        exit;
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
    <title>Register Doctor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }

        .navbar {
            background-color: #007BFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar img {
            height: 50px;
        }

        .navbar-links {
            display: flex;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .navbar a:hover {
            background-color: #0056b3;
            border-radius: 5px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-top: 50px;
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

        input[type="text"] {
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
            margin: 20px 0;
            font-size: 16px;
        }

        .back-link a {
            text-decoration: none;
            color: #007BFF;
        }

        .back-link a:hover {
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

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            .navbar {
                flex-direction: column;
            }

            .navbar-links {
                flex-direction: column;
                width: 100%;
                text-align: center;
            }

            .navbar a {
                padding: 10px 0;
                width: 100%;
            }

            .container {
                margin-top: 20px;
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
        <h2>Register Doctor</h2>
        <a class="back-link" href="admin_dashboard.php">Back to Dashboard</a>

        <form method="POST">
            <label for="name">Doctor Name</label>
            <input type="text" name="name" id="name" required>

            <label for="specialization">Specialization</label>
            <input type="text" name="specialization" id="specialization" required>

            <label for="contact">Contact</label>
            <input type="text" name="contact" id="contact" required>

            <button type="submit">Register</button>
        </form>

        <?php if (!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
    </div>
    <footer>
        &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
    </footer>
</body>
</html>
