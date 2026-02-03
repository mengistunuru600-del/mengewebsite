<?php
include 'db.php'; // database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = 1; // Example: logged-in user ID
    $allowed = ['pdf','doc','docx','xls','xlsx'];
    $file_name = $_FILES['file']['name'];
  $file_type = pathinfo($file_name, PATHINFO_EXTENSION);
    $target = "uploads/" . basename($file_name);

    if (in_array(strtolower($file_type), $allowed)) {
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            $sql = "INSERT INTO uploads (user_id, file_name, file_type) 
                    VALUES ('$user_id', '$file_name', '$file_type')";
            mysqli_query($conn, $sql);
            echo "File uploaded successfully!";
        } else {
            echo "Upload failed!";
        }
    } else {
        echo "Only PDF, DOC, DOCX, XLS, XLSX files are allowed.";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit">Upload</button>
</form>
