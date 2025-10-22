<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Retrieve patient data from the database
    $stmt = $conn->prepare("SELECT * FROM patient WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();

    if ($patient && password_verify($password, $patient['password'])) {
        $_SESSION['patient'] = $patient['id']; // Store patient session
        header('Location: patient_dashboard.php');
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login</title>
    <style>
        /* General Styling */
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    background-image: url('doctorlog.png'); 
    background-size: 120%;
    background-position: center center; 
    background-repeat: no-repeat; 
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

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

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    margin: 8px 0 16px 0;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 5px;
    font-size: 16px;
    background: rgba(255, 255, 255, 0.2);
    color: #333;
    box-sizing: border-box;
    outline: none;
    transition: all 0.3s ease;
}

input[type="email"]:focus,
input[type="password"]:focus {
    border-color: rgba(255, 255, 255, 0.6);
    background: rgba(255, 255, 255, 0.3);
    box-shadow: 0 0 8px rgba(255, 255, 255, 0.5);
}


        button {
            width: 100%;
            padding: 10px;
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

        .error {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
        }

        .signup-link {
            text-align: center;
            margin-top: 10px;
        }

        .signup-link a {
            color: #007BFF;
            text-decoration: none;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin: 20px 0;
            font-size: 16px;
        }

        .back-home a {
            text-decoration: none;
            color: #007BFF;
        }

        .back-home a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar-links {
                flex-direction: column;
                gap: 10px;
                margin-top: 10px;
            }

            .container {
                width: 90%;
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
        <h2>Patient Login</h2>

        <!-- Patient Login Form -->
        <form method="POST">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Login</button>
        </form>

        <?php if (!empty($message)): ?>
            <p class="error"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <div class="signup-link">
            <h3>New Patient? <a href="patient_signup.php">Sign Up Here</a></h3>
        </div>

        <div class="back-home">
            <a href="home.html">Back to Home</a>
        </div>
    </div>

    <footer>
        &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
    </footer>
</body>
</html>
