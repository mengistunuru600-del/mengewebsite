<?php
// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["proposal"]["name"]);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Allow only PDF and DOCX
    $allowedTypes = ["pdf", "docx"];
    if (in_array($fileType, $allowedTypes)) {
        $targetFile = $targetDir . time() . "_" . $fileName;
        if (move_uploaded_file($_FILES["proposal"]["tmp_name"], $targetFile)) {
            echo "<p style='color:green'>File uploaded successfully: $fileName</p>";
            // Optional: save to DB
            // $conn->query("INSERT INTO project_proposals (filename, filepath) VALUES ('$fileName','$targetFile')");
        } else {
            echo "<p style='color:red'>Error uploading file.</p>";
        }
    } else {
        echo "<p style='color:red'>Only PDF and DOCX files are allowed.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Project Proposal</title>
  <style>
    body { font-family: Arial; margin: 40px; background: #f9f9f9; }
    form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px #ccc; width: 400px; margin: auto; }
    input[type="file"], button { margin: 10px 0; padding: 10px; width: 100%; }
    button { background: #2c3e50; color: #fff; border: none; cursor: pointer; }
    button:hover { background: #34495e; }
  </style>
</head>
<body>
  <h1 style="text-align:center;">Upload Project Proposal</h1>
  <form method="POST" enctype="multipart/form-data" onsubmit="return validateFile()">
    <label>Select Proposal (PDF/DOCX)</label>
    <input type="file" name="proposal" id="proposal" required>
    <button type="submit">Upload</button>
  </form>

  <script>
    function validateFile() {
      const fileInput = document.getElementById("proposal");
      const filePath = fileInput.value;
      const allowedExtensions = /(\.pdf|\.docx)$/i;
      if (!allowedExtensions.exec(filePath)) {
        alert("Only PDF and DOCX files are allowed!");
        fileInput.value = "";
        return false;
      }
      return true;
    }
  </script>
</body>
</html>
<?php
$conn = new mysqli("localhost", "root", "", "mysite");

// Fetch all uploaded proposals
$sql = "SELECT * FROM project_proposals ORDER BY uploaded_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Project Proposals</title>
  <style>
    body { font-family: Arial; margin: 40px; background: #f9f9f9; }
    h1 { text-align: center; color: #2c3e50; }
    table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 20px; }
    th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
    th { background: #2c3e50; color: #fff; }
    tr:nth-child(even) { background: #f2f2f2; }
    a.download-btn {
      background: #2980b9; color: #fff; padding: 6px 12px;
      text-decoration: none; border-radius: 4px;
    }
    a.download-btn:hover { background: #3498db; }
  </style>
</head>
<body>
  <h1>Uploaded Project Proposals</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>User ID</th>
      <th>Filename</th>
      <th>Uploaded At</th>
      <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['user_id'] ?></td>
          <td><?= $row['filename'] ?></td>
          <td><?= $row['uploaded_at'] ?></td>
          <td>
            <a class="download-btn" href="<?= $row['filepath'] ?>" target="_blank">View/Download</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5">No proposals uploaded yet.</td></tr>
    <?php endif; ?>
  </table>

  <script>
    // Example: alert admin if there are pending proposals
    document.addEventListener("DOMContentLoaded", function() {
      const rows = document.querySelectorAll("table tr");
      if (rows.length > 1) {
        alert("Admin Notice: New project proposals are available for review.");
      }
    });
  </script>
</body>
</html>
