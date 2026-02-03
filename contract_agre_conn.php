<?php
$conn = new mysqli("localhost", "root", "", "mysite");

// Find unpaid agreements
$result = $conn->query("SELECT * FROM contractor_agreements WHERE payment_status='pending'");
while ($row = $result->fetch_assoc()) {
    $today = date("Y-m-d");
    if ($today >= $row['start_date'] && $today <= $row['end_date']) {
        echo "⚠ Warning: Contractor {$row['contractor_name']} has not paid prepayment for agreement with {$row['company_name']} (Start: {$row['start_date']}, End: {$row['end_date']}).<br>";
        // Here you could send email using PHPMailer or SMS API
    }
}
?>
