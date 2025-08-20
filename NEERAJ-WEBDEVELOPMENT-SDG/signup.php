<?php
// Database configuration
$host = "localhost";
$dbname = "neerajclimatehub";
$dbuser = "root";
$dbpass = "";

// Create DB connection
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
if ($_SERVER["REQUEST_METHOD"]="POST"){
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm-password'];

// Check if passwords match
if ($password !== $confirm_password) {
    echo "<script>
        alert('❌ Passwords do not match!');
        window.location.href='sign.html';
    </script>";
    exit();
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare and bind SQL statement
$sql = "INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $fullname, $email, $hashed_password);

// Execute and check result
if ($stmt->execute()) {

       header("Location: sdg.html");
    exit();
} else {
    echo "<script>
        alert('❌ Email already exists or error occurred.');
        window.location.href='sign.html';
    </script>";
}

// Close connection
$stmt->close();
}
$conn->close();
?>
