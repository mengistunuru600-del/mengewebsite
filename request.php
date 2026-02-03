<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $service = $_POST['service'];
    $message = $_POST['message'];
    $sql = "INSERT INTO requests (name, email, service, message) VALUES ('$name', '$email', '$service', '$message')";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Request submitted successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
