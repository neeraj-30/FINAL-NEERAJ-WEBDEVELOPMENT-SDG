<?php
session_start();

$host = "localhost";
$dbname = "neerajclimatehub";
$dbuser = "root";
$dbpass = "";

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $redirect = $_POST['redirectAfterLogin'] ?? 'sdg.html';

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

            // Backup check: agar file exist nahi karta, default home
            if (!file_exists($redirect)) {
                $redirect = 'sdg.html';
            }

            header("Location: " . $redirect);
            exit();
        }
    }
    echo "<script>alert('Invalid credentials'); window.location='login.html';</script>";
}
$conn->close();
?>
