<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'hospital_management');

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Hash the password before saving it to the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert the new admin into the database
        $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed_password);

        if ($stmt->execute()) {
            $success = "Admin registered successfully.";
        } else {
            $error = "Error: signing up. Please try again. " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Signup</title>
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            background-image: url('doctorlog.png'); 
            background-size: 125%; 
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
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px 0;
            background: rgba(255, 255, 255, 0.2); 
            border: 1px solid rgba(255, 255, 255, 0.4); 
            border-radius: 5px; 
            font-size: 16px;
            color: #333; 
            backdrop-filter: blur(5px); 
            outline: none; 
            transition: all 0.3s ease; 
        }
        /* Focus State */
        input[type="text"]:focus,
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
        .success {
            color: green;
            text-align: center;
            font-weight: bold;
        }
        .error {
            color: red;
            text-align: center;
            font-weight: bold;
        }
        .back-home, .back-login {
            text-align: center;
            margin: 20px 0;
            font-size: 16px;
        }
        .back-home a, .back-login a {
            text-decoration: none;
            color: #007BFF;
        }
        .back-home a:hover, .back-login a:hover {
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

          
/* Responsive Footer Adjustments */
@media (max-width: 768px) {
    footer {
        font-size: 0.8rem;
        padding: 15px 0;
    }
}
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
        <h2>Admin Signup</h2>
        <form method="POST">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required><br>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required><br>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" required><br>

            <button type="submit" name="signup">Sign Up</button>
        </form>

        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>

        <div class="back-login">
            <a href="admin_login.php">Already have an account? Back to Login</a>
        </div>
    </div>

    <footer>
    &copy; 2024 ABC Virtual Hospital. All rights reserved. | <a href="privacy.html">Privacy Policy</a>
</footer>


</body>
</html>
