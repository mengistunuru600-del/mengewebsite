<?php
session_start();
$userId = $_SESSION['user_id'] ?? 1; // assume login system sets this

$conn = new mysqli("localhost", "root", "", "mysite");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company = $_POST['company'];
    $contractor = $_POST['contractor'];
    $prepayment = $_POST['prepayment'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    $sql = "INSERT INTO contractor_agreements 
            (user_id, company_name, contractor_name, prepayment, start_date, end_date) 
            VALUES ($userId, '$company', '$contractor', '$prepayment', '$start', '$end')";
    $conn->query($sql);
    echo "<p style='color:green'>Agreement submitted successfully!</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Create Agreement</title>
  <style>
    body { font-family: Arial; margin: 40px; background: #f9f9f9; }
    form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
    input, button { margin: 10px 0; padding: 8px; width: 100%; }
    button { background: #2c3e50; color: #fff; border: none; cursor: pointer; }
    button:hover { background: #34495e; }
  </style>
</head>
<body>
  <h1>Create Contractor Agreement</h1>
  <form method="POST">
    <label>Company Name</label>
    <input type="text" name="company" required>
    
    <label>Contractor Name</label>
    <input type="text" name="contractor" required>
    
    <label>Prepayment Amount</label>
    <input type="number" step="0.01" name="prepayment" required>
    
    <label>Start Date</label>
    <input type="date" name="start_date" required>
    
    <label>End Date</label>
    <input type="date" name="end_date" required>
    
    <button type="submit">Submit Agreement</button>
  </form>
</body>
</html>
