<?php
session_start();
$userId = $_SESSION['user_id'] ?? 1; // assume login system sets this

$conn = new mysqli("localhost", "root", "", "mysite");

// Handle form submission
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

// Fetch only pending agreements for this user
$sql = "SELECT * FROM contractor_agreements 
        WHERE user_id=$userId AND payment_status='pending' 
        ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>User Agreements</title>
  <style>
    body { font-family: Arial; margin: 40px; background: #f9f9f9; }
    form, table { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px #ccc; margin-bottom: 20px; }
    input, button { margin: 10px 0; padding: 8px; width: 100%; }
    button { background: #2c3e50; color: #fff; border: none; cursor: pointer; }
    button:hover { background: #34495e; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    th { background: #2c3e50; color: #fff; }
    .pending { color: red; font-weight: bold; }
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

  <h2>My Pending Agreements</h2>
  <table>
    <tr><th>ID</th><th>Company</th><th>Prepayment</th><th>Start</th><th>End</th><th>Status</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['company_name'] ?></td>
        <td>birr<?= number_format($row['prepayment'],2) ?></td>
        <td><?= $row['start_date'] ?></td>
        <td><?= $row['end_date'] ?></td>
        <td class="pending"><?= ucfirst($row['payment_status']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>

  <script>
    // Warn user if they have pending agreements
    document.addEventListener("DOMContentLoaded", function() {
      const pending = document.querySelectorAll(".pending");
      if (pending.length > 0) {
        alert("⚠ You have pending agreements awaiting admin approval!");
      }
    });
  </script>
</body>
</html>
