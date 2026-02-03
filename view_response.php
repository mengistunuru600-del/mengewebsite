<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
    table {
  width: 90%;
  margin: 20px auto;
  border-collapse: collapse;
  background: #fff;
  box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
}

th {
  background: #4a90e2;
  color: white;
  padding: 12px;
}

td {
  padding: 10px;
  border: 1px solid #ccc;
}

tr:nth-child(even) {
  background: #f9f9f9;
}

  </style>
</head>
<body>
  <?php
include 'db.php';

// Fetch all approved requests with responses
$result = $conn->query("SELECT * FROM requests WHERE status='approved' ORDER BY created_at DESC");
?>

<h2 align="center">Responses to Requests</h2>
<table border="1" cellpadding="10">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
     <th>service</th>
    <th>Project Title</th>
    <th>Response</th>
    <th>Date</th>
  </tr>

  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['service']; ?></td>
      <td><?php echo $row['message']; ?></td>
      <td style="color:green;"><?php echo $row['response']; ?></td>
      <td><?php echo $row['created_at']; ?></td>
    </tr>
  <?php } ?>
</table>
</body>
</html>
