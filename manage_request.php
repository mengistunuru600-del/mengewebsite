<?php
include 'db.php';
$result = $conn->query("SELECT * FROM requests ORDER BY created_at DESC");
?>

<h2>Manage Requests</h2>
<table border="1" cellpadding="10">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
     <th>service</th>
    <th>Message</th>
    <th>Status</th>
    <th>Actions</th>
  </tr>

  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['email']; ?></td>
      <td><?php echo $row['service']; ?></td>
      <td><?php echo $row['message']; ?></td>
      <td><?php echo $row['status']; ?></td><td>
        <?php if($row['status'] == 'pending') { ?>
          <a href="approve_request.php?id=<?php echo $row['id']; ?>">Approve</a>
        <?php } else { ?>
          <a href="respond_request.php?id=<?php echo $row['id']; ?>">Respond</a>
        <?php } ?>
      </td>
    </tr>
  <?php } ?>
</table>
