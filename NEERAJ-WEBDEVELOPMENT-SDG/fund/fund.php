<?php
$success = "";

// Database connection
$servername = "localhost";   
$username   = "root";        
$password   = "";            
$dbname     = "neerajclimatehub";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $amount  = (float)$_POST['amount'];
    $message = $conn->real_escape_string($_POST['message']);

    // Insert into donations table
    $sql = "INSERT INTO donations (name, email, amount, message) 
            VALUES ('$name', '$email', '$amount', '$message')";

    if ($conn->query($sql) === TRUE) {
        $success = "Donation successful!";
    } else {
        $success = "Error: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Fundraising - Neeraj Climate Hub</title>
<link rel="stylesheet" href="fundraising.css">
</head>
<body>

<div class="donation-container">
    <h1>Support Our Climate Action</h1>
    <p>Every rupee counts! Donate from ₹1 onwards to help us create a sustainable future.</p>

    <?php if (!empty($success)) { echo "<div class='success'>$success</div>"; } ?>

    <form id="donationForm" method="post" action="">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="number" name="amount" placeholder="Amount in ₹" min="1" step="0.01" required>
        <textarea name="message" placeholder="Message (optional)"></textarea>
        <button id="donateBtn" type="submit">Donate Now</button>
    </form>
</div>

<script>
document.getElementById("donationForm").addEventListener("submit", function(e) {
    e.preventDefault(); 
    const btn = document.getElementById("donateBtn");
    
    
    btn.innerHTML = "👍";
    btn.classList.add("success-btn");


    setTimeout(() => {
        this.submit();
    }, 2000);
});
</script>

<footer class="footer">
  <p>&copy;🌲🌴 2025 NEERAJ Hub. All rights reserved🌴🌲.</p>
  
  <div class="social-links">
    <a href="https://facebook.com/" target="_blank" class="social-icon facebook">Facebook</a>
    <a href="https://instagram.com/" target="_blank" class="social-icon instagram">Instagram</a>
    <a href="https://twitter.com/" target="_blank" class="social-icon twitter"> Twitter</a>
    <a href="https://linkedin.com/" target="_blank" class="social-icon linkedin"> LinkedIn</a>
    <a href="https://github.com/yourusername" target="_blank" class="social-icon github"> GitHub</a>
    <a href="mailto:youremail@example.com" class="social-icon email">Email</a>
  </div>
</footer>
</body>
</html>
