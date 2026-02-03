<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h1{
      text-align: center;
    }
    </style>
</head>
<body>
    
<?php
$conn = new mysqli("localhost", "root", "", "mysite");

// Approve action
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE contractor_agreements SET payment_status='paid' WHERE id=$id");
    echo "<p style='color:green'>Agreement #$id approved successfully!</p>";
}

// Fetch all agreements (pending + approved)
$sql = "SELECT * FROM contractor_agreements ORDER BY payment_status='pending' DESC, created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Agreements</title>
  <style>
    body { font-family: Arial; margin: 40px; background: #f9f9f9; }
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    th { background: #2c3e50; color: #fff; }
    .approve-btn { background: #27ae60; color: #fff; padding: 6px 12px; text-decoration: none; border-radius: 4px; }
    .approve-btn:hover { background: #2ecc71; }
    .pending { color: red; font-weight: bold; }
    .paid { color: green; font-weight: bold; }
  </style>
</head>
<body>
  <h1>Admin Contractor Agreements</h1>
  <table>
    <tr>
      <th>ID</th><th>User</th><th>Company</th><th>Contractor</th>
      <th>Prepayment</th><th>Start</th><th>End</th><th>Status</th><th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['user_id'] ?></td>
        <td><?= $row['company_name'] ?></td>
        <td><?= $row['contractor_name'] ?></td>
        <td>birr<?= number_format($row['prepayment'],2) ?></td>
        <td><?= $row['start_date'] ?></td>
        <td><?= $row['end_date'] ?></td>
        <td class="<?= $row['payment_status'] ?>"><?= ucfirst($row['payment_status']) ?></td>
        <td>
          <?php if ($row['payment_status'] == 'pending'): ?>
            <a class="approve-btn" href="?approve=<?= $row['id'] ?>" onclick="return confirm('Approve this agreement?')">Approve</a>
          <?php else: ?>
            ✅ Approved
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>

</body>
</html>