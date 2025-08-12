<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "feedback_system";

// Connect to database
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data safely
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$rating = (int) $_POST['rating'];
$comment = $conn->real_escape_string($_POST['comment']);

// Insert into DB
$sql = "INSERT INTO feedbacks (name, email, rating, comment) VALUES ('$name', '$email', $rating, '$comment')";
if ($conn->query($sql) === TRUE) {
    echo "Feedback submitted successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
